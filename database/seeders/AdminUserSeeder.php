<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) config('company.admin_seed.email', 'admin@indracoglobal.com');
        $password = (string) config('company.admin_seed.password', 'password');

        if (app()->isProduction() && ($password === '' || $password === 'password')) {
            throw new RuntimeException('ADMIN_SEED_PASSWORD wajib diatur dengan kata sandi kuat pada lingkungan produksi.');
        }

        $user = User::query()->firstOrNew(['email' => $email]);

        if ($user->exists) {
            if (! $user->isFullAdmin()) {
                $user->assignRole(User::ROLE_ADMIN);
                $user->save();
            }

            return;
        }

        $user->forceFill([
            'name' => 'Administrator INDRACO',
            'password' => $password,
            'email_verified_at' => now(),
        ]);
        $user->assignRole(User::ROLE_ADMIN);
        $user->save();
    }
}
