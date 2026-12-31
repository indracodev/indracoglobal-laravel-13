<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\ContactMessage;
use App\Models\Download;
use App\Models\Grammage;
use App\Models\NewsletterSubscriber;
use App\Models\PackagingType;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\SiteLink;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\User;
use App\Support\ContactCaptcha;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class AdminCrudAndExportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->superadmin()->create();
    }

    public function test_social_link_accepts_long_urls_up_to_500_chars_and_enforces_lowercase_unique_platform(): void
    {
        $longUrl = 'https://example.com/'.str_repeat('a', 320);

        $this->actingAs($this->admin)
            ->post(route('admin.social-links.store'), [
                'platform' => 'Instagram',
                'name' => 'Instagram INDRACO',
                'url' => $longUrl,
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.social-links.index'));

        $this->assertDatabaseHas('social_links', [
            'platform' => 'instagram',
            'url' => $longUrl,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.social-links.store'), [
                'platform' => 'INSTAGRAM',
                'name' => 'Duplicate',
                'url' => 'https://instagram.com/indraco',
            ])
            ->assertSessionHasErrors('platform');

        $this->assertSame(1, SocialLink::query()->count());
    }

    public function test_admin_download_upload_stores_pdf_on_private_local_disk_and_cleans_up_on_delete(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $pdf = UploadedFile::fake()->create('katalog.pdf', 120, 'application/pdf');

        $this->actingAs($this->admin)
            ->post(route('admin.downloads.store'), [
                'title' => 'Katalog 2026',
                'slug' => 'katalog-2026',
                'subtitle_id' => 'Katalog Resmi',
                'subtitle_en' => 'Official Catalog',
                'file' => $pdf,
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.downloads.index'));

        $download = Download::query()->where('slug', 'katalog-2026')->firstOrFail();

        $this->assertNotNull($download->file_path);
        Storage::disk('local')->assertExists($download->file_path);
        Storage::disk('public')->assertMissing($download->file_path);

        $storedPath = $download->file_path;

        $this->actingAs($this->admin)
            ->delete(route('admin.downloads.destroy', $download))
            ->assertRedirect(route('admin.downloads.index'));

        Storage::disk('local')->assertMissing($storedPath);
        $this->assertDatabaseMissing('downloads', ['id' => $download->id]);
    }

    public function test_subscriber_csv_export_sanitizes_formula_injection(): void
    {
        NewsletterSubscriber::query()->create([
            'email' => '=CMD|calc@example.com',
            'locale' => 'id',
            'subscribed_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.subscribers.export'));

        $response->assertOk();

        $csv = $response->streamedContent();

        $this->assertStringContainsString('Surel,Bahasa,"Tanggal Berlangganan"', $csv);
        $this->assertStringContainsString("'=CMD|calc@example.com", $csv);
    }

    public function test_site_settings_rejects_invalid_youtube_hero_id(): void
    {
        SiteSetting::query()->create([
            'group' => 'media',
            'key' => 'youtube_hero_id',
            'value' => ['value' => '3hBq81Sz_Vk'],
            'is_translatable' => false,
            'type' => 'text',
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'settings' => [
                    'youtube_hero_id' => 'https://youtube.com/watch?v=invalid',
                ],
            ])
            ->assertSessionHasErrors('settings.youtube_hero_id');
    }

    public function test_unread_messages_counter_cache_updates_on_submit_and_read(): void
    {
        SiteData::clearCache();

        $this->assertSame(0, SiteData::unreadMessagesCount());

        $this->get('/id/contact')->assertOk();
        $captchaAnswer = (string) session(ContactCaptcha::SESSION_ANSWER_KEY);

        $this->post('/id/contact', [
            'name' => 'Sari',
            'email' => 'sari@example.com',
            'title' => 'Tanya Produk',
            'message' => 'Halo tim INDRACO.',
            'captcha_answer' => $captchaAnswer,
        ])->assertRedirect();

        $this->assertSame(1, SiteData::unreadMessagesCount());

        $message = ContactMessage::query()->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.contact-messages.show', $message))
            ->assertOk();

        $this->assertSame(0, SiteData::unreadMessagesCount());
    }

    public function test_admin_can_crud_site_links_and_updates_reflect_on_public_links_page(): void
    {
        SiteData::clearCache();

        $this->actingAs($this->admin)
            ->get(route('admin.links.index'))
            ->assertOk()
            ->assertSee('Daftar Tautan');

        $this->actingAs($this->admin)
            ->post(route('admin.links.store'), [
                'title' => 'WhatsApp Resmi',
                'url' => 'https://wa.me/6281234567890',
                'icon' => 'bi-whatsapp',
                'open_in_new_tab' => 1,
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.links.index'));

        $link = SiteLink::query()->where('title', 'WhatsApp Resmi')->firstOrFail();

        $this->get('/id/links')
            ->assertOk()
            ->assertSee('WhatsApp Resmi')
            ->assertSee(route('links.redirect', ['locale' => 'id', 'siteLink' => $link]), false)
            ->assertSee('bi-whatsapp', false);

        $this->get(route('links.redirect', ['locale' => 'id', 'siteLink' => $link]))
            ->assertRedirect('https://wa.me/6281234567890');

        $this->actingAs($this->admin)
            ->put(route('admin.links.update', $link), [
                'title' => 'WhatsApp Layanan Pelanggan',
                'url' => 'https://wa.me/6281234567890',
                'icon' => 'website',
                'custom_icon' => '',
                'open_in_new_tab' => 0,
                'sort_order' => 2,
                'is_active' => 0,
            ])
            ->assertRedirect(route('admin.links.index'));

        $this->get('/id/links')
            ->assertOk()
            ->assertDontSee('WhatsApp Layanan Pelanggan');

        $this->actingAs($this->admin)
            ->post(route('admin.links.store'), [
                'title' => 'Ikon Tidak Valid',
                'url' => 'https://example.com',
                'custom_icon' => '<script>alert(1)</script>',
            ])
            ->assertSessionHasErrors('resolved_icon');

        $this->actingAs($this->admin)
            ->delete(route('admin.links.destroy', $link))
            ->assertRedirect(route('admin.links.index'));

        $this->assertDatabaseMissing('site_links', ['id' => $link->id]);
    }

    public function test_brand_validation_rejects_second_supresso_layout_brand(): void
    {
        Brand::query()->create([
            'slug' => 'supresso',
            'name' => 'Supresso',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.brands.store'), [
                'name' => 'Supresso Duplikat',
                'slug' => 'supresso-duplikat',
                'layout_type' => Brand::LAYOUT_SUPRESSO,
                'is_active' => 1,
            ])
            ->assertSessionHasErrors('layout_type');
    }

    public function test_media_uploader_commit_keeps_previous_file_and_cleans_up_new_upload_on_failure(): void
    {
        Storage::fake('public');

        $previousPath = UploadedFile::fake()->image('old.png')->store('banners', 'public');
        $replacement = UploadedFile::fake()->image('new.png');
        $capturedNewPath = null;

        try {
            MediaUploader::commit([
                'image' => [
                    'file' => $replacement,
                    'directory' => 'banners',
                    'previous' => $previousPath,
                ],
            ], static function (array $paths) use (&$capturedNewPath): void {
                $capturedNewPath = $paths['image'];

                throw new RuntimeException('Simulated DB failure');
            });

            $this->fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException $e) {
            $this->assertSame('Simulated DB failure', $e->getMessage());
        }

        Storage::disk('public')->assertExists($previousPath);
        $this->assertNotNull($capturedNewPath);
        Storage::disk('public')->assertMissing($capturedNewPath);
    }

    public function test_admin_can_manage_page_sections_with_rich_text_and_images(): void
    {
        Storage::fake('public');
        SiteData::clearCache();

        $businessesPage = Page::query()->create([
            'slug' => 'businesses',
            'title' => ['id' => 'Bisnis Kami', 'en' => 'Our Businesses'],
            'is_active' => true,
        ]);

        $otherPage = Page::query()->create([
            'slug' => 'about',
            'title' => ['id' => 'Tentang Kami', 'en' => 'About Us'],
            'is_active' => true,
        ]);

        $imageLight = UploadedFile::fake()->image('export-light.png');

        $this->actingAs($this->admin)
            ->post(route('admin.pages.sections.store', $businessesPage), [
                'section_key' => 'export',
                'label' => 'Ekspor Produk F&B',
                'title_id' => '<span class="fw-thin">Ekspor</span><br><strong>Global</strong><script>alert(1)</script>',
                'title_en' => '<span class="fw-thin">Global</span><br><strong>Export</strong>',
                'subtitle_id' => 'Layanan ekspor terbaik.',
                'body_id' => '<ul><li>Formulasi Kustom</li><li>Logistik Global</li></ul>',
                'image_light' => $imageLight,
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.pages.edit', $businessesPage));

        $section = PageSection::query()
            ->where('page_id', $businessesPage->id)
            ->where('section_key', 'export')
            ->firstOrFail();

        $this->assertSame('<span class="fw-thin">Ekspor</span><br><strong>Global</strong>', $section->rawTranslation('title', 'id'));
        $this->assertNotNull($section->image_light);
        Storage::disk('public')->assertExists($section->image_light);

        // Scoped route binding rejects accessing section through a different page
        $this->actingAs($this->admin)
            ->get(route('admin.pages.sections.edit', [$otherPage, $section]))
            ->assertNotFound();

        // Public page reflects sanitized rich title and list body
        $this->get('/id/businesses')
            ->assertOk()
            ->assertSee('<span class="fw-thin">Ekspor</span><br><strong>Global</strong>', false)
            ->assertSee('<li>Formulasi Kustom</li>', false)
            ->assertDontSee('<script>alert(1)</script>', false);

        // Fixed section cannot be deleted (protected against breaking public layout)
        $storedPath = $section->image_light;
        $this->actingAs($this->admin)
            ->delete(route('admin.pages.sections.destroy', [$businessesPage, $section]))
            ->assertRedirect(route('admin.pages.edit', $businessesPage))
            ->assertSessionHas('error');

        Storage::disk('public')->assertExists($storedPath);
        $this->assertDatabaseHas('page_sections', ['id' => $section->id]);

        // Dynamic prefix section (e.g. about/value_*) can be created and deleted with image cleanup
        $dynamicImg = UploadedFile::fake()->image('value-test.png', 120, 80);
        $this->actingAs($this->admin)
            ->post(route('admin.pages.sections.store', $otherPage), [
                'section_key' => 'value_excellence',
                'label' => 'Keunggulan',
                'title_id' => 'Keunggulan',
                'body_id' => '<p>Menjaga standar tertinggi.</p>',
                'image_light' => $dynamicImg,
                'sort_order' => 20,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.pages.edit', $otherPage));

        $dynamicSection = PageSection::query()
            ->where('page_id', $otherPage->id)
            ->where('section_key', 'value_excellence')
            ->firstOrFail();
        $dynamicStoredPath = $dynamicSection->image_light;
        Storage::disk('public')->assertExists($dynamicStoredPath);

        $this->actingAs($this->admin)
            ->delete(route('admin.pages.sections.destroy', [$otherPage, $dynamicSection]))
            ->assertRedirect(route('admin.pages.edit', $otherPage))
            ->assertSessionHas('success');

        Storage::disk('public')->assertMissing($dynamicStoredPath);
        $this->assertDatabaseMissing('page_sections', ['id' => $dynamicSection->id]);
    }

    public function test_admin_can_crud_product_types_and_create_auto_composed_product_sku(): void
    {
        $category = ProductCategory::query()->create([
            'slug' => 'kopi',
            'name' => ['id' => 'Kopi', 'en' => 'Coffee'],
            'display_group' => ProductCategory::GROUP_COFFEE,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.product-types.store'), [
                'product_category_id' => $category->id,
                'name_id' => 'Kapsul Kopi',
                'name_en' => 'Coffee Capsules',
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.product-types.index'));

        $type = ProductType::query()->where('slug', 'kapsul-kopi')->firstOrFail();

        $brand = Brand::query()->create([
            'product_category_id' => $category->id,
            'slug' => 'supresso',
            'name' => 'Supresso',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $variant = ProductVariant::query()->create([
            'brand_id' => $brand->id,
            'slug' => 'aceh-gayo',
            'name' => ['id' => 'Aceh Gayo', 'en' => 'Aceh Gayo'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $packaging = PackagingType::query()->create([
            'slug' => 'box',
            'name' => ['id' => 'Box', 'en' => 'Box'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $grammage = Grammage::query()->create([
            'slug' => '10-capsules',
            'label' => '10 capsules',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.products.store'), [
                'brand_id' => $brand->id,
                'product_variant_id' => $variant->id,
                'product_type_id' => $type->id,
                'packaging_type_id' => $packaging->id,
                'grammage_id' => $grammage->id,
                'name_id' => '',
                'name_en' => '',
                'pack_label_id' => '',
                'pack_label_en' => '',
                'sort_order' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.products.index', ['brand_id' => $brand->id]));

        $sku = Product::query()->with(['brand', 'variant', 'productType', 'packagingType', 'grammage'])->firstOrFail();

        $this->assertNull($sku->name);
        $this->assertSame('Supresso Aceh Gayo Kapsul Kopi', $sku->displayName('id'));
        $this->assertSame('Supresso Aceh Gayo Coffee Capsules', $sku->displayName('en'));
        $this->assertSame('Box 10 capsules', $sku->displayPackLabel('en'));
    }

    public function test_admin_header_renders_clickable_breadcrumb_trail_across_nested_pages(): void
    {
        $page = Page::query()->create([
            'slug' => 'about',
            'title' => ['id' => 'Tentang Kami', 'en' => 'About Us'],
            'is_active' => true,
        ]);

        $section = PageSection::query()->create([
            'page_id' => $page->id,
            'section_key' => 'intro',
            'title' => ['id' => 'Tentang Kami', 'en' => 'About Us'],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('class="admin-breadcrumb-bar', false);

        $this->actingAs($this->admin)
            ->get(route('admin.pages.sections.edit', [$page, $section]))
            ->assertOk()
            ->assertSee('aria-label="Jejak halaman"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee(route('admin.dashboard'), false)
            ->assertSee(route('admin.pages.index'), false)
            ->assertSee(route('admin.pages.edit', $page), false)
            ->assertSee('Ubah Bagian (intro)');
    }

    public function test_admin_can_configure_default_theme_and_theme_control_style_globally(): void
    {
        SiteSetting::query()->create([
            'group' => 'structural',
            'key' => 'default_theme',
            'value' => ['value' => 'light'],
            'is_translatable' => false,
            'type' => 'select',
            'sort_order' => 22,
        ]);

        SiteSetting::query()->create([
            'group' => 'structural',
            'key' => 'theme_control_style',
            'value' => ['value' => 'toggle'],
            'is_translatable' => false,
            'type' => 'select',
            'sort_order' => 23,
        ]);

        SiteData::clearCache();

        // Default: light + toggle di publik & admin
        $this->get('/id')
            ->assertOk()
            ->assertSee('const defaultTheme = "light";', false)
            ->assertSee('data-theme-toggle', false)
            ->assertDontSee('data-theme-switcher', false);

        $this->actingAs($this->admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('Tema Awal Situs (Kunjungan Pertama)')
            ->assertSee('Gaya Tombol Pengalih Tema')
            ->assertSee('data-theme-toggle', false);

        // Nilai tidak valid ditolak
        $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'settings' => [
                    'default_theme' => 'invalid',
                    'theme_control_style' => 'slider',
                ],
            ])
            ->assertSessionHasErrors(['settings.default_theme', 'settings.theme_control_style']);

        // Ubah ke dark + dropdown
        $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'settings' => [
                    'default_theme' => 'dark',
                    'theme_control_style' => 'dropdown',
                ],
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->get('/id')
            ->assertOk()
            ->assertSee('const defaultTheme = "dark";', false)
            ->assertSee('data-theme-switcher', false)
            ->assertDontSee('data-theme-toggle', false);

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('const defaultTheme = "dark";', false)
            ->assertSee('data-theme-switcher', false)
            ->assertDontSee('data-theme-toggle', false);
    }

    public function test_admin_can_configure_default_locale_and_idle_auto_logout(): void
    {
        SiteSetting::query()->create([
            'group' => 'structural',
            'key' => 'default_locale',
            'value' => ['value' => 'auto'],
            'is_translatable' => false,
            'type' => 'select',
            'sort_order' => 24,
        ]);

        SiteSetting::query()->create([
            'group' => 'structural',
            'key' => 'admin_idle_timeout_minutes',
            'value' => ['value' => '15'],
            'is_translatable' => false,
            'type' => 'select',
            'sort_order' => 25,
        ]);

        SiteData::clearCache();

        // Mode otomatis (auto) mengikuti GeoIP negara pengunjung
        $this->withHeaders(['CF-IPCountry' => 'US'])
            ->get('/')
            ->assertRedirect(route('home', ['locale' => 'en']));

        $this->flushHeaders();

        // Ubah default_locale ke id -> meskipun GeoIP US, kunjungan pertama diarahkan ke /id
        $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'settings' => [
                    'default_locale' => 'id',
                    'admin_idle_timeout_minutes' => '15',
                ],
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->withHeaders(['CF-IPCountry' => 'US'])
            ->get('/')
            ->assertRedirect(route('home', ['locale' => 'id']));

        $this->flushHeaders();

        // Validasi menolak nilai tidak dikenal
        $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'settings' => [
                    'default_locale' => 'fr',
                    'admin_idle_timeout_minutes' => '999',
                ],
            ])
            ->assertSessionHasErrors(['settings.default_locale', 'settings.admin_idle_timeout_minutes']);

        // Saat aktif, dasbor menampilkan atribut idle timeout dan keepalive ping mengembalikan 204
        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-idle-timeout-minutes="15"', false)
            ->assertSee('adminIdleWarningModal', false);

        $this->actingAs($this->admin)
            ->postJson(route('admin.session.ping'))
            ->assertNoContent();

        // Setelah melewati 15 menit tidak aktif, middleware server otomatis logout & arahkan ke login
        $this->travel(16)->minutes();

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertGuest();

        // Jika timeout dinonaktifkan (0), modal & atribut idle tidak dirender
        SiteSetting::query()->where('key', 'admin_idle_timeout_minutes')->update(['value' => ['value' => '0']]);
        SiteData::clearCache();

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('data-idle-timeout-minutes=', false)
            ->assertDontSee('adminIdleWarningModal', false);

        // Logout idle berbasis JSON mempertahankan pesan flash untuk ditampilkan pada GET /login berikutnya
        $this->actingAs($this->admin)
            ->postJson(route('logout'), ['reason' => 'idle'])
            ->assertOk()
            ->assertJson(['redirect' => route('login')]);

        $this->assertGuest();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sesi admin Anda ditutup otomatis karena tidak ada aktivitas.');
    }
}
