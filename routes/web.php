<?php

use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\BrandCollectionController as AdminBrandCollectionController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CareerPortalController as AdminCareerPortalController;
use App\Http\Controllers\Admin\CatalogSortOrderController as AdminCatalogSortOrderController;
use App\Http\Controllers\Admin\CatalogSpreadsheetController as AdminCatalogSpreadsheetController;
use App\Http\Controllers\Admin\CatalogStatusController as AdminCatalogStatusController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DownloadController as AdminDownloadController;
use App\Http\Controllers\Admin\EquipmentCategoryController as AdminEquipmentCategoryController;
use App\Http\Controllers\Admin\EquipmentItemController as AdminEquipmentItemController;
use App\Http\Controllers\Admin\FactoryLocationController as AdminFactoryLocationController;
use App\Http\Controllers\Admin\FoodserviceItemController as AdminFoodserviceItemController;
use App\Http\Controllers\Admin\GrammageController as AdminGrammageController;
use App\Http\Controllers\Admin\MediaLibraryController as AdminMediaLibraryController;
use App\Http\Controllers\Admin\NewsArticleController as AdminNewsArticleController;
use App\Http\Controllers\Admin\NewsletterSubscriberController as AdminNewsletterSubscriberController;
use App\Http\Controllers\Admin\OnlineStoreController as AdminOnlineStoreController;
use App\Http\Controllers\Admin\PackagingTypeController as AdminPackagingTypeController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PageSectionController as AdminPageSectionController;
use App\Http\Controllers\Admin\ProductBannerController as AdminProductBannerController;
use App\Http\Controllers\Admin\ProductCategoryController as AdminProductCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductTypeController as AdminProductTypeController;
use App\Http\Controllers\Admin\ProductVariantController as AdminProductVariantController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SalesContactController as AdminSalesContactController;
use App\Http\Controllers\Admin\SiteLinkController as AdminSiteLinkController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\SocialLinkController as AdminSocialLinkController;
use App\Http\Controllers\Admin\VcardController as AdminVcardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactSubmissionController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\LinkPageController;
use App\Http\Controllers\LocaleRedirectController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NewsletterSubscriptionController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ProductSearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StaticPageController;
use App\Http\Controllers\VcardController;
use Illuminate\Support\Facades\Route;

// Sitemap XML Publik (Multi-Bahasa)
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Redirect root "/" otomatis ke "/id" atau "/en" berdasarkan preferensi / negara pengunjung
Route::get('/', [LocaleRedirectController::class, 'home']);
Route::get('/links', [LocaleRedirectController::class, 'links']);

// Kartu Nama Digital Karyawan (vCard Publik — tidak diindeks mesin pencari)
Route::get('/vcard/{vcard:slug}', [VcardController::class, 'show'])->name('vcards.show');
Route::get('/vcard/{vcard:slug}/contact.vcf', [VcardController::class, 'downloadVcf'])
    ->middleware('throttle:downloads')
    ->name('vcards.vcf');

// Halaman Publik Multi-Bahasa SEO (/id/... dan /en/...)
Route::prefix('{locale}')
    ->whereIn('locale', ['id', 'en'])
    ->middleware(['set.locale', 'track.views'])
    ->group(function (): void {
        Route::view('/', 'pages.home')->name('home');
        Route::view('/about', 'pages.about')->name('about');
        Route::get('/products', [ProductCatalogController::class, 'index'])->name('products.index');
        Route::get('/products/supresso', [ProductCatalogController::class, 'supresso'])->name('products.supresso');
        Route::get('/products/non-supresso', [ProductCatalogController::class, 'nonSupresso'])->name('products.non-supresso');
        Route::get('/foodservice', [ProductCatalogController::class, 'foodservice'])->name('foodservice');
        Route::get('/equipment', [ProductCatalogController::class, 'equipment'])->name('equipment');
        Route::view('/businesses', 'pages.businesses')->name('businesses');
        Route::view('/store', 'pages.store')->name('store');
        Route::get('/news/{slug?}', [NewsController::class, 'index'])->name('news');
        Route::get('/downloads', [DownloadController::class, 'index'])->name('downloads');
        Route::get('/downloads/{download:slug}/file', [DownloadController::class, 'file'])
            ->middleware('throttle:downloads')
            ->name('downloads.file');
        Route::view('/career', 'pages.career')->name('career');
        Route::view('/contact', 'pages.contact')->name('contact');
        Route::get('/contact/captcha', [ContactSubmissionController::class, 'refreshCaptcha'])
            ->middleware('throttle:captcha')
            ->name('contact.captcha');
        Route::post('/contact/captcha/verify', [ContactSubmissionController::class, 'verifyCaptcha'])
            ->middleware('throttle:captcha')
            ->name('contact.captcha.verify');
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
        Route::get('/links', [LinkPageController::class, 'index'])->name('links');
        Route::get('/links/{siteLink}/go', [LinkPageController::class, 'redirect'])
            ->middleware('throttle:links')
            ->name('links.redirect');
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

// Panel Admin Bersama (dapat diakses Superadmin, Admin PIC, maupun Admin vCard)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin.panel', 'admin.idle', 'admin.activity'])
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'redirectToDashboard'])->name('index');
        Route::post('/session/ping', [DashboardController::class, 'ping'])->name('session.ping');

        // Profil & Kata Sandi Akun Sendiri
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');

        // Kartu Nama Digital Karyawan (vCard)
        Route::resource('vcards', AdminVcardController::class)->except(['show']);
        Route::patch('/vcards/{vcard}/status', [AdminVcardController::class, 'updateStatus'])
            ->name('vcards.status');
        Route::get('/vcards/{vcard}/qr.svg', [AdminVcardController::class, 'qrSvg'])
            ->name('vcards.qr');
    });

// Panel Admin Konten & Aplikasi (Superadmin & Admin PIC — diblokir 403 bagi Admin vCard)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin', 'admin.idle', 'admin.activity'])
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [AdminReportController::class, 'pdf'])->name('reports.pdf');
        Route::get('/reports/csv', [AdminReportController::class, 'csv'])->name('reports.csv');
        Route::get('/media', [AdminMediaLibraryController::class, 'manage'])->name('media.index');
        Route::post('/media/upload', [AdminMediaLibraryController::class, 'bulkUpload'])->name('media.bulk-upload');
        Route::delete('/media', [AdminMediaLibraryController::class, 'destroy'])->name('media.destroy');
        Route::delete('/media/unused', [AdminMediaLibraryController::class, 'purgeUnused'])->name('media.purge-unused');
        Route::get('/media-library', [AdminMediaLibraryController::class, 'index'])->name('media-library.index');
        Route::post('/media-library/upload', [AdminMediaLibraryController::class, 'upload'])->name('media-library.upload');

        // Saluran & Perusahaan
        Route::resource('social-links', AdminSocialLinkController::class)->except(['show']);
        Route::resource('links', AdminSiteLinkController::class)
            ->parameters(['links' => 'siteLink'])
            ->except(['show']);
        Route::resource('online-stores', AdminOnlineStoreController::class)->except(['show']);
        Route::resource('career-portals', AdminCareerPortalController::class)->except(['show']);
        Route::resource('factories', AdminFactoryLocationController::class)->except(['show']);
        Route::resource('sales-contacts', AdminSalesContactController::class)->except(['show']);

        // Katalog Produk
        Route::resource('product-categories', AdminProductCategoryController::class)->except(['show']);
        Route::resource('product-types', AdminProductTypeController::class)->except(['show']);
        Route::resource('packaging-types', AdminPackagingTypeController::class)->except(['show']);
        Route::resource('grammages', AdminGrammageController::class)->except(['show']);
        Route::resource('brands', AdminBrandController::class)->except(['show']);
        Route::resource('brand-collections', AdminBrandCollectionController::class)->except(['show']);
        Route::resource('product-variants', AdminProductVariantController::class)->except(['show']);
        Route::resource('products', AdminProductController::class)->except(['show']);
        Route::patch('/catalog-sort/{resource}', [AdminCatalogSortOrderController::class, 'update'])
            ->whereIn('resource', AdminCatalogSortOrderController::allowedResources())
            ->name('catalog-sort.update');
        Route::patch('/catalog-status/{resource}/{id}', [AdminCatalogStatusController::class, 'update'])
            ->whereIn('resource', AdminCatalogStatusController::allowedResources())
            ->whereNumber('id')
            ->name('catalog-status.update');
        Route::get('/catalog-spreadsheet', [AdminCatalogSpreadsheetController::class, 'index'])
            ->name('catalog-spreadsheet.index');
        Route::get('/catalog-spreadsheet/export', [AdminCatalogSpreadsheetController::class, 'export'])
            ->name('catalog-spreadsheet.export');
        Route::post('/catalog-spreadsheet/preview', [AdminCatalogSpreadsheetController::class, 'preview'])
            ->name('catalog-spreadsheet.preview');
        Route::post('/catalog-spreadsheet/commit', [AdminCatalogSpreadsheetController::class, 'commit'])
            ->name('catalog-spreadsheet.commit');
        Route::post('/catalog-spreadsheet/cancel', [AdminCatalogSpreadsheetController::class, 'cancel'])
            ->name('catalog-spreadsheet.cancel');
        Route::resource('product-banners', AdminProductBannerController::class)->except(['show']);
        Route::resource('foodservices', AdminFoodserviceItemController::class)->except(['show']);
        Route::resource('equipment-categories', AdminEquipmentCategoryController::class)->except(['show']);
        Route::resource('equipment-items', AdminEquipmentItemController::class)->except(['show']);

        // Konten & Publikasi
        Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
        Route::get('/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');
        Route::resource('pages.sections', AdminPageSectionController::class)
            ->scoped()
            ->except(['index', 'show']);
        Route::resource('news', AdminNewsArticleController::class)->except(['show']);
        Route::resource('downloads', AdminDownloadController::class)->except(['show']);

        // Interaksi Pengunjung
        Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::patch('/contact-messages/mark-all-read', [AdminContactMessageController::class, 'markAllRead'])->name('contact-messages.mark-all-read');
        Route::get('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'show'])->name('contact-messages.show');
        Route::patch('/contact-messages/{contactMessage}/unread', [AdminContactMessageController::class, 'markUnread'])->name('contact-messages.mark-unread');
        Route::delete('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

        Route::get('/subscribers', [AdminNewsletterSubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('/subscribers/export', [AdminNewsletterSubscriberController::class, 'export'])->name('subscribers.export');
        Route::get('/subscribers/emails', [AdminNewsletterSubscriberController::class, 'emails'])->name('subscribers.emails');
        Route::delete('/subscribers/{subscriber}', [AdminNewsletterSubscriberController::class, 'destroy'])->name('subscribers.destroy');
    });

// Panel Khusus Superadmin (Pengaturan Situs, Kompresi Media, Pengguna Admin, & Log Aktivitas — 403 bagi Admin PIC & Admin vCard)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'superadmin', 'admin.idle', 'admin.activity'])
    ->group(function (): void {
        Route::get('/settings', [AdminSiteSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSiteSettingController::class, 'update'])->name('settings.update');
        Route::put('/media/settings', [AdminMediaLibraryController::class, 'updateSettings'])->name('media.settings.update');
        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('/activity-logs/export', [AdminActivityLogController::class, 'export'])->name('activity-logs.export');
        Route::delete('/activity-logs/prune', [AdminActivityLogController::class, 'prune'])->name('activity-logs.prune');
    });
