<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\OnlineStore;
use App\Support\SiteData;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\View\View as BladeView;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        URL::defaults([
            'locale' => (string) config('company.default_locale', 'id'),
        ]);

        RateLimiter::for('login', function (Request $request): array {
            $email = Str::transliterate(Str::lower($request->string('email')->toString()));

            return [
                Limit::perMinute(10)->by($email.'|'.$request->ip()),
                Limit::perMinute(30)->by($request->ip()),
            ];
        });

        RateLimiter::for('contact', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('newsletter', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('search', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->ip());
        });

        RateLimiter::for('downloads', function (Request $request): Limit {
            return Limit::perMinute(30)->by($request->ip());
        });

        View::composer([
            'components.sosmed',
            'components.our-products',
            'partials.app-navbar-desktop',
            'partials.app-sidebar-mobile',
            'partials.app-footer',
            'pages.store',
            'pages.career',
            'pages.about',
            'pages.products',
            'pages.businesses',
        ], function (BladeView $view): void {
            $view->with([
                'siteSocialLinks' => SiteData::socialLinks(),
                'siteOfficialStores' => SiteData::onlineStores(OnlineStore::TYPE_OFFICIAL),
                'siteMarketplaces' => SiteData::onlineStores(OnlineStore::TYPE_MARKETPLACE),
                'siteCareerPortals' => SiteData::careerPortals(),
                'siteFactories' => SiteData::factories(),
                'siteBrands' => SiteData::brands(),
                'siteProductCategories' => SiteData::productCategories(),
                'siteFoodservices' => SiteData::foodserviceItems(),
                'siteEquipmentCategories' => SiteData::equipmentCategories(),
            ]);
        });

        View::composer('admin.partials.admin-sidebar', function (BladeView $view): void {
            $unreadMessagesCount = Schema::hasTable('contact_messages')
                ? ContactMessage::query()->where('is_read', false)->count()
                : 0;

            $view->with('unreadMessagesCount', $unreadMessagesCount);
        });
    }
}
