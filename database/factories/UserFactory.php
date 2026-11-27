<?php

namespace Database\Factories;

use App\Enums\UserRole;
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
        $first = preg_replace('/[^a-zA-ZäöüÄÖÜß]/u', '', fake()->firstName()) ?: 'Gast';
        $last = preg_replace('/[^a-zA-ZäöüÄÖÜß]/u', '', fake()->lastName()) ?: 'Stuebchen';

        return [
            'name' => $first.$last.fake()->unique()->numberBetween(100, 9999),
            'email' => null,
            'email_verified_at' => null,
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::User,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user is a moderator („Gute Seele des Stübchens").
     */
    public function moderator(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::Moderator,
        ]);
    }

    /**
     * Indicate that the user is an administrator.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::Admin,
        ]);
    }
}
