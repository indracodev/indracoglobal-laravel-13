<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\Brand;
use App\Models\EquipmentCategory;
use App\Models\EquipmentItem;
use App\Models\NewsArticle;
use App\Models\OnlineStore;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SalesContact;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\ContactCaptcha;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Database\Seeders\PageSectionSeeder;
use Database\Seeders\PublicationsAndPagesSeeder;
use Database\Seeders\SiteStructureSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CmsEditabilityAndAdminAccountsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteStructureSeeder::class);
        SiteData::clearCache();

        $this->admin = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin@indracoglobal.com',
            'password' => 'PasswordAwal123!',
            'is_admin' => true,
        ]);
    }

    public function test_admin_can_upload_and_reset_branding_and_seo_assets(): void
    {
        Storage::fake('public');

        $logoLight = UploadedFile::fake()->image('logo-light.png', 200, 80);
        $favicon = UploadedFile::fake()->image('favicon.png', 64, 64);
        $ogImage = UploadedFile::fake()->image('og-banner.jpg', 1200, 630);
        $authBg = UploadedFile::fake()->image('login-bg.jpg', 1280, 720);

        $response = $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'settings' => [
                'default_theme' => 'light',
                'theme_control_style' => 'toggle',
                'default_locale' => 'auto',
                'admin_idle_timeout_minutes' => '30',
                'contact_notify_enabled' => '0',
                'seo_default_description' => [
                    'id' => 'Deskripsi SEO Kustom Bahasa Indonesia',
                    'en' => 'Custom English SEO Meta Description',
                ],
                'google_site_verification' => 'abc123XYZ_verification-token',
                'google_analytics_id' => 'g-abc1234567',
            ],
            'images' => [
                'logo_main_light' => $logoLight,
                'site_favicon' => $favicon,
                'seo_og_image' => $ogImage,
                'auth_bg_image' => $authBg,
            ],
        ]);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('success');

        SiteData::resetMemo();

        $storedLogo = SiteData::setting('logo_main_light');
        $storedFavicon = SiteData::setting('site_favicon');
        $storedOg = SiteData::setting('seo_og_image');
        $storedAuthBg = SiteData::setting('auth_bg_image');

        $this->assertNotSame('', $storedLogo);
        Storage::disk('public')->assertExists($storedLogo);
        Storage::disk('public')->assertExists($storedFavicon);
        Storage::disk('public')->assertExists($storedOg);
        Storage::disk('public')->assertExists($storedAuthBg);

        // Pastikan aset & SEO tampil di halaman publik
        $publicHome = $this->get('/id');
        $publicHome->assertOk();
        $publicHome->assertSee('Deskripsi SEO Kustom Bahasa Indonesia', false);
        $publicHome->assertSee('google-site-verification', false);
        $publicHome->assertSee('abc123XYZ_verification-token', false);
        $publicHome->assertSee('G-ABC1234567', false);
        $publicHome->assertSee(SiteData::brandingUrl('site_favicon'), false);
        $publicHome->assertSee(SiteData::brandingUrl('seo_og_image'), false);

        $publicHomeEn = $this->get('/en');
        $publicHomeEn->assertOk();
        $publicHomeEn->assertSee('Custom English SEO Meta Description', false);

        // Pastikan latar halaman masuk memakai custom image
        auth()->logout();
        $loginPage = $this->get('/login');
        $loginPage->assertOk();
        $loginPage->assertSee(SiteData::brandingUrl('auth_bg_image'), false);
        $loginPage->assertSee(SiteData::brandingUrl('logo_main_light'), false);

        // Pastikan laporan PDF tetap berhasil dirender dengan logo kustom
        $pdfRes = $this->actingAs($this->admin)->get(route('admin.reports.pdf'));
        $pdfRes->assertOk();
        $this->assertSame('application/pdf', $pdfRes->headers->get('Content-Type'));

        // Reset gambar ke bawaan dan pastikan berkas lama terhapus dari storage
        $resetRes = $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'settings' => [
                'default_theme' => 'light',
                'theme_control_style' => 'toggle',
                'default_locale' => 'auto',
                'admin_idle_timeout_minutes' => '30',
                'contact_notify_enabled' => '0',
            ],
            'reset_images' => [
                'logo_main_light' => '1',
                'site_favicon' => '1',
                'seo_og_image' => '1',
                'auth_bg_image' => '1',
            ],
        ]);

        $resetRes->assertRedirect(route('admin.settings.index'));
        SiteData::resetMemo();

        $this->assertFalse(SiteData::brandingIsCustom('logo_main_light'));
        Storage::disk('public')->assertMissing($storedLogo);
        Storage::disk('public')->assertMissing($storedFavicon);
        Storage::disk('public')->assertMissing($storedOg);
        Storage::disk('public')->assertMissing($storedAuthBg);
    }

    public function test_invalid_ga4_or_google_verification_payloads_are_rejected(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'settings' => [
                'default_theme' => 'light',
                'theme_control_style' => 'toggle',
                'default_locale' => 'auto',
                'admin_idle_timeout_minutes' => '30',
                'contact_notify_enabled' => '0',
                'google_analytics_id' => 'G-123"><script>alert(1)</script>',
                'google_site_verification' => 'bad"token><script>',
            ],
        ]);

        $response->assertSessionHasErrors([
            'settings.google_analytics_id',
            'settings.google_site_verification',
        ]);
    }

    public function test_admin_can_update_own_profile_and_password(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('Profil &amp; Keamanan Akun', false);

        $this->actingAs($this->admin)
            ->put(route('admin.profile.update'), [
                'name' => 'Admin Diperbarui',
                'email' => 'ADMIN.BARU@indracoglobal.com',
            ])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success');

        $this->admin->refresh();
        $this->assertSame('Admin Diperbarui', $this->admin->name);
        $this->assertSame('admin.baru@indracoglobal.com', $this->admin->email);

        // Kata sandi lama salah harus ditolak
        $this->actingAs($this->admin)
            ->put(route('admin.profile.password'), [
                'current_password' => 'SalahTotal123!',
                'password' => 'KataSandiBaru99!',
                'password_confirmation' => 'KataSandiBaru99!',
            ])
            ->assertSessionHasErrorsIn('passwordUpdate', ['current_password']);

        // Kata sandi lama benar harus berhasil
        $this->actingAs($this->admin)
            ->put(route('admin.profile.password'), [
                'current_password' => 'PasswordAwal123!',
                'password' => 'KataSandiBaru99!',
                'password_confirmation' => 'KataSandiBaru99!',
            ])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success');

        $this->admin->refresh();
        $this->assertTrue(Hash::check('KataSandiBaru99!', $this->admin->password));
    }

    public function test_admin_users_crud_enforces_self_and_last_admin_protections(): void
    {
        // Tidak boleh mencabut hak admin dari diri sendiri
        $this->actingAs($this->admin)
            ->put(route('admin.users.update', $this->admin), [
                'name' => $this->admin->name,
                'email' => $this->admin->email,
                'is_admin' => '0',
            ])
            ->assertSessionHas('error');

        $this->admin->refresh();
        $this->assertTrue($this->admin->is_admin);

        // Tidak boleh menghapus diri sendiri
        $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $this->admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);

        // Tambah admin kedua
        $this->actingAs($this->admin)
            ->post(route('admin.users.store'), [
                'name' => 'PIC Kedua',
                'email' => 'pic2@indracoglobal.com',
                'password' => 'SandiPicDua123!',
                'password_confirmation' => 'SandiPicDua123!',
                'is_admin' => '1',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $secondAdmin = User::query()->where('email', 'pic2@indracoglobal.com')->firstOrFail();
        $this->assertTrue($secondAdmin->is_admin);

        // Ubah admin kedua menjadi non-admin, lalu hapus
        $this->actingAs($this->admin)
            ->put(route('admin.users.update', $secondAdmin), [
                'name' => 'PIC Kedua Nonaktif',
                'email' => 'pic2@indracoglobal.com',
                'is_admin' => '0',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $secondAdmin->refresh();
        $this->assertFalse($secondAdmin->is_admin);

        $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $secondAdmin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $secondAdmin->id]);
    }

    public function test_sales_contacts_crud_renders_dynamically_on_public_contact_page(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.sales-contacts.store'), [
                'group' => SalesContact::GROUP_DOMESTIC,
                'label' => 'Corporate Gifting',
                'email' => 'gifting@indracoglobal.com',
                'is_foreign_term' => '1',
                'sort_order' => 10,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.sales-contacts.index'))
            ->assertSessionHas('success');

        $created = SalesContact::query()->where('email', 'gifting@indracoglobal.com')->firstOrFail();

        $contactPage = $this->get('/id/contact');
        $contactPage->assertOk();
        $contactPage->assertSee('Corporate Gifting');
        $contactPage->assertSee('gifting@indracoglobal.com');

        // Ubah & nonaktifkan, pastikan hilang dari halaman publik
        $this->actingAs($this->admin)
            ->put(route('admin.sales-contacts.update', $created), [
                'group' => SalesContact::GROUP_INTERNATIONAL,
                'label' => 'Export Asia',
                'email' => 'export@indracoglobal.com',
                'is_foreign_term' => '1',
                'sort_order' => 2,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.sales-contacts.index'));

        $this->get('/id/contact')
            ->assertOk()
            ->assertDontSee('export@indracoglobal.com');

        $this->actingAs($this->admin)
            ->delete(route('admin.sales-contacts.destroy', $created))
            ->assertRedirect(route('admin.sales-contacts.index'));

        $this->assertDatabaseMissing('sales_contacts', ['id' => $created->id]);
    }

    public function test_products_page_syncs_indraco_store_logo_from_online_store_record(): void
    {
        $store = OnlineStore::query()->where('slug', 'indraco-store')->firstOrFail();
        $store->update([
            'logo_dark' => 'online-stores/custom-indraco-store-dark.png',
        ]);
        SiteData::clearCache();

        $this->get('/id/products')
            ->assertOk()
            ->assertSee('storage/online-stores/custom-indraco-store-dark.png', false);
    }

    public function test_contact_notification_email_respects_toggle_setting(): void
    {
        Mail::fake();

        // Saat nonaktif (default), tidak mengirim surel
        $this->submitValidContactForm('Pesan Tanpa Notif');
        Mail::assertNothingSent();

        // Aktifkan notifikasi & set surel penerima
        SiteSetting::query()->where('key', 'contact_notify_enabled')->update(['value' => ['value' => '1']]);
        SiteSetting::query()->where('key', 'contact_notify_email')->update(['value' => ['value' => 'pic-notif@indracoglobal.com']]);
        SiteData::clearCache();

        $this->submitValidContactForm('Pesan Dengan Notif');

        Mail::assertSent(ContactMessageReceived::class, static function (ContactMessageReceived $mail): bool {
            return $mail->hasTo('pic-notif@indracoglobal.com')
                && $mail->contactMessage->title === 'Pesan Dengan Notif';
        });
    }

    private function submitValidContactForm(string $subject): void
    {
        $this->get('/id/contact')->assertOk();
        $answer = (string) session(ContactCaptcha::SESSION_ANSWER_KEY);
        $this->assertNotSame('', $answer);

        $this->post('/id/contact', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'title' => $subject,
            'message' => 'Halo INDRACO, saya ingin menanyakan kerja sama distribusi.',
            'captcha_answer' => $answer,
        ])->assertSessionHas('contact_success');
    }

    public function test_media_uploader_auto_resizes_and_converts_to_webp_respecting_admin_settings(): void
    {
        Storage::fake('public');

        // Atur profil dimensi & kompresi via Pengaturan Situs
        $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'settings' => [
                'media_max_dimension' => '1000',
                'media_wide_max_dimension' => '1600',
                'media_target_max_kb' => '300',
                'media_upload_max_mb' => '6',
            ],
        ])->assertRedirect(route('admin.settings.index'))
            ->assertSessionHas('success');

        SiteData::resetMemo();
        $this->assertSame(1000, SiteData::mediaMaxDimension());
        $this->assertSame(1600, SiteData::mediaWideMaxDimension());
        $this->assertSame(300, SiteData::mediaTargetMaxKb());
        $this->assertSame(6, SiteData::mediaUploadMaxMb());

        // 1. Berita (profil standar): 2000x1000 JPG -> 1000x500 WebP <= 300 KB
        $newsUpload = UploadedFile::fake()->image('berita-besar.jpg', 2000, 1000);
        $this->actingAs($this->admin)->post(route('admin.news.store'), [
            'title_id' => 'Berita Uji Kompresi',
            'body_id' => 'Konten berita uji kompresi otomatis.',
            'published_at' => now()->toDateString(),
            'is_published' => '1',
            'image' => $newsUpload,
        ])->assertRedirect(route('admin.news.index'));

        $article = NewsArticle::query()->where('slug', 'berita-uji-kompresi')->firstOrFail();
        $this->assertNotNull($article->image);
        $this->assertStringEndsWith('.webp', $article->image);
        Storage::disk('public')->assertExists($article->image);

        $newsDiskPath = Storage::disk('public')->path($article->image);
        $newsSize = getimagesize($newsDiskPath);
        $this->assertIsArray($newsSize);
        $this->assertSame(1000, $newsSize[0]);
        $this->assertSame(500, $newsSize[1]);
        $this->assertSame(IMAGETYPE_WEBP, $newsSize[2]);
        $this->assertLessThanOrEqual(300 * 1024, filesize($newsDiskPath));

        // 2. Profil lebar (wide): 2400x1200 JPG -> 1600x800 WebP
        $widePath = MediaUploader::store(
            UploadedFile::fake()->image('latar.jpg', 2400, 1200),
            'factories',
            'public',
            MediaUploader::PROFILE_WIDE,
        );
        $this->assertStringEndsWith('.webp', $widePath);
        $wideSize = getimagesize(Storage::disk('public')->path($widePath));
        $this->assertSame(1600, $wideSize[0]);
        $this->assertSame(800, $wideSize[1]);

        // 3. Profil preserve_format (OG Image / Logo Utama Terang): 2000x1000 PNG -> 1000x500 tetap PNG
        $preservedPath = MediaUploader::store(
            UploadedFile::fake()->image('logo-utama.png', 2000, 1000),
            'branding',
            'public',
            MediaUploader::PROFILE_PRESERVE_FORMAT,
        );
        $this->assertStringEndsWith('.png', $preservedPath);
        $preservedSize = getimagesize(Storage::disk('public')->path($preservedPath));
        $this->assertSame(1000, $preservedSize[0]);
        $this->assertSame(500, $preservedSize[1]);
        $this->assertSame(IMAGETYPE_PNG, $preservedSize[2]);

        // 4. Gambar kecil (400x300) tidak diperbesar, tetap 400x300 dan terkonversi ke WebP
        $smallPath = MediaUploader::store(
            UploadedFile::fake()->image('kecil.png', 400, 300),
            'products',
        );
        $this->assertStringEndsWith('.webp', $smallPath);
        $smallSize = getimagesize(Storage::disk('public')->path($smallPath));
        $this->assertSame(400, $smallSize[0]);
        $this->assertSame(300, $smallSize[1]);

        // 5. Validasi menolak dimensi di luar rentang aman
        $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'settings' => [
                'media_max_dimension' => '100',
                'media_wide_max_dimension' => '9999',
                'media_target_max_kb' => '9999',
                'media_upload_max_mb' => '99',
            ],
        ])->assertSessionHasErrors([
            'settings.media_max_dimension',
            'settings.media_wide_max_dimension',
            'settings.media_target_max_kb',
            'settings.media_upload_max_mb',
        ]);
    }

    public function test_admin_sidebar_tree_auto_expands_active_nested_branch_only(): void
    {
        $productsPage = $this->actingAs($this->admin)->get(route('admin.products.index'));
        $productsPage->assertOk();
        $productsPage->assertSee('class="collapse show" id="navTreeCatalog"', false);
        $productsPage->assertSee('class="collapse show" id="navTreeConsumerProducts"', false);
        $productsPage->assertSee('class="collapse " id="navTreeMasterAttributes"', false);
        $productsPage->assertSee('class="collapse " id="navTreeSettings"', false);

        $settingsPage = $this->actingAs($this->admin)->get(route('admin.settings.index'));
        $settingsPage->assertOk();
        $settingsPage->assertSee('class="collapse show" id="navTreeSettings"', false);
        $settingsPage->assertSee('class="collapse " id="navTreeCatalog"', false);
    }

    public function test_static_page_section_tracing_smart_fields_and_deactivation(): void
    {
        $this->seed(PublicationsAndPagesSeeder::class);
        $this->seed(PageSectionSeeder::class);
        SiteData::clearCache();

        $homePage = Page::query()->where('slug', 'home')->firstOrFail();
        $privacyPage = Page::query()->where('slug', 'privacy')->firstOrFail();
        $productsPage = Page::query()->where('slug', 'products')->firstOrFail();
        $linksPage = Page::query()->where('slug', 'links')->firstOrFail();

        // 1. Editor dokumen hanya muncul di privacy/terms, tidak di home
        $this->actingAs($this->admin)
            ->get(route('admin.pages.edit', $homePage))
            ->assertOk()
            ->assertDontSee('Konten Dokumen Kustom (ID)')
            ->assertSee('Lihat Halaman Publik');

        $this->actingAs($this->admin)
            ->get(route('admin.pages.edit', $privacyPage))
            ->assertOk()
            ->assertSee('Konten Dokumen Kustom (ID)');

        // 2. Form section newsletter hanya menampilkan field judul (tanpa year/gambar)
        $newsletterSec = PageSection::query()
            ->where('page_id', $homePage->id)
            ->where('section_key', 'newsletter')
            ->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.pages.sections.edit', [$homePage, $newsletterSec]))
            ->assertOk()
            ->assertSee('Judul Bagian (ID)')
            ->assertDontSee('name="year"', false)
            ->assertDontSee('name="image_light"', false)
            ->assertDontSee('name="image_dark"', false);

        // 3. Kunci section tidak dikenali di home ditolak, sedangkan prefiks focus_* diterima & tampil di beranda
        $this->actingAs($this->admin)
            ->post(route('admin.pages.sections.store', $homePage), [
                'section_key' => 'random_unused_block',
                'title_id' => 'Tidak Valid',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('section_key');

        $this->actingAs($this->admin)
            ->post(route('admin.pages.sections.store', $homePage), [
                'section_key' => 'focus_export_global',
                'label' => 'Fokus Ekspor Global',
                'title_id' => 'Ekspor Global Dinamis',
                'body_id' => '<p>Menjangkau pasar dunia.</p>',
                'sort_order' => 8,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.pages.edit', $homePage));

        $this->get('/id')
            ->assertOk()
            ->assertSee('Ekspor Global Dinamis');

        // 4. Menonaktifkan section fixed (store_promo) benar-benar menyembunyikan blok di beranda
        $storePromo = PageSection::query()
            ->where('page_id', $homePage->id)
            ->where('section_key', 'store_promo')
            ->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.pages.sections.update', [$homePage, $storePromo]), [
                'section_key' => 'tampered_key', // harus diabaikan karena fixed
                'label' => 'Promo INDRACO Store',
                'body_id' => '<p>Promo disembunyikan.</p>',
                'sort_order' => 9,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.pages.edit', $homePage));

        $storePromo->refresh();
        $this->assertSame('store_promo', $storePromo->section_key);
        $this->assertFalse($storePromo->is_active);

        $this->get('/id')
            ->assertOk()
            ->assertDontSee('cart-indracostore.png');

        // 5. Halaman links & CTA products dapat diubah via Halaman Statis
        $this->actingAs($this->admin)
            ->put(route('admin.pages.update', $linksPage), [
                'title_id' => 'Pusat Tautan INDRACO',
                'meta_description_id' => 'Meta tautan kustom INDRACO',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.pages.edit', $linksPage));

        $this->get('/id/links')
            ->assertOk()
            ->assertSee('Pusat Tautan INDRACO')
            ->assertSee('Meta tautan kustom INDRACO');

        $orderCta = PageSection::query()
            ->where('page_id', $productsPage->id)
            ->where('section_key', 'order_cta')
            ->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.pages.sections.update', [$productsPage, $orderCta]), [
                'section_key' => 'order_cta',
                'label' => 'Ajakan Pemesanan Produk',
                'title_id' => 'Belanja Produk Resmi Kami',
                'subtitle_id' => 'Gerai Online Utama',
                'body_id' => '<p>Tersedia juga di marketplace pilihan</p>',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.pages.edit', $productsPage));

        $this->get('/id/products')
            ->assertOk()
            ->assertSee('Belanja Produk Resmi Kami')
            ->assertSee('Gerai Online Utama')
            ->assertSee('Tersedia juga di marketplace pilihan');
    }

    public function test_admin_can_prefill_duplicate_forms_for_products_variants_equipment_and_news(): void
    {
        $brand = Brand::query()->create([
            'name' => 'Supresso',
            'slug' => 'supresso',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
        ]);

        $variant = ProductVariant::query()->create([
            'brand_id' => $brand->id,
            'slug' => 'aceh-gayo',
            'name' => ['id' => 'Aceh Gayo', 'en' => 'Aceh Gayo'],
            'color_hex' => '#1a6b54',
            'roast_level' => 'Full City Roast',
            'circle_image' => 'variants/circles/orig.webp',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'brand_id' => $brand->id,
            'product_variant_id' => $variant->id,
            'slug' => 'supresso-aceh-gayo-200g',
            'name' => ['id' => 'Supresso Aceh Gayo 200g', 'en' => 'Supresso Aceh Gayo 200g'],
            'buy_url' => 'https://indracostore.com/aceh-gayo',
            'image' => 'products/orig.webp',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $eqCat = EquipmentCategory::query()->create([
            'slug' => 'mesin-kapsul',
            'name' => ['id' => 'Mesin Kapsul', 'en' => 'Capsule Machines'],
            'is_active' => true,
        ]);

        $eqItem = EquipmentItem::query()->create([
            'equipment_category_id' => $eqCat->id,
            'slug' => 'mesin-pro-x1',
            'name' => ['id' => 'Mesin Pro X1', 'en' => 'Pro X1 Machine'],
            'description' => ['id' => 'Tekanan 19 bar.', 'en' => '19 bar pressure.'],
            'image' => 'equipment/orig.webp',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $news = NewsArticle::query()->create([
            'slug' => 'ciie-shanghai-2025',
            'title' => ['id' => 'CIIE Shanghai 2025', 'en' => 'CIIE Shanghai 2025'],
            'body' => ['id' => 'Laporan pameran CIIE.', 'en' => 'CIIE exhibition report.'],
            'image' => 'news/orig.webp',
            'published_at' => '2025-11-10',
            'is_published' => true,
        ]);

        // 1. Produk duplikat prefill + slug & gambar kosong
        $this->actingAs($this->admin)
            ->get(route('admin.products.create', ['duplicate' => $product->id]))
            ->assertOk()
            ->assertSee('Menyalin data dari:')
            ->assertSee('Supresso Aceh Gayo 200g')
            ->assertSee('https://indracostore.com/aceh-gayo')
            ->assertDontSee('supresso-aceh-gayo-200g')
            ->assertDontSee('products/orig.webp');

        // 2. Varian duplikat prefill + slug & gambar kosong
        $this->actingAs($this->admin)
            ->get(route('admin.product-variants.create', ['duplicate' => $variant->id]))
            ->assertOk()
            ->assertSee('Menyalin data dari:')
            ->assertSee('Full City Roast')
            ->assertSee('#1a6b54')
            ->assertDontSee('variants/circles/orig.webp');

        // 3. Peralatan duplikat prefill + slug & gambar kosong
        $this->actingAs($this->admin)
            ->get(route('admin.equipment-items.create', ['duplicate' => $eqItem->id]))
            ->assertOk()
            ->assertSee('Menyalin data dari:')
            ->assertSee('Mesin Pro X1')
            ->assertSee('Tekanan 19 bar.')
            ->assertDontSee('mesin-pro-x1')
            ->assertDontSee('equipment/orig.webp');

        // 4. Berita duplikat prefill + default draf (tidak tercentang) + slug & gambar kosong
        $newsRes = $this->actingAs($this->admin)
            ->get(route('admin.news.create', ['duplicate' => $news->id]));
        $newsRes->assertOk()
            ->assertSee('Menyalin data dari:')
            ->assertSee('CIIE Shanghai 2025')
            ->assertSee('Laporan pameran CIIE.')
            ->assertDontSee('ciie-shanghai-2025')
            ->assertDontSee('news/orig.webp');
        $this->assertFalse((bool) $newsRes->viewData('article')->is_published);

        // 5. ID duplikat tidak ditemukan aman membuka form tambah kosong
        $this->actingAs($this->admin)
            ->get(route('admin.products.create', ['duplicate' => 99999]))
            ->assertOk()
            ->assertDontSee('Menyalin data dari:');
    }
}
