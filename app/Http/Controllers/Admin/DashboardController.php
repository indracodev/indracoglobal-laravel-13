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
    public function redirectToDashboard(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()?->defaultAdminRoute() ?? 'admin.dashboard');
    }

    public function ping(): Response
    {
        return response()->noContent();
    }

    public function index(): View
    {
        $today = today();
        $todayStr = $today->toDateString();
        $thirtyDaysAgo = $today->copy()->subDays(29);
        $thirtyDaysAgoStr = $thirtyDaysAgo->toDateString();
        $fourteenDaysAgoStr = $today->copy()->subDays(13)->toDateString();

        $todayTotals = DailyPageView::query()
            ->where('visit_date', $todayStr)
            ->selectRaw('COALESCE(SUM(views), 0) as total_views, COALESCE(SUM(unique_visitors), 0) as total_unique')
            ->first();

        $last30Totals = DailyPageView::query()
            ->where('visit_date', '>=', $thirtyDaysAgoStr)
            ->selectRaw('COALESCE(SUM(views), 0) as total_views, COALESCE(SUM(unique_visitors), 0) as total_unique')
            ->first();

        $trendRows = DailyPageView::query()
            ->where('visit_date', '>=', $fourteenDaysAgoStr)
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
        ]);

        $newsAggregate = NewsArticle::query()
            ->selectRaw('COUNT(*) as total_news, COALESCE(SUM(CASE WHEN is_published = 1 THEN 1 ELSE 0 END), 0) as published_news, COALESCE(SUM(views_count), 0) as total_views')
            ->first();

        $downloadAggregate = Download::query()
            ->selectRaw('COUNT(*) as total_files, COALESCE(SUM(downloads_count), 0) as total_downloads')
            ->first();

        $topNews = NewsArticle::query()
            ->select(['id', 'title', 'published_at', 'views_count'])
            ->where('is_published', true)
            ->orderByDesc('views_count')
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();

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
                ->select(['id', 'name', 'email', 'title', 'is_read', 'created_at'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
