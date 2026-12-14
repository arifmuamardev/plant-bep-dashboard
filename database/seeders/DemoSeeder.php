<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) {
            throw new RuntimeException('Synthetic demo seeding is allowed only in local/testing environments.');
        }
        $this->call([LocationSeeder::class, PlantSeeder::class, SensorLogSeeder::class]);
    }
}
