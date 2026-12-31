<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'email' => (string) config('company.superadmin_seed.email', 'superadmin@indracoglobal.com'),
                'password' => (string) config('company.superadmin_seed.password', 'password'),
                'name' => 'Superadmin INDRACO',
                'role' => User::ROLE_SUPERADMIN,
                'envKey' => 'SUPERADMIN_SEED_PASSWORD',
            ],
            [
                'email' => (string) config('company.admin_seed.email', 'admin@indracoglobal.com'),
                'password' => (string) config('company.admin_seed.password', 'password'),
                'name' => 'Admin PIC INDRACO',
                'role' => User::ROLE_ADMIN,
                'envKey' => 'ADMIN_SEED_PASSWORD',
            ],
            [
                'email' => (string) config('company.vcard_admin_seed.email', 'admin.vcard@indracoglobal.com'),
                'password' => (string) config('company.vcard_admin_seed.password', 'password'),
                'name' => 'Admin vCard INDRACO',
                'role' => User::ROLE_VCARD_ADMIN,
                'envKey' => 'VCARD_ADMIN_SEED_PASSWORD',
            ],
        ];

        foreach ($accounts as $spec) {
            if (app()->isProduction() && ($spec['password'] === '' || $spec['password'] === 'password')) {
                throw new RuntimeException($spec['envKey'].' wajib diatur dengan kata sandi kuat pada lingkungan produksi.');
            }

            $user = User::query()->firstOrNew(['email' => strtolower(trim($spec['email']))]);

            if ($user->exists) {
                // Jangan menimpa perubahan peran manual pada akun yang sudah ada,
                // kecuali belum ada satu pun Superadmin aktif di sistem.
                if ($spec['role'] === User::ROLE_SUPERADMIN && ! User::query()->superAdmins()->exists()) {
                    $user->assignRole(User::ROLE_SUPERADMIN);
                    $user->save();
                }

                continue;
            }

            $user->forceFill([
                'name' => $spec['name'],
                'password' => $spec['password'],
                'email_verified_at' => now(),
            ]);
            $user->assignRole($spec['role']);
            $user->save();
        }
    }
}
