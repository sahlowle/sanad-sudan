<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contract>
 */
class ContractFactory extends Factory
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
            'contract_number' => fake()->unique()->bothify('CNT-####'),
            'counterparty_name' => fake()->company(),
            'status' => fake()->randomElement(['under_review', 'approved', 'draft']),
            'effective_date' => fake()->dateTimeBetween('-1 year', '+1 year')->format('Y-m-d'),
            'value' => fake()->randomFloat(2, 1000, 50000),
        ];
    }
}
