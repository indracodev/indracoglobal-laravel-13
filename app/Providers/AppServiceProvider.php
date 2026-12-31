<?php

namespace App\Providers;

use App\Models\OnlineStore;
use App\Models\SalesContact;
use App\Support\SiteData;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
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
        Paginator::defaultView('vendor.pagination.admin-bootstrap-5');

        $trustedProxies = config('company.trusted_proxies');
        if (is_string($trustedProxies) && trim($trustedProxies) !== '') {
            $proxies = trim($trustedProxies) === '*'
                ? '*'
                : array_values(array_filter(array_map('trim', explode(',', $trustedProxies))));
            if ($proxies !== []) {
                TrustProxies::at($proxies);
            }
        }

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

        RateLimiter::for('links', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->ip());
        });

        RateLimiter::for('captcha', function (Request $request): Limit {
            return Limit::perMinute(15)->by($request->ip());
        });

        View::composer('components.sosmed', function (BladeView $view): void {
            $view->with('siteSocialLinks', SiteData::socialLinks());
        });

        View::composer(['partials.app-footer', 'partials.app-sidebar-mobile'], function (BladeView $view): void {
            $view->with('siteBrands', SiteData::brands());
        });

        View::composer('components.our-products', function (BladeView $view): void {
            $view->with([
                'siteBrands' => SiteData::brands(),
                'siteProductCategories' => SiteData::productCategories(),
            ]);
        });

        View::composer('partials.app-navbar-desktop', function (BladeView $view): void {
            $view->with([
                'siteBrands' => SiteData::brands(),
                'siteFoodservices' => SiteData::foodserviceItems(),
                'siteEquipmentCategories' => SiteData::equipmentCategories(),
                'siteOfficialStores' => SiteData::onlineStores(OnlineStore::TYPE_OFFICIAL),
                'siteMarketplaces' => SiteData::onlineStores(OnlineStore::TYPE_MARKETPLACE),
            ]);
        });

        View::composer(['pages.store', 'pages.businesses'], function (BladeView $view): void {
            $view->with([
                'siteOfficialStores' => SiteData::onlineStores(OnlineStore::TYPE_OFFICIAL),
                'siteMarketplaces' => SiteData::onlineStores(OnlineStore::TYPE_MARKETPLACE),
            ]);
        });

        View::composer('pages.products', function (BladeView $view): void {
            $view->with('siteMarketplaces', SiteData::onlineStores(OnlineStore::TYPE_MARKETPLACE));
        });

        View::composer('pages.career', function (BladeView $view): void {
            $view->with('siteCareerPortals', SiteData::careerPortals());
        });

        View::composer('pages.about', function (BladeView $view): void {
            $view->with('siteFactories', SiteData::factories());
        });

        View::composer('pages.contact', function (BladeView $view): void {
            $view->with([
                'siteDomesticSales' => SiteData::salesContacts(SalesContact::GROUP_DOMESTIC),
                'siteInternationalSales' => SiteData::salesContacts(SalesContact::GROUP_INTERNATIONAL),
            ]);
        });

        View::composer('admin.partials.admin-sidebar', function (BladeView $view): void {
            $count = auth()->user()?->isFullAdmin() ? SiteData::unreadMessagesCount() : 0;
            $view->with('unreadMessagesCount', $count);
        });
    }
}
