<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vcard;
use App\Support\MediaLibrary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VcardModuleTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $role, string $email): User
    {
        $user = User::factory()->create([
            'email' => $email,
            'password' => 'SecretPass123!',
        ]);
        $user->assignRole($role);
        $user->save();

        return $user;
    }

    public function test_vcard_admin_logs_in_to_vcards_and_is_blocked_from_full_admin_routes(): void
    {
        $vcardAdmin = $this->createUserWithRole(User::ROLE_VCARD_ADMIN, 'vcard@indracoglobal.com');

        $loginResponse = $this->post('/login', [
            'email' => 'vcard@indracoglobal.com',
            'password' => 'SecretPass123!',
        ]);

        $loginResponse->assertRedirect(route('admin.vcards.index'));
        $this->assertAuthenticatedAs($vcardAdmin);

        // Allowed routes for Admin vCard
        $this->actingAs($vcardAdmin)->get('/admin')->assertRedirect(route('admin.vcards.index'));
        $this->actingAs($vcardAdmin)->get('/admin/vcards')->assertOk()->assertDontSee('data-sidebar-search', false);
        $this->actingAs($vcardAdmin)->get('/admin/vcards/create')->assertOk();
        $this->actingAs($vcardAdmin)->get('/admin/profile')->assertOk();
        $this->actingAs($vcardAdmin)->post('/admin/session/ping')->assertNoContent();

        // Strictly forbidden full-admin routes (403)
        foreach (['/admin/dashboard', '/admin/products', '/admin/settings', '/admin/users', '/admin/media', '/admin/contact-messages'] as $forbiddenUri) {
            $this->actingAs($vcardAdmin)->get($forbiddenUri)->assertForbidden();
        }
    }

    public function test_inactive_role_cannot_login_or_access_vcards(): void
    {
        $inactive = $this->createUserWithRole(User::ROLE_NONE, 'disabled@indracoglobal.com');

        $this->post('/login', [
            'email' => 'disabled@indracoglobal.com',
            'password' => 'SecretPass123!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->actingAs($inactive)->get('/admin/vcards')->assertForbidden();
    }

    public function test_full_admin_can_assign_vcard_admin_role_via_users_module(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_SUPERADMIN, 'boss@indracoglobal.com');

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'PIC HR vCard',
                'email' => 'hr-vcard@indracoglobal.com',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
                'role' => User::ROLE_VCARD_ADMIN,
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'hr-vcard@indracoglobal.com')->firstOrFail();
        $this->assertSame(User::ROLE_VCARD_ADMIN, $created->resolvedRole());
        $this->assertFalse($created->is_admin);
        $this->assertTrue($created->isVcardAdmin());
        $this->assertTrue($created->canAccessAdminPanel());
    }

    public function test_admin_vcard_crud_isolated_photo_storage_live_filter_and_status_toggle(): void
    {
        Storage::fake('public');

        $vcardAdmin = $this->createUserWithRole(User::ROLE_VCARD_ADMIN, 'pic@indracoglobal.com');
        $photo = UploadedFile::fake()->image('anggit.png', 400, 400);

        $this->actingAs($vcardAdmin)
            ->post(route('admin.vcards.store'), [
                'short_name' => 'Anggit',
                'full_name' => 'Anggit Pribadi',
                'job_title' => 'National Sales Manager East',
                'email' => 'anggit@indracoglobal.com',
                'phone' => '08121745718',
                'slug' => 'anggit',
                'is_active' => '1',
                'photo' => $photo,
            ])
            ->assertRedirect(route('admin.vcards.index'));

        $vcard = Vcard::query()->where('slug', 'anggit')->firstOrFail();
        $this->assertNotNull($vcard->photo);
        $this->assertStringStartsWith('vcards/', (string) $vcard->photo);
        Storage::disk('public')->assertExists((string) $vcard->photo);

        // Employee photo must stay isolated from product Media Library
        $mediaPaths = array_column(MediaLibrary::listItems('uploaded', null, 'newest', true, 'public')['items'], 'path');
        $this->assertNotContains($vcard->photo, $mediaPaths);

        // Search, status filter, and per_page
        $this->actingAs($vcardAdmin)
            ->get(route('admin.vcards.index', ['q' => 'Anggit', 'status' => 'active', 'per_page' => 24]))
            ->assertOk()
            ->assertSee('Anggit Pribadi')
            ->assertSee('/vcard/anggit');

        // 1-click status toggle
        $this->actingAs($vcardAdmin)
            ->patchJson(route('admin.vcards.status', $vcard), ['is_active' => false])
            ->assertOk()
            ->assertJson(['ok' => true, 'is_active' => false]);

        $this->assertFalse($vcard->fresh()->is_active);

        // Update with remove_photo deletes old file
        $storedPhoto = (string) $vcard->photo;
        $this->actingAs($vcardAdmin)
            ->put(route('admin.vcards.update', $vcard), [
                'short_name' => 'Anggit',
                'full_name' => 'Anggit Pribadi',
                'job_title' => 'Senior Sales Manager',
                'email' => 'anggit@indracoglobal.com',
                'phone' => '08121745718',
                'slug' => 'anggit',
                'is_active' => '1',
                'remove_photo' => '1',
            ])
            ->assertRedirect(route('admin.vcards.index'));

        $this->assertNull($vcard->fresh()->photo);
        Storage::disk('public')->assertMissing($storedPhoto);

        // Fallback no-image renders when photo is null
        $this->actingAs($vcardAdmin)
            ->get(route('admin.vcards.index'))
            ->assertOk()
            ->assertSee('no-image.png');

        // Delete vCard
        $this->actingAs($vcardAdmin)
            ->delete(route('admin.vcards.destroy', $vcard))
            ->assertRedirect(route('admin.vcards.index'));

        $this->assertDatabaseMissing('vcards', ['id' => $vcard->id]);
    }

    public function test_public_vcard_page_view_counter_vcf_download_and_privacy(): void
    {
        $vcard = Vcard::query()->create([
            'short_name' => 'Rio',
            'full_name' => 'Rio Chandra Sejahtera',
            'job_title' => 'National Sales Manager',
            'email' => 'rio@indracoglobal.com',
            'phone' => '082233388867',
            'slug' => 'rio',
            'is_active' => true,
        ]);

        // First visit increments views_count to 1 and sets noindex
        $this->get('/vcard/rio')
            ->assertOk()
            ->assertSee('Rio Chandra Sejahtera')
            ->assertSee('National Sales Manager')
            ->assertSee('082233388867')
            ->assertSee('rio@indracoglobal.com')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('no-image.png');

        $this->assertSame(1, $vcard->fresh()->views_count);

        // Second visit within same session does not double-count
        $this->get('/vcard/rio')->assertOk();
        $this->assertSame(1, $vcard->fresh()->views_count);

        // VCF contact download
        $vcfResponse = $this->get('/vcard/rio/contact.vcf');
        $vcfResponse->assertOk();
        $this->assertStringContainsString('text/vcard', (string) $vcfResponse->headers->get('Content-Type'));
        $vcfResponse->assertSee('BEGIN:VCARD', false)
            ->assertSee('FN:Rio Chandra Sejahtera', false)
            ->assertSee('TEL;TYPE=CELL,VOICE:082233388867', false)
            ->assertSee('EMAIL;TYPE=WORK,INTERNET:rio@indracoglobal.com', false)
            ->assertSee('END:VCARD', false);

        // Sitemap must NOT index employee vCards
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertDontSee('/vcard/rio');

        // Deactivated vCard returns 404 on both page and VCF download
        $vcard->update(['is_active' => false]);
        $this->get('/vcard/rio')->assertNotFound();
        $this->get('/vcard/rio/contact.vcf')->assertNotFound();
    }

    public function test_audit_hardening_demoted_login_bot_filter_vcf_headers_and_media_isolation(): void
    {
        Storage::fake('public');

        // 1. Demoted authenticated user visiting /login is cleanly logged out (no 403 loop)
        $demoted = $this->createUserWithRole(User::ROLE_NONE, 'demoted@indracoglobal.com');
        $this->actingAs($demoted)
            ->get('/login')
            ->assertRedirect(route('login'));
        $this->assertGuest();

        // 2. Punctuation-only phone is rejected
        $vcardAdmin = $this->createUserWithRole(User::ROLE_VCARD_ADMIN, 'vcard2@indracoglobal.com');
        $this->actingAs($vcardAdmin)
            ->post(route('admin.vcards.store'), [
                'short_name' => 'Test',
                'full_name' => 'Test User',
                'job_title' => 'Staff',
                'email' => 'test@indracoglobal.com',
                'phone' => '---',
                'slug' => 'test-user',
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('phone');

        // 3. vCard photos are protected from MediaLibrary selection and consolidation
        Storage::disk('public')->put('vcards/emp.webp', 'fake-image-bytes');
        $this->assertNull(MediaLibrary::resolveSelectablePath('vcards/emp.webp'));
        MediaLibrary::consolidatePublicMediaToSingleFolder('public');
        Storage::disk('public')->assertExists('vcards/emp.webp');

        // 4. Bot User-Agent does not inflate views_count, and VCF sends X-Robots-Tag + RFC line folding
        $vcard = Vcard::query()->create([
            'short_name' => 'BotCheck',
            'full_name' => 'Karyawan Dengan Nama Sangat Panjang Sekali Untuk Pengujian Line Folding RFC 2426',
            'job_title' => 'Manager',
            'email' => 'botcheck@indracoglobal.com',
            'phone' => '+62 812-3456-7890',
            'slug' => 'bot-check',
            'is_active' => true,
        ]);

        $this->withHeader('User-Agent', 'WhatsApp/2.23.20.0 A')
            ->get('/vcard/bot-check')
            ->assertOk();
        $this->assertSame(0, $vcard->fresh()->views_count);

        $vcf = $this->get('/vcard/bot-check/contact.vcf');
        $vcf->assertOk();
        $vcf->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        foreach (explode("\r\n", trim((string) $vcf->getContent())) as $line) {
            $this->assertLessThanOrEqual(75, strlen($line), "VCF line exceeds 75 octets: {$line}");
        }
    }

    public function test_vcard_create_duplicate_prefills_form_without_slug_or_photo(): void
    {
        $vcardAdmin = $this->createUserWithRole(User::ROLE_VCARD_ADMIN, 'dup-pic@indracoglobal.com');
        $source = Vcard::query()->create([
            'short_name' => 'Anggit',
            'full_name' => 'Anggit Pribadi',
            'job_title' => 'National Sales Manager',
            'email' => 'anggit@indracoglobal.com',
            'phone' => '+62 812 1745 718',
            'slug' => 'anggit-unik',
            'photo' => 'vcards/anggit.webp',
            'views_count' => 42,
            'is_active' => true,
        ]);

        $response = $this->actingAs($vcardAdmin)
            ->get(route('admin.vcards.create', ['duplicate' => $source->id]));

        $response->assertOk()
            ->assertSee('Menyalin data dari:')
            ->assertSee('Anggit Pribadi')
            ->assertSee('National Sales Manager')
            ->assertDontSee('value="anggit-unik"', false)
            ->assertDontSee('vcards/anggit.webp');
    }

    public function test_admin_pagination_includes_first_last_controls_and_per_page_allowlist(): void
    {
        $admin = $this->createUserWithRole(User::ROLE_ADMIN, 'pag-admin@indracoglobal.com');

        for ($i = 1; $i <= 16; $i++) {
            Vcard::query()->create([
                'short_name' => 'Emp'.$i,
                'full_name' => 'Karyawan Uji '.$i,
                'job_title' => 'Staff',
                'email' => "emp{$i}@indracoglobal.com",
                'phone' => '+628120000'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'slug' => 'emp-'.$i,
                'is_active' => true,
            ]);
        }

        // Default 12 per page => 2 pages with First / Prev / Next / Last Indonesian controls + sidebar nav search
        $this->actingAs($admin)
            ->get(route('admin.vcards.index'))
            ->assertOk()
            ->assertSee('data-sidebar-search', false)
            ->assertSee('Halaman pertama')
            ->assertSee('Halaman sebelumnya')
            ->assertSee('Halaman selanjutnya')
            ->assertSee('Halaman terakhir')
            ->assertSee('Navigasi halaman');

        // Choosing 24 per page fits all 16 items on one page
        $this->actingAs($admin)
            ->get(route('admin.vcards.index', ['per_page' => 24]))
            ->assertOk()
            ->assertDontSee('Navigasi halaman');

        // Out-of-allowlist per_page safely falls back to default (12 => 2 pages)
        $this->actingAs($admin)
            ->get(route('admin.vcards.index', ['per_page' => 999999]))
            ->assertOk()
            ->assertSee('Navigasi halaman');

        // All other paginated admin index views render cleanly with per_page selector
        foreach ([
            route('admin.products.index', ['per_page' => 15]),
            route('admin.product-variants.index', ['per_page' => 15]),
            route('admin.news.index', ['per_page' => 25]),
            route('admin.contact-messages.index', ['per_page' => 50]),
            route('admin.subscribers.index', ['per_page' => 50]),
            route('admin.media.index', ['per_page' => 12]),
        ] as $url) {
            $this->actingAs($admin)
                ->get($url)
                ->assertOk()
                ->assertSee('name="per_page"', false);
        }
    }
}
