<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('PRD########'),
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'manufacturer' => fake()->randomElement([
                'Apple', 'Sony', 'Samsung', 'Xiaomi'
            ]),
            'photo' => fake()->imageUrl(),
            'price' => fake()->randomFloat(2, 10, 500),
            'cost' => fake()->randomFloat(2, 5, 300),
            'inventory_quantity' => fake()->numberBetween(1, 200),
        ];
    }
}