<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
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
            'username' => fake()->userName(), // Assuming 'username' is the correct field
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(), // Add phone number
            'gender' => fake()->randomElement(['male', 'female']), // Add gender
            'state' => fake()->state(), // Add state
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'user', // Default role
            'status' => 'active', // Default status
            'remember_token' => Str::random(10),
            'email_verified_at' => now(),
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
}
