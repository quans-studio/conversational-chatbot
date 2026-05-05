<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
final class UserFactory extends Factory
{
    public const string DEFAULT_EMAIL = 'admin@admin.com';

    public const string DEFAULT_PASSWORD = 'password';

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make(self::DEFAULT_PASSWORD),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): self
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'Super Admin',
            'email' => self::DEFAULT_EMAIL,
            'password' => Hash::make(self::DEFAULT_PASSWORD),
            'is_admin' => true,
        ]);
    }
}
