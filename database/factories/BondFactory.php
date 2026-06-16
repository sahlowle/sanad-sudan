<?php

namespace Database\Factories;

use App\Models\Bond;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bond>
 */
class BondFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'owner_user_id' => User::factory(),
            'issuer_user_id' => User::factory(),
            'bond_number' => (string) fake()->unique()->numerify('10##############'),
            'type' => fake()->randomElement(['individual', 'grouped']),
            'issue_country' => 'Saudi Arabia',
            'issue_city' => fake()->city(),
            'payment_country' => 'Saudi Arabia',
            'payment_city' => fake()->city(),
            'approval_period_days' => fake()->randomElement([3, 7, 14, 30]),
            'currency' => 'SAR',
            'value' => fake()->randomFloat(2, 100, 10000),
            'due_type' => 'fixed_date',
            'gregorian_due_date' => fake()->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
            'hijri_due_date' => '1447/10/26',
            'reason' => fake()->sentence(),
            'status' => fake()->randomElement(['draft', 'pending_approval', 'approved', 'needs_response', 'paid']),
            'approved_at' => null,
        ];
    }
}
