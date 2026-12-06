<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Space;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();

        $spaces = Space::where('status', 'Available')
            ->whereHas('center', function ($query) {
                $query->where('status', 'Active');
            })
            ->get();

        foreach ($customers as $customer) {
            foreach ($spaces->take(2) as $space) {
                Booking::factory()->create([
                    'customer_id' => $customer->id,
                    'space_id' => $space->id,
                    'number_of_people' => min(5, $space->maximum_capacity),
                    'total_price' => $space->hourly_price * 2,
                ]);
            }
        }
    }
}
