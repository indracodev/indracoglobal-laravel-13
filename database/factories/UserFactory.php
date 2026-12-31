<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'is_admin' => false,
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user is a Superadmin.
     */
    public function superadmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_admin' => true,
            'role' => User::ROLE_SUPERADMIN,
        ]);
    }

    /**
     * Indicate that the user is an Admin PIC.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_admin' => true,
            'role' => User::ROLE_ADMIN,
        ]);
    }

    /**
     * Indicate that the user is a vCard Admin.
     */
    public function vcardAdmin(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_admin' => false,
            'role' => User::ROLE_VCARD_ADMIN,
        ]);
    }
}
