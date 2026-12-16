<?php

namespace App\Support;

use App\Models\ContactMessage;
use App\Models\DailyPageView;
use App\Models\DailySearchQuery;
use App\Models\Download;
use App\Models\NewsArticle;
use App\Models\NewsletterSubscriber;
use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Throwable;

class SiteReport
{
    /**
     * Susun data laporan komprehensif berdasarkan rentang tanggal & filter bahasa.
     *
     * @return array<string, mixed>
     */
    public static function build(Request $request): array
    {
        $filters = self::resolveFilters($request);
        /** @var Carbon $startDate */
        $startDate = $filters['start_date'];
        /** @var Carbon $endDate */
        $endDate = $filters['end_date'];
        /** @var ?string $locale */
        $locale = $filters['locale'];

        $startStr = $startDate->toDateString();
        $endStr = $endDate->toDateString();
        $startDateTime = $startDate->copy()->startOfDay();
        $endDateTime = $endDate->copy()->endOfDay();
        $daysCount = max(1, (int) $startDate->diffInDays($endDate) + 1);

        // 1. Kunjungan Situs
        $pageViewBase = DailyPageView::query()
            ->whereBetween('visit_date', [$startStr, $endStr])
            ->when($locale !== null, static fn (Builder $q) => $q->where('locale', $locale));

        $visitTotals = (clone $pageViewBase)
            ->selectRaw('COALESCE(SUM(views), 0) as total_views, COALESCE(SUM(unique_visitors), 0) as total_unique')
            ->first();

        $totalViews = (int) ($visitTotals?->total_views ?? 0);
        $totalUnique = (int) ($visitTotals?->total_unique ?? 0);

        $localeBreakdown = DailyPageView::query()
            ->whereBetween('visit_date', [$startStr, $endStr])
            ->selectRaw('locale, COALESCE(SUM(views), 0) as total_views')
            ->groupBy('locale')
            ->pluck('total_views', 'locale');

        $dailyRows = (clone $pageViewBase)
            ->selectRaw('visit_date, SUM(views) as total_views, SUM(unique_visitors) as total_unique')
            ->groupBy('visit_date')
            ->orderBy('visit_date')
            ->get()
            ->keyBy(static fn (DailyPageView $row): string => substr((string) $row->getRawOriginal('visit_date'), 0, 10));

        $dailySeries = [];
        $maxDailyViews = 0;
        for ($day = $startDate->copy(); $day->lte($endDate); $day->addDay()) {
            $key = $day->toDateString();
            $row = $dailyRows->get($key);
            $views = (int) ($row?->total_views ?? 0);
            $unique = (int) ($row?->total_unique ?? 0);
            $maxDailyViews = max($maxDailyViews, $views);

            $dailySeries[] = [
                'date' => $key,
                'label' => $day->locale('id')->translatedFormat('d M Y'),
                'short_label' => $day->locale('id')->translatedFormat('d M'),
                'date_label' => $day->format('d/m/Y'),
                'views' => $views,
                'unique' => $unique,
                'is_today' => $day->isToday(),
            ];
        }

        foreach ($dailySeries as &$point) {
            $point['pct'] = $maxDailyViews > 0
                ? (int) round(($point['views'] / $maxDailyViews) * 100)
                : 0;
        }
        unset($point);

        // Untuk grafik batang web/PDF: tampilkan maksimal 30 hari terakhir dalam rentang agar tetap rapi
        $chartSeries = count($dailySeries) > 30 ? array_slice($dailySeries, -30) : $dailySeries;

        $pageRows = (clone $pageViewBase)
            ->selectRaw('route_name, SUM(views) as total_views, SUM(unique_visitors) as total_unique')
            ->groupBy('route_name')
            ->orderByDesc('total_views')
            ->get();

        $pages = $pageRows->map(static fn (DailyPageView $row): array => [
            'route_name' => (string) $row->route_name,
            'label' => SiteAnalytics::routeLabel((string) $row->route_name),
            'views' => (int) $row->total_views,
            'unique' => (int) $row->total_unique,
            'share_pct' => $totalViews > 0 ? round(((int) $row->total_views / $totalViews) * 100, 1) : 0.0,
        ])->values()->all();

        // 2. Pembaca Berita (kumulatif)
        $newsAggregate = NewsArticle::query()
            ->selectRaw('COUNT(*) as total_articles, COALESCE(SUM(CASE WHEN is_published = 1 THEN 1 ELSE 0 END), 0) as published_articles, COALESCE(SUM(views_count), 0) as total_views')
            ->first();

        $newsItems = NewsArticle::query()
            ->select(['id', 'title', 'published_at', 'is_published', 'views_count'])
            ->orderByDesc('views_count')
            ->orderByDesc('published_at')
            ->limit(50)
            ->get();

        $newsSummary = [
            'total_articles' => (int) ($newsAggregate?->total_articles ?? 0),
            'published_articles' => (int) ($newsAggregate?->published_articles ?? 0),
            'total_views' => (int) ($newsAggregate?->total_views ?? 0),
            'items' => $newsItems,
        ];

        // 3. Unduhan Brosur (kumulatif)
        $downloadItems = Download::query()
            ->orderByDesc('downloads_count')
            ->orderBy('sort_order')
            ->get();

        $downloadSummary = [
            'total_files' => $downloadItems->count(),
            'total_downloads' => (int) $downloadItems->sum('downloads_count'),
            'items' => $downloadItems,
        ];

        // 4. Klik Tautan Resmi / Linktree (kumulatif)
        $linkItems = SiteLink::query()
            ->orderByDesc('clicks_count')
            ->orderBy('sort_order')
            ->get();

        $linkSummary = [
            'total_links' => $linkItems->count(),
            'total_clicks' => (int) $linkItems->sum('clicks_count'),
            'items' => $linkItems,
        ];

        // 5. Pencarian Produk (sesuai rentang tanggal & bahasa)
        $searchBase = DailySearchQuery::query()
            ->whereBetween('search_date', [$startStr, $endStr])
            ->when($locale !== null, static fn (Builder $q) => $q->where('locale', $locale));

        $searchTotals = (clone $searchBase)
            ->selectRaw('COALESCE(SUM(searches), 0) as total_searches, COUNT(DISTINCT query) as unique_queries')
            ->first();

        $searchRows = (clone $searchBase)
            ->selectRaw('query, SUM(searches) as total_searches, MAX(last_results_count) as max_results')
            ->groupBy('query')
            ->orderByDesc('total_searches')
            ->limit(30)
            ->get();

        $searchSummary = [
            'total_searches' => (int) ($searchTotals?->total_searches ?? 0),
            'unique_queries' => (int) ($searchTotals?->unique_queries ?? 0),
            'items' => $searchRows->map(static fn (DailySearchQuery $row): array => [
                'query' => (string) $row->query,
                'searches' => (int) $row->total_searches,
                'results_count' => (int) $row->max_results,
            ])->values()->all(),
        ];

        // 6. Interaksi Pengunjung: Pelanggan Buletin & Pesan Kontak
        $subscriberAllCounts = NewsletterSubscriber::query()
            ->selectRaw('locale, COUNT(*) as total')
            ->groupBy('locale')
            ->pluck('total', 'locale');

        $subscriberPeriodCounts = NewsletterSubscriber::query()
            ->whereBetween('subscribed_at', [$startDateTime, $endDateTime])
            ->when($locale !== null, static fn (Builder $q) => $q->where('locale', $locale))
            ->selectRaw('locale, COUNT(*) as total')
            ->groupBy('locale')
            ->pluck('total', 'locale');

        $subPeriodId = (int) ($subscriberPeriodCounts['id'] ?? 0);
        $subPeriodEn = (int) ($subscriberPeriodCounts['en'] ?? 0);
        $subAllId = (int) ($subscriberAllCounts['id'] ?? 0);
        $subAllEn = (int) ($subscriberAllCounts['en'] ?? 0);

        $messagesPeriodBase = ContactMessage::query()
            ->whereBetween('created_at', [$startDateTime, $endDateTime]);

        $messagesPeriodTotal = (clone $messagesPeriodBase)->count();
        $messagesPeriodUnread = (clone $messagesPeriodBase)->where('is_read', false)->count();

        $interactions = [
            'subscribers_total' => (int) $subscriberAllCounts->sum(),
            'subscribers_all_id' => $subAllId,
            'subscribers_all_en' => $subAllEn,
            'subscribers_period' => (int) $subscriberPeriodCounts->sum(),
            'subscribers_period_id' => $subPeriodId,
            'subscribers_period_en' => $subPeriodEn,
            'messages_total' => ContactMessage::query()->count(),
            'messages_unread_total' => SiteData::unreadMessagesCount(),
            'messages_period' => $messagesPeriodTotal,
            'messages_period_read' => $messagesPeriodTotal - $messagesPeriodUnread,
            'messages_period_unread' => $messagesPeriodUnread,
            'recent_messages' => (clone $messagesPeriodBase)
                ->select(['id', 'name', 'email', 'title', 'is_read', 'created_at'])
                ->latest()
                ->limit(10)
                ->get(),
        ];

        return [
            'filters' => [
                'range' => $filters['range'],
                'start_date' => $startStr,
                'end_date' => $endStr,
                'locale' => $locale,
                'locale_label' => match ($locale) {
                    'id' => 'Bahasa Indonesia (ID)',
                    'en' => 'Bahasa Inggris (EN)',
                    default => 'Semua Bahasa (ID & EN)',
                },
                'period_label' => $startDate->locale('id')->translatedFormat('d M Y')
                    .' – '
                    .$endDate->locale('id')->translatedFormat('d M Y'),
                'days_count' => $daysCount,
            ],
            'generated_at' => now()->locale('id')->translatedFormat('d F Y, H:i').' '.now()->format('T'),
            'visits' => [
                'total_views' => $totalViews,
                'total_unique' => $totalUnique,
                'avg_daily_views' => round($totalViews / $daysCount, 1),
                'by_locale' => [
                    'id' => (int) ($localeBreakdown['id'] ?? 0),
                    'en' => (int) ($localeBreakdown['en'] ?? 0),
                ],
                'daily' => array_reverse($dailySeries),
                'chart' => $chartSeries,
                'chart_truncated' => count($dailySeries) > 30,
                'pages' => $pages,
            ],
            'news' => $newsSummary,
            'downloads' => $downloadSummary,
            'links' => $linkSummary,
            'searches' => $searchSummary,
            'interactions' => $interactions,
        ];
    }

    /**
     * @return array{range: string, start_date: Carbon, end_date: Carbon, locale: ?string}
     */
    private static function resolveFilters(Request $request): array
    {
        $today = today();
        $range = (string) $request->query('range', '30d');
        $localeRaw = $request->query('locale');
        $locale = is_string($localeRaw) && in_array($localeRaw, ['id', 'en'], true) ? $localeRaw : null;

        if ($range === 'custom') {
            $start = self::parseDate($request->query('start_date'));
            $end = self::parseDate($request->query('end_date'));

            if ($start !== null && $end !== null) {
                if ($start->gt($end)) {
                    [$start, $end] = [$end, $start];
                }

                if ($start->gt($today)) {
                    $start = $today->copy();
                }

                if ($end->gt($today)) {
                    $end = $today->copy();
                }

                if ($start->diffInDays($end) > 365) {
                    $start = $end->copy()->subDays(365);
                }

                return [
                    'range' => 'custom',
                    'start_date' => $start,
                    'end_date' => $end,
                    'locale' => $locale,
                ];
            }

            $range = '30d';
        }

        $days = match ($range) {
            '7d' => 6,
            '90d' => 89,
            default => 29,
        };

        return [
            'range' => in_array($range, ['7d', '30d', '90d'], true) ? $range : '30d',
            'start_date' => $today->copy()->subDays($days),
            'end_date' => $today->copy(),
            'locale' => $locale,
        ];
    }

    private static function parseDate(mixed $value): ?Carbon
    {
        if (! is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
            return null;
        }

        try {
            $parsed = Carbon::createFromFormat('Y-m-d', $value);

            if ($parsed === null || $parsed->format('Y-m-d') !== $value) {
                return null;
            }

            return $parsed->startOfDay();
        } catch (Throwable) {
            return null;
        }
    }
}
