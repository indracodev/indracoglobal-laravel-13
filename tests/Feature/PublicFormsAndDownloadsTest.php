<?php

namespace Tests\Feature;

use App\Models\Download;
use App\Support\ContactCaptcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicFormsAndDownloadsTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_message_and_returns_localized_validation_messages(): void
    {
        $this->get('/id/contact')
            ->assertOk()
            ->assertSee('id="contactSubmitBtn"', false)
            ->assertSee('data-initially-verified="false"', false)
            ->assertSee('role="img" aria-label="Soal verifikasi keamanan:', false)
            ->assertSee('contact-sales-item', false);

        $this->post('/en/contact', [])
            ->assertRedirect()
            ->assertSessionHasErrors([
                'name' => 'Name is required.',
                'email' => 'Email address is required.',
                'captcha_answer' => 'Security verification is invalid or expired. Please try again.',
            ]);

        // Jawaban salah harus mengembalikan 422 + SVG soal baru (rotasi anti brute-force)
        $this->get('/id/contact')->assertOk();
        $firstQuestion = (string) session(ContactCaptcha::SESSION_QUESTION_KEY);
        $this->assertNotSame('', $firstQuestion);

        $this->postJson('/id/contact/captcha/verify', ['answer' => '999'])
            ->assertUnprocessable()
            ->assertJson(['verified' => false])
            ->assertJsonStructure(['verified', 'message', 'svg']);

        // Ambil jawaban soal terbaru pasca rotasi dan uji verifikasi benar -> 200 verified = true
        $rotatedAnswer = (string) session(ContactCaptcha::SESSION_ANSWER_KEY);
        $this->assertNotSame('', $rotatedAnswer);

        $this->postJson('/id/contact/captcha/verify', ['answer' => $rotatedAnswer])
            ->assertOk()
            ->assertJson(['verified' => true]);

        // Honeypot terisi -> ditolak dengan pesan error terlihat di captcha_answer
        $this->post('/id/contact', [
            'name' => 'Bot Spam',
            'email' => 'bot@example.com',
            'title' => 'Spam',
            'message' => 'Spam body',
            'company_fax_hp' => '1234',
        ])->assertSessionHasErrors(['company_fax_hp', 'captcha_answer']);

        // Kirim pesan valid setelah terverifikasi -> tersimpan & captcha dikonsumsi
        $this->post('/id/contact', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '08123456789',
            'title' => 'Kerjasama Distribusi',
            'message' => 'Mohon info katalog produk.',
        ])->assertRedirect()->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'budi@example.com',
            'title' => 'Kerjasama Distribusi',
            'is_read' => false,
        ]);

        // Pengiriman ulang tanpa verifikasi baru harus ditolak (anti-replay)
        $this->post('/id/contact', [
            'name' => 'Budi Santoso',
            'email' => 'budi2@example.com',
            'title' => 'Ulang',
            'message' => 'Coba kirim ulang.',
        ])->assertSessionHasErrors(['captcha_answer']);

        // Endpoint refresh menghasilkan SVG baru & mereset status verifikasi
        $this->getJson('/id/contact/captcha')
            ->assertOk()
            ->assertJson(['verified' => false])
            ->assertJsonStructure(['svg', 'verified']);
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
