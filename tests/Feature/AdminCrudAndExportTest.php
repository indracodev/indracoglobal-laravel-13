<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\ContactMessage;
use App\Models\Download;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SiteLink;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\User;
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

        $this->admin = User::factory()->admin()->create();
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

        $this->post('/id/contact', [
            'name' => 'Sari',
            'email' => 'sari@example.com',
            'title' => 'Tanya Produk',
            'message' => 'Halo tim INDRACO.',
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
            ->assertSee('https://wa.me/6281234567890', false)
            ->assertSee('bi-whatsapp', false);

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

        // Deleting section removes managed uploaded image
        $storedPath = $section->image_light;
        $this->actingAs($this->admin)
            ->delete(route('admin.pages.sections.destroy', [$businessesPage, $section]))
            ->assertRedirect(route('admin.pages.edit', $businessesPage));

        Storage::disk('public')->assertMissing($storedPath);
        $this->assertDatabaseMissing('page_sections', ['id' => $section->id]);
    }
}
