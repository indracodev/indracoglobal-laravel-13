<?php

namespace Tests\Feature;

use App\Models\Download;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicFormsAndDownloadsTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_message_and_returns_localized_validation_messages(): void
    {
        $this->post('/en/contact', [])
            ->assertRedirect()
            ->assertSessionHasErrors([
                'name' => 'Name is required.',
                'email' => 'Email address is required.',
            ]);

        $this->post('/id/contact', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '08123456789',
            'title' => 'Kerjasama Distribusi',
            'message' => 'Mohon info katalog produk.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'budi@example.com',
            'title' => 'Kerjasama Distribusi',
            'is_read' => false,
        ]);
    }

    public function test_newsletter_subscription_deduplicates_email(): void
    {
        $this->post('/id/newsletter', ['email' => 'pelanggan@example.com'])
            ->assertRedirect()
            ->assertSessionHas('newsletter_success');

        $this->post('/en/newsletter', ['email' => 'pelanggan@example.com'])
            ->assertRedirect()
            ->assertSessionHas('newsletter_success');

        $this->assertDatabaseCount('newsletter_subscribers', 1);
        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'pelanggan@example.com',
            'locale' => 'en',
        ]);
    }

    public function test_download_endpoint_serves_active_private_pdf_and_blocks_inactive_or_traversal(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        Storage::disk('local')->put('downloads/files/company-profile.pdf', '%PDF-1.4 sample');

        $activeDownload = Download::query()->create([
            'slug' => 'company-profile',
            'title' => 'INDRACO Profile',
            'subtitle' => ['id' => 'Profil', 'en' => 'Profile'],
            'file_path' => 'downloads/files/company-profile.pdf',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $inactiveDownload = Download::query()->create([
            'slug' => 'inactive-brochure',
            'title' => 'Draft',
            'subtitle' => ['id' => 'Draft', 'en' => 'Draft'],
            'file_path' => 'downloads/files/company-profile.pdf',
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $traversalDownload = Download::query()->create([
            'slug' => 'unsafe-path',
            'title' => 'Unsafe',
            'subtitle' => ['id' => 'Unsafe', 'en' => 'Unsafe'],
            'file_path' => '../.env',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $this->get('/id/downloads/'.$activeDownload->slug.'/file')
            ->assertOk()
            ->assertDownload('indraco-profile-company-profile.pdf');

        $this->get('/id/downloads/'.$inactiveDownload->slug.'/file')->assertNotFound();
        $this->get('/id/downloads/'.$traversalDownload->slug.'/file')->assertNotFound();
    }
}
