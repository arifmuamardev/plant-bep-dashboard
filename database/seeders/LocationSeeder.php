<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        Location::firstOrCreate(['name' => 'Demo Chamber A'], [
            'description' => 'Synthetic demonstration location; no real coordinates.',
        ]);
        Location::firstOrCreate(['name' => 'Demo Chamber B'], [
            'description' => 'Synthetic demonstration location; no real coordinates.',
        ]);
    }
}
