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
            'nama' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'no_wa' => fake()->numerify('628##########'),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'pelanggan',
            'boleh_teken' => false,
            'remember_token' => Str::random(10),
        ];
    }

    public function pengelola(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'pengelola',
        ]);
    }

    public function teken(): static
    {
        return $this->state(fn (array $attributes) => [
            'boleh_teken' => true,
        ]);
    }
}
