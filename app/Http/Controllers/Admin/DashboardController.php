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
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = today();
        $thirtyDaysAgo = $today->copy()->subDays(29);
        $fourteenDaysAgo = $today->copy()->subDays(13);

        $todayTotals = DailyPageView::query()
            ->whereDate('visit_date', $today->toDateString())
            ->selectRaw('COALESCE(SUM(views), 0) as total_views, COALESCE(SUM(unique_visitors), 0) as total_unique')
            ->first();

        $last30Totals = DailyPageView::query()
            ->whereDate('visit_date', '>=', $thirtyDaysAgo->toDateString())
            ->selectRaw('COALESCE(SUM(views), 0) as total_views, COALESCE(SUM(unique_visitors), 0) as total_unique')
            ->first();

        $trendRows = DailyPageView::query()
            ->whereDate('visit_date', '>=', $fourteenDaysAgo->toDateString())
            ->selectRaw('visit_date, SUM(views) as total_views, SUM(unique_visitors) as total_unique')
            ->groupBy('visit_date')
            ->orderBy('visit_date')
            ->get()
            ->keyBy(static fn (DailyPageView $row): string => substr((string) $row->getRawOriginal('visit_date'), 0, 10));

        $dailyTrend = [];
        $maxDailyViews = 0;
        $trendTotalViews = 0;
        $trendTotalUnique = 0;

        for ($i = 13; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
            $key = $day->toDateString();
            $row = $trendRows->get($key);
            $views = (int) ($row?->total_views ?? 0);
            $unique = (int) ($row?->total_unique ?? 0);

            $maxDailyViews = max($maxDailyViews, $views);
            $trendTotalViews += $views;
            $trendTotalUnique += $unique;

            $dailyTrend[] = [
                'date' => $key,
                'label' => $day->locale('id')->translatedFormat('d M Y'),
                'date_label' => $day->format('d/m/Y'),
                'views' => $views,
                'unique' => $unique,
                'is_today' => $i === 0,
            ];
        }

        foreach ($dailyTrend as &$point) {
            $point['pct'] = $maxDailyViews > 0
                ? (int) round(($point['views'] / $maxDailyViews) * 100)
                : 0;
        }
        unset($point);

        $topPagesRaw = DailyPageView::query()
            ->whereDate('visit_date', '>=', $thirtyDaysAgo->toDateString())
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
        ]);

        $topNews = NewsArticle::query()
            ->where('is_published', true)
            ->orderByDesc('views_count')
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'brands' => Brand::query()->count(),
                'products' => Product::query()->count(),
                'news' => NewsArticle::query()->count(),
                'news_published' => NewsArticle::query()->where('is_published', true)->count(),
                'news_views_total' => (int) NewsArticle::query()->sum('views_count'),
                'downloads' => Download::query()->count(),
                'downloads_total' => (int) Download::query()->sum('downloads_count'),
                'messages_total' => ContactMessage::query()->count(),
                'unread_messages' => SiteData::unreadMessagesCount(),
                'subscribers' => NewsletterSubscriber::query()->count(),
                'subscribers_30d' => NewsletterSubscriber::query()
                    ->where('subscribed_at', '>=', $thirtyDaysAgo->copy()->startOfDay())
                    ->count(),
                'views_today' => (int) ($todayTotals?->total_views ?? 0),
                'unique_today' => (int) ($todayTotals?->total_unique ?? 0),
                'views_30d' => (int) ($last30Totals?->total_views ?? 0),
                'unique_30d' => (int) ($last30Totals?->total_unique ?? 0),
            ],
            'dailyTrend' => $dailyTrend,
            'trendSummary' => [
                'views' => $trendTotalViews,
                'unique' => $trendTotalUnique,
            ],
            'topNews' => $topNews,
            'topPages' => $topPages,
            'recentMessages' => ContactMessage::query()
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
