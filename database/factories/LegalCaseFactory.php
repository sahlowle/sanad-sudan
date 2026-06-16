<?php

namespace Database\Factories;

use App\Models\Bond;
use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LegalCase>
 */
class LegalCaseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'bond_id' => Bond::factory(),
            'reference_number' => fake()->unique()->bothify('LEG-####'),
            'status' => fake()->randomElement(['under_review', 'approved', 'draft']),
            'opened_on' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'notes' => fake()->sentence(),
        ];
    }
}
