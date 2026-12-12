<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_has_noindex_meta_tag(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $this->get('/admin/dashboard')
            ->assertRedirect('/login');
    }

    public function test_non_admin_user_cannot_access_admin_panel(): void
    {
        $regularUser = User::factory()->create(['is_admin' => false]);

        $this->actingAs($regularUser)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_non_admin_user_cannot_sign_in_through_admin_login(): void
    {
        $regularUser = User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'secret-pass',
            'is_admin' => false,
        ]);

        $this->post('/login', [
            'email' => $regularUser->email,
            'password' => 'secret-pass',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_user_can_sign_in_view_dashboard_with_noindex_and_logout(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'super-secret',
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'super-secret',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $this->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_admin_user_seeder_does_not_overwrite_existing_password(): void
    {
        $existing = User::factory()->admin()->create([
            'email' => config('company.admin_seed.email', 'admin@indracoglobal.com'),
            'password' => 'custom-strong-password',
        ]);

        $this->seed(AdminUserSeeder::class);

        $existing->refresh();

        $this->assertTrue($existing->is_admin);
        $this->assertTrue(Hash::check('custom-strong-password', $existing->password));
        $this->assertFalse(Hash::check('password', $existing->password));
    }
}
