<?php

namespace Database\Seeders;

use App\Models\Center;
use App\Models\Space;
use Illuminate\Database\Seeder;

class SpaceSeeder extends Seeder
{
    public function run(): void
    {
        $centers = Center::all();

        foreach ($centers as $center) {

            Space::factory()->create([
                'center_id' => $center->id,
                'status' => 'Available',
            ]);

            Space::factory()->count(2)->create([
                'center_id' => $center->id,
            ]);
        }
    }
}
