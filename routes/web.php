<?php

use App\Http\Controllers\Admin\CareerPortalController as AdminCareerPortalController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DownloadController as AdminDownloadController;
use App\Http\Controllers\Admin\FactoryLocationController as AdminFactoryLocationController;
use App\Http\Controllers\Admin\NewsArticleController as AdminNewsArticleController;
use App\Http\Controllers\Admin\NewsletterSubscriberController as AdminNewsletterSubscriberController;
use App\Http\Controllers\Admin\OnlineStoreController as AdminOnlineStoreController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\SocialLinkController as AdminSocialLinkController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactSubmissionController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsletterSubscriptionController;
use App\Http\Controllers\ProductSearchController;
use App\Http\Controllers\StaticPageController;
use App\Support\LocaleDetector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Redirect root "/" otomatis ke "/id" atau "/en" berdasarkan preferensi / negara pengunjung
Route::get('/', function (Request $request): RedirectResponse {
    return redirect()->route('home', ['locale' => LocaleDetector::detect($request)]);
});

// Halaman Publik Multi-Bahasa SEO (/id/... dan /en/...)
Route::prefix('{locale}')
    ->whereIn('locale', ['id', 'en'])
    ->middleware('set.locale')
    ->group(function (): void {
        Route::view('/', 'pages.home')->name('home');
        Route::view('/about', 'pages.about')->name('about');
        Route::view('/products', 'pages.products')->name('products.index');
        Route::view('/products/supresso', 'pages.products-supresso')->name('products.supresso');
        Route::view('/products/non-supresso', 'pages.products-non-supresso')->name('products.non-supresso');
        Route::view('/foodservice', 'pages.foodservice')->name('foodservice');
        Route::view('/equipment', 'pages.equipment')->name('equipment');
        Route::view('/businesses', 'pages.businesses')->name('businesses');
        Route::view('/store', 'pages.store')->name('store');
        Route::get('/news/{slug?}', [NewsController::class, 'index'])->name('news');
        Route::get('/downloads', [DownloadController::class, 'index'])->name('downloads');
        Route::get('/downloads/{download:slug}/file', [DownloadController::class, 'file'])->name('downloads.file');
        Route::view('/career', 'pages.career')->name('career');
        Route::view('/contact', 'pages.contact')->name('contact');
        Route::post('/contact', [ContactSubmissionController::class, 'store'])
            ->middleware('throttle:contact')
            ->name('contact.store');
        Route::post('/newsletter', [NewsletterSubscriptionController::class, 'store'])
            ->middleware('throttle:newsletter')
            ->name('newsletter.store');
        Route::get('/search/products', ProductSearchController::class)
            ->middleware('throttle:search')
            ->name('search.products');
        Route::get('/privacy', [StaticPageController::class, 'privacy'])->name('privacy');
        Route::get('/terms', [StaticPageController::class, 'terms'])->name('terms');
    });

// Autentikasi Admin
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Panel Admin (terproteksi autentikasi)
Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function (): void {
        Route::get('/', fn (): RedirectResponse => redirect()->route('admin.dashboard'))->name('index');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Struktural Situs
        Route::get('/settings', [AdminSiteSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSiteSettingController::class, 'update'])->name('settings.update');
        Route::resource('social-links', AdminSocialLinkController::class)->except(['show']);
        Route::resource('online-stores', AdminOnlineStoreController::class)->except(['show']);
        Route::resource('career-portals', AdminCareerPortalController::class)->except(['show']);
        Route::resource('factories', AdminFactoryLocationController::class)->except(['show']);

        // Konten & Publikasi
        Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
        Route::get('/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');
        Route::resource('news', AdminNewsArticleController::class)->except(['show']);
        Route::resource('downloads', AdminDownloadController::class)->except(['show']);

        // Interaksi Pengunjung
        Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::get('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'show'])->name('contact-messages.show');
        Route::delete('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

        Route::get('/subscribers', [AdminNewsletterSubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('/subscribers/export', [AdminNewsletterSubscriberController::class, 'export'])->name('subscribers.export');
        Route::delete('/subscribers/{subscriber}', [AdminNewsletterSubscriberController::class, 'destroy'])->name('subscribers.destroy');
    });
