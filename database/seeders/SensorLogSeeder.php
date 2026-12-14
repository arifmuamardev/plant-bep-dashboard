<?php

namespace Database\Seeders;

use App\Models\SensorLog;
use Illuminate\Database\Seeder;

class SensorLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Generating sensor data...');

        // Generate 100 records for the last 24 hours
        $count = 100;
        
        for ($i = 0; $i < $count; $i++) {
            SensorLog::create([
                'logged_at' => now()->subMinutes($count - $i),
                'temperature' => rand(200, 350) / 10, // 20.0 - 35.0°C
                'humidity' => rand(400, 800) / 10,    // 40.0 - 80.0%
                'light_lux' => rand(100, 1000),       // 100 - 1000 Lux
                'pir_status' => rand(0, 1) == 1,      // Random true/false
                'created_at' => now(),
            ]);
        }

        $this->command->info("✅ Successfully generated {$count} sensor data records!");
    }
}
