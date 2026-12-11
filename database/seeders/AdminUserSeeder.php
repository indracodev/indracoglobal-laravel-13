<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) config('company.admin_seed.email', 'admin@indracoglobal.com');
        $password = (string) config('company.admin_seed.password', 'password');

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => 'Administrator INDRACO',
            'password' => $password,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();
    }
}
