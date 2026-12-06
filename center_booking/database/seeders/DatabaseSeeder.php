<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['type' => 'super_admin'],
            [
                'name' => 'System Admin',
                'email' => 'admin@gmail.com',
                'password' => 'password',
                'phone_number' => '0999999999',
                'address' => 'Main Office',
            ]
        );

        $this->call([
            EmployeeSeeder::class,
            CustomerSeeder::class,
            CenterSeeder::class,
            SpaceSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
