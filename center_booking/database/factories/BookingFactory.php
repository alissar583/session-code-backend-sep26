<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Space;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'space_id' => Space::factory(),
            'booking_date' => fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'number_of_people' => fake()->numberBetween(1, 5),
            'total_price' => fake()->randomFloat(2, 20, 400),
            'status' => 'Pending',
        ];
    }
}
