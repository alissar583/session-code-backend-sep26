<?php

namespace Database\Factories;

use App\Models\Center;
use Illuminate\Database\Eloquent\Factories\Factory;

class SpaceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'center_id' => Center::factory(),
            'name' => fake()->words(2, true),
            'description' => fake()->paragraph(),

            'type' => fake()->randomElement([
                'Meeting Room',
                'Conference Hall',
                'Office',
                'Training Room',
            ]),

            'maximum_capacity' => fake()->numberBetween(5, 100),
            'hourly_price' => fake()->randomFloat(2, 10, 200),

            'status' => fake()->randomElement([
                'Available',
                'Maintenance',
            ]),
        ];
    }
}
