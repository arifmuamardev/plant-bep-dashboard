<?php

namespace Tests\Feature;

use App\Models\SensorLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SensorLogPerformanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Prevent cache contamination between tests
        Cache::clear();

        // Seed some data across different days
        for ($i = 0; $i < 100; $i++) {
            SensorLog::create([
                'temperature' => 20.0 + ($i % 10),
                'humidity' => 50.0 + ($i % 20),
                'light_lux' => 100.0 + ($i * 10),
                'pir_status' => ($i % 15 === 0),
                'logged_at' => SensorLog::databaseTimeFromDisplay(now(config('iot.display_timezone'))->subHours(100 - $i)),
                'created_at' => now()->subHours(100 - $i),
            ]);
        }
    }

    public function test_get_chart_data_downsamples_correctly_for_different_timeframes(): void
    {
        // 1. Check 24 hours (no downsampling, raw data)
        $data24 = SensorLog::getChartData(24, 100);
        $this->assertNotEmpty($data24);
        
        // Check 72 hours (5-minute downsampling)
        $data72 = SensorLog::getChartData(72, 100);
        $this->assertNotEmpty($data72);

        // 3. Check 168 hours (15-minute downsampling)
        $data168 = SensorLog::getChartData(168, 100);
        $this->assertNotEmpty($data168);

        // 4. Check 720 hours (60-minute downsampling)
        $data720 = SensorLog::getChartData(720, 100);
        $this->assertNotEmpty($data720);
    }

    public function test_get_chart_data_caches_historical_segment(): void
    {
        Cache::clear();
        Cache::spy();

        SensorLog::getChartData(168, 100);

        Cache::shouldHaveReceived('remember')->once();
    }

    public function test_get_chart_data_merges_history_and_live_chronologically(): void
    {
        // Clean database and seed specifically
        SensorLog::truncate();

        // Seed 1 log 48 hours ago (historical)
        $logOld = SensorLog::create([
            'temperature' => 22.0,
            'humidity' => 60.0,
            'light_lux' => 150.0,
            'pir_status' => false,
            'logged_at' => SensorLog::databaseTimeFromDisplay(now(config('iot.display_timezone'))->subHours(48)),
            'created_at' => now()->subHours(48),
        ]);

        // Seed 1 log 2 hours ago (live)
        $logNew = SensorLog::create([
            'temperature' => 25.0,
            'humidity' => 62.0,
            'light_lux' => 200.0,
            'pir_status' => true,
            'logged_at' => SensorLog::databaseTimeFromDisplay(now(config('iot.display_timezone'))->subHours(2)),
            'created_at' => now()->subHours(2),
        ]);

        // Fetch 72 hours data (split occurs)
        $data = SensorLog::getChartData(72, 100);

        $this->assertCount(2, $data);
        
        // Assert chronological order: first element should be the older one
        $this->assertEquals($logOld->logged_at->timestamp, $data[0]->logged_at->timestamp);
        $this->assertEquals($logNew->logged_at->timestamp, $data[1]->logged_at->timestamp);
    }

    public function test_sensor_logs_store_and_downsample_per_channel_values(): void
    {
        // 1. Create a sensor log with channel values
        $log = SensorLog::create([
            'temperature' => 25.0,
            'humidity' => 60.0,
            'light_lux' => 200.0,
            'pir_status' => false,
            'logged_at' => now(),
            'ch1_val' => 1.825,
            'ch2_val' => 2.450,
            'ch8_val' => 0.050,
        ]);

        $this->assertDatabaseHas('sensor_logs', [
            'id' => $log->id,
            'ch1_val' => 1.825,
            'ch2_val' => 2.450,
            'ch8_val' => 0.050,
        ]);

        // 2. Clear table and test downsampling aggregates
        SensorLog::truncate();

        $time1 = now(config('iot.display_timezone'))->subHours(30)->startOfHour()->addMinutes(10);
        $time2 = $time1->copy()->addMinutes(10);

        SensorLog::create([
            'temperature' => 20.0,
            'humidity' => 50.0,
            'light_lux' => 100.0,
            'pir_status' => false,
            'logged_at' => SensorLog::databaseTimeFromDisplay($time1),
            'created_at' => $time1,
            'ch1_val' => 1.5,
            'ch2_val' => 2.0,
        ]);

        SensorLog::create([
            'temperature' => 22.0,
            'humidity' => 52.0,
            'light_lux' => 120.0,
            'pir_status' => false,
            'logged_at' => SensorLog::databaseTimeFromDisplay($time2),
            'created_at' => $time2,
            'ch1_val' => 2.5,
            'ch2_val' => 3.0,
        ]);

        // Query downsampled data (e.g. 720 hours, which groups by 1 hour)
        $data = SensorLog::getChartData(720, 100);

        $this->assertNotEmpty($data);
        
        $this->assertEquals(2.0, $data[0]->ch1_val);
        $this->assertEquals(2.5, $data[0]->ch2_val);
    }
}
