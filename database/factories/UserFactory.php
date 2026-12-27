<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->lexify('nick??????'),
            'gender' => fake()->randomElement(User::GENDERS),
            'country' => 'SK',
            'last_seen_at' => now(),
        ];
    }
}
