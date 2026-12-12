<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Download;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\User;
use App\Support\SiteData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
}
