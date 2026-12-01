<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PurchaseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'total_price' => fake()->randomFloat(2, 100, 5000),
            'purchase_time' => fake()->dateTimeBetween('-2 years', 'now'),
            'payment_id' => fake()->numberBetween(1, 10),
            'email' => User::query()->inRandomOrder()->value('email')
                ?? User::factory()->create()->email,
        ];
    }
}