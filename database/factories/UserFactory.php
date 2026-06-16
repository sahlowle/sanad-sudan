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
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => fake()->numerify('05########'),
            'national_id' => fake()->unique()->numerify('##########'),
            'address' => fake()->city(),
            'email' => fake()->unique()->safeEmail(),
        ];
    }
}
