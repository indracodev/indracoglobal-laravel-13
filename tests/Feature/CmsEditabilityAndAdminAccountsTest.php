<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\OnlineStore;
use App\Models\SalesContact;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\ContactCaptcha;
use App\Support\SiteData;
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
}
