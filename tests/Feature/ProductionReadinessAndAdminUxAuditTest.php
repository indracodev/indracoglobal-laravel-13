<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\BrandCollection;
use App\Models\ContactMessage;
use App\Models\Grammage;
use App\Models\NewsArticle;
use App\Models\NewsletterSubscriber;
use App\Models\PackagingType;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use App\Support\MediaLibrary;
use App\Support\SiteData;
use Closure;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionReadinessAndAdminUxAuditTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_application_web_routes_contain_no_closures_and_redirects_work(): void
    {
        foreach (Route::getRoutes() as $route) {
            if (in_array($route->uri(), ['up', 'storage/{path}'], true)) {
                continue;
            }

            $action = $route->getAction('uses');
            $this->assertFalse(
                $action instanceof Closure,
                sprintf('Route [%s] (%s) still uses a Closure and blocks php artisan route:cache.', $route->uri(), implode('|', $route->methods())),
            );
        }

        $this->withHeader('Accept-Language', 'id-ID,id;q=0.9')
            ->get('/')
            ->assertRedirect('/id');

        $this->withHeader('Accept-Language', 'id-ID,id;q=0.9')
            ->get('/links')
            ->assertRedirect('/id/links');

        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->admin)
            ->post(route('admin.session.ping'))
            ->assertNoContent();
    }

    public function test_asset_url_appends_filemtime_cache_buster_in_layouts(): void
    {
        SiteData::resetMemo();
        $url = SiteData::assetUrl('assets/css/app.css');

        $this->assertStringContainsString('assets/css/app.css?v=', $url);

        $this->get('/id')
            ->assertOk()
            ->assertSee('assets/css/app.css?v=', false)
            ->assertSee('assets/js/app.js?v=', false);

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('assets/css/admin.css?v=', false)
            ->assertSee('assets/js/admin.js?v=', false);
    }

    public function test_media_library_auto_focuses_preferred_folder_when_non_empty_and_falls_back_to_all(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/gayo-can.webp', 'fake-image');

        $this->assertArrayNotHasKey('online-stores', MediaLibrary::FOLDER_LABELS);

        $this->actingAs($this->admin)
            ->getJson(route('admin.media-library.index', [
                'folder' => 'auto',
                'preferred_folder' => 'products',
            ]))
            ->assertOk()
            ->assertJsonPath('active_folder', 'products')
            ->assertJsonPath('total', 1);

        $this->actingAs($this->admin)
            ->getJson(route('admin.media-library.index', [
                'folder' => 'auto',
                'preferred_folder' => 'news',
            ]))
            ->assertOk()
            ->assertJsonPath('active_folder', 'all');
    }

    public function test_admin_product_search_matches_type_packaging_and_grammage_and_destroy_preserves_filters(): void
    {
        $brand = Brand::query()->create([
            'name' => 'Supresso Audit',
            'slug' => 'supresso-audit',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $type = ProductType::query()->create([
            'slug' => 'kapsul-audit',
            'name' => ['id' => 'Kapsul Kopi', 'en' => 'Coffee Capsules'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $pack = PackagingType::query()->create([
            'slug' => 'kaleng-audit',
            'name' => ['id' => 'Kaleng', 'en' => 'Can'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $gram = Grammage::query()->create([
            'slug' => '60g-audit',
            'label' => '60 g (10 kapsul * 6 g)',
            'label_en' => '60 g (10 capsules * 6 g)',
            'weight_grams' => 60,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $product = Product::query()->create([
            'brand_id' => $brand->id,
            'product_type_id' => $type->id,
            'packaging_type_id' => $pack->id,
            'grammage_id' => $gram->id,
            'slug' => 'audit-sku-1',
            'name' => ['id' => 'Aceh Audit', 'en' => 'Aceh Audit'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.products.index', ['q' => 'kaleng kapsul 60']))
            ->assertOk()
            ->assertSee('audit-sku-1');

        $this->actingAs($this->admin)
            ->delete(route('admin.products.destroy', $product), [
                'return_brand_id' => $brand->id,
                'return_image_status' => 'missing',
                'return_q' => 'kaleng',
            ])
            ->assertRedirect(route('admin.products.index', [
                'brand_id' => $brand->id,
                'image_status' => 'missing',
                'q' => 'kaleng',
            ]));
    }

    public function test_admin_variant_image_status_filter_respects_supresso_vs_non_supresso_map_requirement(): void
    {
        $supresso = Brand::query()->create([
            'name' => 'Supresso Filter Brand',
            'slug' => 'supresso-filter-brand',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $standard = Brand::query()->create([
            'name' => 'Standard Filter Brand',
            'slug' => 'standard-filter-brand',
            'layout_type' => Brand::LAYOUT_STANDARD,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        ProductVariant::query()->create([
            'brand_id' => $supresso->id,
            'slug' => 'sup-missing-map',
            'name' => ['id' => 'Sup Tanpa Peta', 'en' => 'Sup No Map'],
            'circle_image' => 'variants/circles/a.webp',
            'map_image' => null,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ProductVariant::query()->create([
            'brand_id' => $standard->id,
            'slug' => 'std-complete-no-map',
            'name' => ['id' => 'Std Lengkap', 'en' => 'Std Complete'],
            'circle_image' => 'variants/circles/b.webp',
            'map_image' => null,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.product-variants.index', ['image_status' => 'missing']))
            ->assertOk()
            ->assertSee('sup-missing-map')
            ->assertDontSee('std-complete-no-map');

        $this->actingAs($this->admin)
            ->get(route('admin.product-variants.index', ['image_status' => 'present']))
            ->assertOk()
            ->assertSee('std-complete-no-map')
            ->assertDontSee('sup-missing-map');
    }

    public function test_admin_news_contact_messages_and_subscribers_support_live_filters(): void
    {
        NewsArticle::query()->create([
            'slug' => 'berita-kopi-terbit',
            'title' => ['id' => 'Festival Kopi Surabaya', 'en' => 'Surabaya Coffee Festival'],
            'body' => ['id' => '<p>Konten</p>', 'en' => '<p>Content</p>'],
            'published_at' => now()->toDateString(),
            'is_published' => true,
        ]);

        NewsArticle::query()->create([
            'slug' => 'berita-kopi-draf',
            'title' => ['id' => 'Draf Internal Kopi', 'en' => 'Internal Draft'],
            'body' => ['id' => '<p>Draf</p>', 'en' => '<p>Draft</p>'],
            'published_at' => now()->toDateString(),
            'is_published' => false,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.news.index', ['q' => 'Surabaya', 'status' => 'published']))
            ->assertOk()
            ->assertSee('berita-kopi-terbit')
            ->assertDontSee('berita-kopi-draf');

        ContactMessage::query()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'title' => 'Penawaran Kerjasama B2B',
            'message' => 'Halo INDRACO',
            'is_read' => false,
        ]);

        ContactMessage::query()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'title' => 'Sudah Ditindaklanjuti',
            'message' => 'Terima kasih',
            'is_read' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.contact-messages.index', ['q' => 'Budi', 'status' => 'unread']))
            ->assertOk()
            ->assertSee('budi@example.com')
            ->assertDontSee('siti@example.com');

        NewsletterSubscriber::query()->create([
            'email' => 'alpha.coffee@example.com',
            'locale' => 'id',
            'subscribed_at' => now(),
        ]);

        NewsletterSubscriber::query()->create([
            'email' => 'beta.tea@example.com',
            'locale' => 'id',
            'subscribed_at' => now(),
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.subscribers.index', ['locale' => 'id', 'q' => 'alpha.coffee']))
            ->assertOk()
            ->assertSee('alpha.coffee@example.com')
            ->assertDontSee('beta.tea@example.com');
    }

    public function test_unified_media_upload_deduplicates_identical_files_and_media_settings_update_from_media_page(): void
    {
        Storage::fake('public');

        $imgA = UploadedFile::fake()->image('dup-sample.png', 160, 160);
        $imgB = UploadedFile::fake()->image('dup-sample-copy.png', 160, 160);

        $first = $this->actingAs($this->admin)
            ->postJson(route('admin.media-library.upload'), [
                'file' => $imgA,
                'directory' => 'products',
                'profile' => 'standard',
            ])
            ->assertCreated()
            ->assertJsonPath('deduplicated', false);

        $firstPath = (string) $first->json('item.path');
        $this->assertStringStartsWith('media/', $firstPath);

        $second = $this->actingAs($this->admin)
            ->postJson(route('admin.media-library.upload'), [
                'file' => $imgB,
                'directory' => 'news',
                'profile' => 'standard',
            ])
            ->assertOk()
            ->assertJsonPath('deduplicated', true)
            ->assertJsonPath('item.path', $firstPath);

        $this->assertCount(1, Storage::disk('public')->allFiles());

        // Pembaruan pengaturan kompresi langsung dari halaman Pustaka Media
        $this->actingAs($this->admin)
            ->put(route('admin.media.settings.update'), [
                'media_max_dimension' => 1400,
                'media_wide_max_dimension' => 2000,
                'media_target_max_kb' => 750,
                'media_upload_max_mb' => 6,
            ])
            ->assertRedirect(route('admin.media.index'));

        $this->assertSame(1400, SiteData::mediaMaxDimension());
        $this->assertSame(2000, SiteData::mediaWideMaxDimension());
        $this->assertSame(750, SiteData::mediaTargetMaxKb());
        $this->assertSame(6, SiteData::mediaUploadMaxMb());
    }

    public function test_tabbed_settings_navbar_notification_center_and_catalog_drilldown_links(): void
    {
        ContactMessage::query()->create([
            'name' => 'Pengunjung Uji',
            'email' => 'uji@example.com',
            'title' => 'Tanya Produk',
            'message' => 'Halo',
            'is_read' => false,
        ]);
        SiteData::clearUnreadMessagesCache();

        // Pusat notifikasi muncul di header admin dengan jumlah pesan belum dibaca & tautan tab notifikasi
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pusat Notifikasi')
            ->assertSee('1 Pesan Kontak Belum Dibaca')
            ->assertSee(route('admin.settings.index', ['tab' => 'notifications']), false);

        // Pengaturan situs menggunakan tab & grup media tidak lagi tampil di halaman pengaturan situs
        $this->actingAs($this->admin)
            ->get(route('admin.settings.index', ['tab' => 'notifications']))
            ->assertOk()
            ->assertSee('id="settings-tab-notifications"', false)
            ->assertDontSee('id="settings-tab-media"', false);

        // Tautan drill-down 1 klik pada daftar Merek & Varian
        $brand = Brand::query()->create([
            'name' => 'Drilldown Brand',
            'slug' => 'drilldown-brand',
            'layout_type' => Brand::LAYOUT_STANDARD,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $variant = ProductVariant::query()->create([
            'brand_id' => $brand->id,
            'slug' => 'drilldown-var',
            'name' => ['id' => 'Drilldown Var', 'en' => 'Drilldown Var'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.brands.index'))
            ->assertOk()
            ->assertSee(route('admin.product-variants.index', ['brand_id' => $brand->id]), false)
            ->assertSee(route('admin.products.index', ['brand_id' => $brand->id]), false);

        $this->actingAs($this->admin)
            ->get(route('admin.product-variants.index'))
            ->assertOk()
            ->assertSee(route('admin.products.index', ['brand_id' => $brand->id, 'variant_id' => $variant->id]));
    }

    public function test_catalog_inline_sort_order_endpoint_and_draggable_table_modes(): void
    {
        $supresso = Brand::query()->create([
            'name' => 'Supresso Sort',
            'slug' => 'supresso-sort',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $standard = Brand::query()->create([
            'name' => 'Standard Sort',
            'slug' => 'standard-sort',
            'layout_type' => Brand::LAYOUT_STANDARD,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $collection = BrandCollection::query()->create([
            'brand_id' => $supresso->id,
            'slug' => 'single-origin-sort',
            'name' => ['id' => 'Single Origin Sort', 'en' => 'Single Origin Sort'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $variantA = ProductVariant::query()->create([
            'brand_id' => $supresso->id,
            'brand_collection_id' => $collection->id,
            'slug' => 'var-a-sort',
            'name' => ['id' => 'Varian A', 'en' => 'Variant A'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $variantB = ProductVariant::query()->create([
            'brand_id' => $supresso->id,
            'brand_collection_id' => $collection->id,
            'slug' => 'var-b-sort',
            'name' => ['id' => 'Varian B', 'en' => 'Variant B'],
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $skuA = Product::query()->create([
            'brand_id' => $standard->id,
            'slug' => 'sku-a-sort',
            'name' => ['id' => 'SKU A', 'en' => 'SKU A'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $skuB = Product::query()->create([
            'brand_id' => $standard->id,
            'slug' => 'sku-b-sort',
            'name' => ['id' => 'SKU B', 'en' => 'SKU B'],
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // Guest tidak boleh mengakses endpoint reorder
        $this->patchJson(route('admin.catalog-sort.update', 'brands'), [
            'items' => [['id' => $supresso->id, 'sort_order' => 5]],
        ])->assertUnauthorized();

        // Batch reorder Merek, Varian, & SKU
        $this->actingAs($this->admin)
            ->patchJson(route('admin.catalog-sort.update', 'brands'), [
                'items' => [
                    ['id' => $standard->id, 'sort_order' => 1],
                    ['id' => $supresso->id, 'sort_order' => 2],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('updated', 2);

        $this->assertSame(1, $standard->fresh()->sort_order);
        $this->assertSame(2, $supresso->fresh()->sort_order);

        $this->actingAs($this->admin)
            ->patchJson(route('admin.catalog-sort.update', 'product-variants'), [
                'items' => [
                    ['id' => $variantB->id, 'sort_order' => 1],
                    ['id' => $variantA->id, 'sort_order' => 2],
                ],
            ])
            ->assertOk();

        $this->assertSame(1, $variantB->fresh()->sort_order);
        $this->assertSame(2, $variantA->fresh()->sort_order);

        $this->actingAs($this->admin)
            ->patchJson(route('admin.catalog-sort.update', 'products'), [
                'items' => [
                    ['id' => $skuB->id, 'sort_order' => 1],
                    ['id' => $skuA->id, 'sort_order' => 2],
                ],
            ])
            ->assertOk();

        $this->assertSame(1, $skuB->fresh()->sort_order);
        $this->assertSame(2, $skuA->fresh()->sort_order);

        // Mode drag-and-drop aktif saat Varian disaring per Koleksi, dan SKU disaring per Merek non-Supresso
        $this->actingAs($this->admin)
            ->get(route('admin.brand-collections.index'))
            ->assertOk()
            ->assertSee('data-sort-draggable="1"', false)
            ->assertSee(route('admin.product-variants.index', ['brand_id' => $supresso->id, 'collection_id' => $collection->id]));

        $this->actingAs($this->admin)
            ->get(route('admin.product-variants.index', ['brand_id' => $supresso->id, 'collection_id' => $collection->id]))
            ->assertOk()
            ->assertSee('data-sort-draggable="1"', false);

        $this->actingAs($this->admin)
            ->get(route('admin.products.index', ['brand_id' => $standard->id]))
            ->assertOk()
            ->assertSee('data-sort-draggable="1"', false);
    }

    public function test_catalog_status_toggle_hides_inactive_non_supresso_variant_and_updates_supresso_sitemap(): void
    {
        $supresso = Brand::query()->create([
            'name' => 'Supresso Status',
            'slug' => 'supresso-status',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $standard = Brand::query()->create([
            'name' => 'Standard Status',
            'slug' => 'standard-status',
            'layout_type' => Brand::LAYOUT_STANDARD,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $activeVariant = ProductVariant::query()->create([
            'brand_id' => $standard->id,
            'slug' => 'var-aktif-status',
            'name' => ['id' => 'Varian Aktif', 'en' => 'Active Variant'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $inactiveVariant = ProductVariant::query()->create([
            'brand_id' => $standard->id,
            'slug' => 'var-hidden-status',
            'name' => ['id' => 'Varian Disembunyikan', 'en' => 'Hidden Variant'],
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $visibleSku = Product::query()->create([
            'brand_id' => $standard->id,
            'product_variant_id' => $activeVariant->id,
            'slug' => 'sku-terlihat',
            'name' => ['id' => 'SKU Terlihat Publik', 'en' => 'Visible SKU'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $hiddenByVariantSku = Product::query()->create([
            'brand_id' => $standard->id,
            'product_variant_id' => $inactiveVariant->id,
            'slug' => 'sku-ikut-sembunyi',
            'name' => ['id' => 'SKU Ikut Sembunyi', 'en' => 'Hidden By Variant SKU'],
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // Guest ditolak
        $this->patchJson(route('admin.catalog-status.update', ['resource' => 'product-variants', 'id' => $inactiveVariant->id]), [
            'is_active' => false,
        ])->assertUnauthorized();

        // Nonaktifkan varian non-Supresso via switch 1 klik -> SKU di bawahnya langsung hilang dari halaman publik
        $this->actingAs($this->admin)
            ->patchJson(route('admin.catalog-status.update', ['resource' => 'product-variants', 'id' => $inactiveVariant->id]), [
                'is_active' => false,
            ])
            ->assertOk()
            ->assertJsonPath('is_active', false);

        $this->get('/id/products/non-supresso?brand=standard-status')
            ->assertOk()
            ->assertSee('SKU Terlihat Publik')
            ->assertDontSee('SKU Ikut Sembunyi');

        // Filter status di admin Varian & Produk menemukan item aktif / nonaktif
        $this->actingAs($this->admin)
            ->get(route('admin.product-variants.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('var-hidden-status')
            ->assertDontSee('var-aktif-status');

        $this->actingAs($this->admin)
            ->patchJson(route('admin.catalog-status.update', ['resource' => 'products', 'id' => $visibleSku->id]), [
                'is_active' => false,
            ])
            ->assertOk()
            ->assertJsonPath('is_active', false);

        $this->actingAs($this->admin)
            ->get(route('admin.products.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('sku-terlihat')
            ->assertDontSee('sku-ikut-sembunyi');

        // Menonaktifkan merek Supresso mengeluarkan /products/supresso dari sitemap.xml
        $this->actingAs($this->admin)
            ->patchJson(route('admin.catalog-status.update', ['resource' => 'brands', 'id' => $supresso->id]), [
                'is_active' => false,
            ])
            ->assertOk()
            ->assertJsonPath('is_active', false);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertDontSee('/products/supresso');

        // Aktifkan kembali merek Supresso -> kembali masuk sitemap.xml
        $this->actingAs($this->admin)
            ->patchJson(route('admin.catalog-status.update', ['resource' => 'brands', 'id' => $supresso->id]), [
                'is_active' => true,
            ])
            ->assertOk()
            ->assertJsonPath('is_active', true);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('/products/supresso');
    }

    public function test_custom_auth_styled_error_pages_and_security_hardening_files_work(): void
    {
        $this->get('/id/halaman-tidak-ditemukan-uji')
            ->assertNotFound()
            ->assertSee('404')
            ->assertSee('Halaman Tidak Ditemukan')
            ->assertSee('assets/css/auth.css?v=', false)
            ->assertSee('noindex, nofollow');

        $this->get('/en/missing-page-test')
            ->assertNotFound()
            ->assertSee('404')
            ->assertSee('Page Not Found')
            ->assertSee('Back to Home');

        $this->assertFileExists(storage_path('app/public/.htaccess'));
        $htaccess = (string) file_get_contents(storage_path('app/public/.htaccess'));
        $this->assertStringContainsString('php_flag engine off', $htaccess);

        $robots = (string) file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Sitemap:', $robots);
    }
}
