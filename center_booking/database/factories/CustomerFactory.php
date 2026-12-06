<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'type' => 'customer',
            ]),
            'date_of_birth' => fake()->date(),
            'gender' => fake()->randomElement(['male', 'female']),
        ];
    }
}
