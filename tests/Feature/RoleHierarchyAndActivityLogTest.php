<?php

namespace Tests\Feature;

use App\Models\AdminActivityLog;
use App\Models\ProductBanner;
use App\Models\User;
use App\Models\Vcard;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleHierarchyAndActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_three_distinct_admin_roles_idempotently(): void
    {
        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $superadmin = User::query()->where('email', 'superadmin@indracoglobal.com')->firstOrFail();
        $adminPic = User::query()->where('email', 'admin@indracoglobal.com')->firstOrFail();
        $vcardAdmin = User::query()->where('email', 'admin.vcard@indracoglobal.com')->firstOrFail();

        $this->assertTrue($superadmin->isSuperAdmin());
        $this->assertTrue($superadmin->isFullAdmin());
        $this->assertSame('Superadmin', $superadmin->roleLabel());

        $this->assertFalse($adminPic->isSuperAdmin());
        $this->assertTrue($adminPic->isAdminPic());
        $this->assertTrue($adminPic->isFullAdmin());
        $this->assertSame('Admin PIC', $adminPic->roleLabel());

        $this->assertFalse($vcardAdmin->isSuperAdmin());
        $this->assertFalse($vcardAdmin->isFullAdmin());
        $this->assertTrue($vcardAdmin->isVcardAdmin());
        $this->assertSame('Admin vCard', $vcardAdmin->roleLabel());
    }

    public function test_admin_pic_can_manage_cms_and_vcards_but_is_blocked_from_superadmin_modules(): void
    {
        $adminPic = User::factory()->admin()->create([
            'email' => 'pic@indracoglobal.com',
            'password' => 'SecretPass123!',
        ]);

        // Allowed CMS, Media, and vCard routes
        $this->actingAs($adminPic)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.users.index'), false)
            ->assertDontSee(route('admin.settings.index'), false)
            ->assertDontSee(route('admin.activity-logs.index'), false);

        $this->actingAs($adminPic)
            ->get(route('admin.media.index'))
            ->assertOk()
            ->assertDontSee('Pengaturan Kompresi');

        $this->actingAs($adminPic)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($adminPic)->get(route('admin.news.index'))->assertOk();
        $this->actingAs($adminPic)->get(route('admin.vcards.index'))->assertOk();
        $this->actingAs($adminPic)->get(route('admin.profile.edit'))->assertOk();

        // Strictly forbidden Superadmin-only routes (403)
        $this->actingAs($adminPic)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($adminPic)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($adminPic)->get(route('admin.settings.index'))->assertForbidden();
        $this->actingAs($adminPic)->put(route('admin.settings.update'), [])->assertForbidden();
        $this->actingAs($adminPic)->put(route('admin.media.settings.update'), [])->assertForbidden();
        $this->actingAs($adminPic)->get(route('admin.activity-logs.index'))->assertForbidden();
        $this->actingAs($adminPic)->get(route('admin.activity-logs.export'))->assertForbidden();
        $this->actingAs($adminPic)->delete(route('admin.activity-logs.prune'))->assertForbidden();
    }

    public function test_last_superadmin_cannot_be_deleted_or_demoted_even_when_admin_pics_exist(): void
    {
        $superadmin = User::factory()->superadmin()->create(['email' => 'only-super@indracoglobal.com']);
        $adminPic = User::factory()->admin()->create(['email' => 'pic-helper@indracoglobal.com']);

        // Cannot demote self from Superadmin to Admin PIC
        $this->actingAs($superadmin)
            ->put(route('admin.users.update', $superadmin), [
                'name' => $superadmin->name,
                'email' => $superadmin->email,
                'role' => User::ROLE_ADMIN,
            ])
            ->assertSessionHas('error');

        $this->assertTrue($superadmin->fresh()->isSuperAdmin());

        // Can create a second Superadmin, then demote the second one to Admin PIC safely
        $this->actingAs($superadmin)
            ->post(route('admin.users.store'), [
                'name' => 'Superadmin Dua',
                'email' => 'super2@indracoglobal.com',
                'password' => 'StrongPass123!',
                'password_confirmation' => 'StrongPass123!',
                'role' => User::ROLE_SUPERADMIN,
            ])
            ->assertRedirect(route('admin.users.index'));

        $secondSuper = User::query()->where('email', 'super2@indracoglobal.com')->firstOrFail();
        $this->assertTrue($secondSuper->isSuperAdmin());

        $this->actingAs($superadmin)
            ->put(route('admin.users.update', $secondSuper), [
                'name' => 'Superadmin Dua',
                'email' => 'super2@indracoglobal.com',
                'role' => User::ROLE_ADMIN,
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertTrue($secondSuper->fresh()->isAdminPic());
        $this->assertTrue($adminPic->fresh()->isAdminPic());
    }

    public function test_activity_log_records_auth_and_mutations_without_leaking_secrets_or_ping_noise(): void
    {
        $superadmin = User::factory()->superadmin()->create([
            'name' => 'Dev Superadmin',
            'email' => 'dev-super@indracoglobal.com',
            'password' => 'SuperSecret99!',
        ]);
        $adminPic = User::factory()->admin()->create([
            'name' => 'Markom PIC',
            'email' => 'markom@indracoglobal.com',
            'password' => 'MarkomPass99!',
        ]);
        $vcardAdmin = User::factory()->vcardAdmin()->create([
            'name' => 'HCS vCard',
            'email' => 'hcs@indracoglobal.com',
            'password' => 'HcsPass99!',
        ]);

        // 1. Failed login is logged with email, NEVER password
        $this->post('/login', [
            'email' => 'markom@indracoglobal.com',
            'password' => 'WrongPasswordPlaintext!',
        ])->assertSessionHasErrors('email');

        $failedLog = AdminActivityLog::query()->where('action', 'login_failed')->firstOrFail();
        $this->assertSame('markom@indracoglobal.com', $failedLog->user_email);
        $this->assertStringNotContainsString('WrongPasswordPlaintext!', $failedLog->description);

        // 2. Successful login + session ping (ping must NOT be logged) + logout
        $this->post('/login', [
            'email' => 'markom@indracoglobal.com',
            'password' => 'MarkomPass99!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->actingAs($adminPic)->post(route('admin.session.ping'))->assertNoContent();
        $this->assertSame(0, AdminActivityLog::query()->where('path', 'like', '%session/ping%')->count());

        // 3. Admin PIC mutates banner status -> logged automatically
        $banner = ProductBanner::query()->create([
            'title' => ['id' => 'Spanduk Promo', 'en' => 'Promo Banner'],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($adminPic)
            ->patchJson(route('admin.catalog-status.update', ['resource' => 'product-banners', 'id' => $banner->id]), [
                'is_active' => false,
            ])
            ->assertOk();

        $statusLog = AdminActivityLog::query()->where('action', 'status')->firstOrFail();
        $this->assertSame($adminPic->id, $statusLog->user_id);
        $this->assertSame(User::ROLE_ADMIN, $statusLog->user_role);
        $this->assertSame('Spanduk Produk', $statusLog->module);

        // 4. Admin vCard creates vCard -> logged automatically with vcard_admin role
        $this->actingAs($vcardAdmin)
            ->post(route('admin.vcards.store'), [
                'short_name' => 'Budi',
                'full_name' => 'Budi Santoso',
                'job_title' => 'Sales Executive',
                'email' => 'budi@indracoglobal.com',
                'phone' => '+62 812 1111 2222',
                'slug' => 'budi-santoso',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.vcards.index'));

        $vcardLog = AdminActivityLog::query()
            ->where('user_id', $vcardAdmin->id)
            ->where('action', 'create')
            ->firstOrFail();
        $this->assertSame(User::ROLE_VCARD_ADMIN, $vcardLog->user_role);
        $this->assertSame('vCard Karyawan', $vcardLog->module);

        // 5. Logout is recorded
        $this->actingAs($adminPic)->post(route('logout'))->assertRedirect(route('login'));
        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $adminPic->id,
            'action' => 'logout',
        ]);

        // 6. Superadmin views, filters, exports CSV, and prunes > 90-day logs
        $oldLog = AdminActivityLog::query()->create([
            'user_id' => $superadmin->id,
            'user_name' => $superadmin->name,
            'user_email' => $superadmin->email,
            'user_role' => User::ROLE_SUPERADMIN,
            'action' => 'update',
            'module' => 'Pengaturan Situs',
            'description' => 'Catatan lama lebih dari 90 hari.',
            'method' => 'PUT',
            'path' => '/admin/settings',
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subDays(120),
        ]);

        $this->actingAs($superadmin)
            ->get(route('admin.activity-logs.index', ['role' => User::ROLE_VCARD_ADMIN]))
            ->assertOk()
            ->assertSee('HCS vCard')
            ->assertSee('vCard Karyawan');

        $csv = $this->actingAs($superadmin)->get(route('admin.activity-logs.export'));
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('Content-Type'));

        $this->actingAs($superadmin)
            ->delete(route('admin.activity-logs.prune'))
            ->assertRedirect(route('admin.activity-logs.index'));

        $this->assertDatabaseMissing('admin_activity_logs', ['id' => $oldLog->id]);
        $this->assertDatabaseHas('admin_activity_logs', ['id' => $vcardLog->id]);
        $this->assertTrue(Vcard::query()->where('slug', 'budi-santoso')->exists());

        // 7. Rejected business mutations (flash 'error') & malformed array input are NOT falsely logged
        $logsBeforeRejected = AdminActivityLog::query()->count();
        $this->actingAs($superadmin)
            ->delete(route('admin.users.destroy', $superadmin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');
        $this->actingAs($superadmin)
            ->delete(route('admin.media.destroy'), ['path' => ['bad-array']])
            ->assertSessionHasErrors('path');
        $this->assertSame($logsBeforeRejected, AdminActivityLog::query()->count());
    }
}
