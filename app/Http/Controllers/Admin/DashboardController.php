<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\ContactMessage;
use App\Models\DailyPageView;
use App\Models\Download;
use App\Models\NewsArticle;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use App\Support\SiteAnalytics;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * @var list<int>
     */
    private const array TREND_DAY_OPTIONS = [14, 30, 90];

    public function redirectToDashboard(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()?->defaultAdminRoute() ?? 'admin.dashboard');
    }

    public function ping(): Response
    {
        return response()->noContent();
    }

    public function index(Request $request): View
    {
        $today = today();
        $todayStr = $today->toDateString();
        $thirtyDaysAgo = $today->copy()->subDays(29);
        $thirtyDaysAgoStr = $thirtyDaysAgo->toDateString();
        $prevSixtyDaysAgoStr = $today->copy()->subDays(59)->toDateString();
        $prevThirtyOneDaysAgoStr = $today->copy()->subDays(30)->toDateString();

        $rawDays = (int) $request->input('days', 14);
        $trendDays = in_array($rawDays, self::TREND_DAY_OPTIONS, true) ? $rawDays : 14;
        $trendStart = $today->copy()->subDays($trendDays - 1);
        $trendStartStr = $trendStart->toDateString();

        $todayTotals = DailyPageView::query()
            ->where('visit_date', $todayStr)
            ->selectRaw('COALESCE(SUM(views), 0) as total_views, COALESCE(SUM(unique_visitors), 0) as total_unique')
            ->first();

        $last30Totals = DailyPageView::query()
            ->where('visit_date', '>=', $thirtyDaysAgoStr)
            ->selectRaw('COALESCE(SUM(views), 0) as total_views, COALESCE(SUM(unique_visitors), 0) as total_unique')
            ->first();

        $prev30Views = (int) (DailyPageView::query()
            ->whereBetween('visit_date', [$prevSixtyDaysAgoStr, $prevThirtyOneDaysAgoStr])
            ->selectRaw('COALESCE(SUM(views), 0) as total_views')
            ->value('total_views') ?? 0);

        $views30d = (int) ($last30Totals?->total_views ?? 0);
        $viewsGrowthPct = $prev30Views > 0
            ? (int) round((($views30d - $prev30Views) / $prev30Views) * 100)
            : null;

        $trendRows = DailyPageView::query()
            ->where('visit_date', '>=', $trendStartStr)
            ->selectRaw('visit_date, SUM(views) as total_views, SUM(unique_visitors) as total_unique')
            ->groupBy('visit_date')
            ->orderBy('visit_date')
            ->get()
            ->keyBy(static fn (DailyPageView $row): string => substr((string) $row->getRawOriginal('visit_date'), 0, 10));

        // 14 hari → 14 batang harian; 30 hari → 15 batang per 2 hari; 90 hari → 15 batang per 6 hari
        $bucketSize = match ($trendDays) {
            30 => 2,
            90 => 6,
            default => 1,
        };
        $bucketCount = (int) ceil($trendDays / $bucketSize);

        $dailyTrend = [];
        $maxBucketViews = 0;
        $trendTotalViews = 0;
        $trendTotalUnique = 0;

        for ($b = 0; $b < $bucketCount; $b++) {
            $offsetStart = $b * $bucketSize;
            $offsetEnd = min($trendDays - 1, $offsetStart + $bucketSize - 1);
            $startDay = $trendStart->copy()->addDays($offsetStart);
            $endDay = $trendStart->copy()->addDays($offsetEnd);

            $views = 0;
            $unique = 0;
            for ($d = $offsetStart; $d <= $offsetEnd; $d++) {
                $key = $trendStart->copy()->addDays($d)->toDateString();
                $row = $trendRows->get($key);
                $views += (int) ($row?->total_views ?? 0);
                $unique += (int) ($row?->total_unique ?? 0);
            }

            $maxBucketViews = max($maxBucketViews, $views);
            $trendTotalViews += $views;
            $trendTotalUnique += $unique;

            $isToday = $endDay->isSameDay($today);
            $label = $bucketSize === 1
                ? $endDay->locale('id')->translatedFormat('d M Y')
                : $startDay->format('d/m').' – '.$endDay->format('d/m/Y');

            $dailyTrend[] = [
                'date' => $endDay->toDateString(),
                'label' => $label,
                'date_label' => $endDay->format('d/m'),
                'views' => $views,
                'unique' => $unique,
                'is_today' => $isToday,
            ];
        }

        // Skala sumbu-Y rapi (kelipatan bulat)
        $yMax = $this->niceChartCeiling($maxBucketViews);
        $yTicks = [
            $yMax,
            (int) round($yMax * 0.75),
            (int) round($yMax * 0.5),
            (int) round($yMax * 0.25),
            0,
        ];

        foreach ($dailyTrend as &$point) {
            $point['pct'] = $yMax > 0
                ? (int) round(($point['views'] / $yMax) * 100)
                : 0;
        }
        unset($point);

        // Sparkline 7 titik dari data kunjungan, berita, pelanggan, & pesan terbaru
        $recent7Views = [];
        for ($i = 6; $i >= 0; $i--) {
            $key = $today->copy()->subDays($i)->toDateString();
            $recent7Views[] = (int) ($trendRows->get($key)?->total_views ?? 0);
        }

        $topPagesRaw = DailyPageView::query()
            ->where('visit_date', '>=', $thirtyDaysAgoStr)
            ->selectRaw('route_name, SUM(views) as total_views')
            ->groupBy('route_name')
            ->orderByDesc('total_views')
            ->limit(5)
            ->get();

        $maxTopPageViews = (int) ($topPagesRaw->first()?->total_views ?? 0);
        $topPages = $topPagesRaw->map(static fn (DailyPageView $row): array => [
            'route_name' => (string) $row->route_name,
            'label' => SiteAnalytics::routeLabel((string) $row->route_name),
            'views' => (int) $row->total_views,
            'pct' => $maxTopPageViews > 0 ? (int) round(((int) $row->total_views / $maxTopPageViews) * 100) : 0,
            'share_pct' => $views30d > 0 ? (int) round(((int) $row->total_views / $views30d) * 100) : 0,
        ]);

        $newsAggregate = NewsArticle::query()
            ->selectRaw('COUNT(*) as total_news, COALESCE(SUM(CASE WHEN is_published = 1 THEN 1 ELSE 0 END), 0) as published_news, COALESCE(SUM(views_count), 0) as total_views')
            ->first();

        $downloadAggregate = Download::query()
            ->selectRaw('COUNT(*) as total_files, COALESCE(SUM(downloads_count), 0) as total_downloads')
            ->first();

        $topNews = NewsArticle::query()
            ->select(['id', 'title', 'image', 'published_at', 'views_count'])
            ->where('is_published', true)
            ->orderByDesc('views_count')
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();

        $sevenDaysAgo = $today->copy()->subDays(6)->startOfDay();
        $subDaily = NewsletterSubscriber::query()
            ->where('subscribed_at', '>=', $sevenDaysAgo)
            ->selectRaw('DATE(subscribed_at) as d, COUNT(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');
        $msgDaily = ContactMessage::query()
            ->where('created_at', '>=', $sevenDaysAgo)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');

        $subSeries = [];
        $msgSeries = [];
        for ($i = 6; $i >= 0; $i--) {
            $k = $today->copy()->subDays($i)->toDateString();
            $subSeries[] = (int) ($subDaily[$k] ?? 0);
            $msgSeries[] = (int) ($msgDaily[$k] ?? 0);
        }
        $newsSeries = $topNews->pluck('views_count')->reverse()->map(static fn (mixed $v): int => (int) $v)->values()->all();

        return view('admin.dashboard', [
            'stats' => [
                'brands' => Brand::query()->where('is_active', true)->count(),
                'products' => Product::query()->count(),
                'news' => (int) ($newsAggregate?->total_news ?? 0),
                'news_published' => (int) ($newsAggregate?->published_news ?? 0),
                'news_views_total' => (int) ($newsAggregate?->total_views ?? 0),
                'downloads' => (int) ($downloadAggregate?->total_files ?? 0),
                'downloads_total' => (int) ($downloadAggregate?->total_downloads ?? 0),
                'messages_total' => ContactMessage::query()->count(),
                'unread_messages' => SiteData::unreadMessagesCount(),
                'subscribers' => NewsletterSubscriber::query()->count(),
                'subscribers_30d' => NewsletterSubscriber::query()
                    ->where('subscribed_at', '>=', $thirtyDaysAgo->copy()->startOfDay())
                    ->count(),
                'views_today' => (int) ($todayTotals?->total_views ?? 0),
                'unique_today' => (int) ($todayTotals?->total_unique ?? 0),
                'views_30d' => $views30d,
                'unique_30d' => (int) ($last30Totals?->total_unique ?? 0),
                'views_growth_pct' => $viewsGrowthPct,
            ],
            'sparklines' => [
                'views' => $this->buildSparklinePoints($recent7Views),
                'news' => $this->buildSparklinePoints($newsSeries),
                'subscribers' => $this->buildSparklinePoints($subSeries),
                'messages' => $this->buildSparklinePoints($msgSeries),
            ],
            'trendDays' => $trendDays,
            'trendDayOptions' => self::TREND_DAY_OPTIONS,
            'yTicks' => $yTicks,
            'dailyTrend' => $dailyTrend,
            'trendSummary' => [
                'views' => $trendTotalViews,
                'unique' => $trendTotalUnique,
            ],
            'topNews' => $topNews,
            'topPages' => $topPages,
            'recentMessages' => ContactMessage::query()
                ->select(['id', 'name', 'email', 'title', 'is_read', 'created_at'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }

    private function niceChartCeiling(int $maxValue): int
    {
        if ($maxValue <= 4) {
            return 4;
        }

        $magnitude = (int) pow(10, floor(log10($maxValue)));
        $step = max(1, (int) ceil($magnitude / 2));

        return (int) (ceil($maxValue / $step) * $step);
    }

    /**
     * Build SVG polyline coordinates (viewBox 0 0 72 28) from real numeric points.
     *
     * @param  list<int>  $values
     */
    private function buildSparklinePoints(array $values): string
    {
        if (count($values) < 2) {
            return '2,22 70,22';
        }

        $max = max($values);
        $min = min($values);
        $range = $max - $min;
        $count = count($values);
        $points = [];

        foreach ($values as $idx => $val) {
            $x = round(2 + ($idx * (68 / ($count - 1))), 1);
            $y = $range > 0
                ? round(24 - (($val - $min) / $range) * 18, 1)
                : ($max > 0 ? 14 : 23);
            $points[] = "{$x},{$y}";
        }

        return implode(' ', $points);
    }
}
