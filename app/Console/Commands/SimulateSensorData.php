<?php

namespace App\Console\Commands;

use App\Events\SensorDataUpdated;
use App\Models\SensorLog;
use Illuminate\Console\Command;

class SimulateSensorData extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'sensor:simulate {--count=10 : Number of records to generate}';

    /**
     * The console command description.
     */
    protected $description = 'Simulate sensor data for testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = $this->option('count');

        $this->info("Generating {$count} sensor data records...");

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        for ($i = 0; $i < $count; $i++) {
            $loggedAt = now()->subMinutes($count - $i);
            $channels = SensorLog::generateSimulatedChannels($loggedAt);
            $sensorLog = SensorLog::create(array_merge([
                'logged_at' => $loggedAt,
                'temperature' => rand(200, 350) / 10, // 20.0 - 35.0°C
                'humidity' => rand(400, 800) / 10,    // 40.0 - 80.0%
                'light_lux' => rand(100, 1000),       // 100 - 1000 Lux
                'pir_status' => rand(0, 1) == 1,      // Random true/false
                'created_at' => now(),
            ], $channels));

            // Broadcast the event (optional, for real-time testing)
            // event(new SensorDataUpdated($sensorLog));

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("✅ Successfully generated {$count} sensor data records!");
        $this->info("Run 'php artisan serve' and visit /dashboard to see the data.");

        return Command::SUCCESS;
    }
}
