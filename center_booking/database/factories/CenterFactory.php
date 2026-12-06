<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CenterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' Center',
            'description' => fake()->paragraph(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'country' => fake()->country(),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'contact_number' => fake()->phoneNumber(),
            'status' => fake()->randomElement(['Active', 'Inactive']),
        ];
    }
}
