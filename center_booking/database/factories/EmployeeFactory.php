<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'type' => 'employee',
            ]),
            'job_title' => fake()->jobTitle(),
            'hire_date' => fake()->date(),
        ];
    }
}
