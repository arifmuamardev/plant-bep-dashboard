<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Plant;
use App\Models\Experiment;
use App\Models\SensorLog;
use App\Models\WeatherLog;
use App\Models\User;
use App\Services\WeatherService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WeatherTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.weather.enabled' => true]);
        $this->user = User::factory()->create();
    }

    public function test_coordinate_validation_during_location_store_and_update(): void
    {
        // Store invalid coordinates
        $response = $this->actingAs($this->user)->post(route('locations.store'), [
            'name' => 'Invalid Coordinates',
            'latitude' => 100, // Latitude must be between -90 and 90
            'longitude' => -200, // Longitude must be between -180 and 180
        ]);
        $response->assertSessionHasErrors(['latitude', 'longitude']);

        // Store valid coordinates
        $response = $this->actingAs($this->user)->post(route('locations.store'), [
            'name' => 'Valid Coordinates',
            'latitude' => 10.25,
            'longitude' => 20.25,
        ]);
        $response->assertRedirect(route('locations.index'));
        $this->assertDatabaseHas('locations', [
            'name' => 'Valid Coordinates',
            'latitude' => 10.25,
            'longitude' => 20.25,
        ]);

        $location = Location::where('name', 'Valid Coordinates')->first();

        // Update invalid coordinates
        $response = $this->actingAs($this->user)->put(route('locations.update', $location), [
            'name' => 'Valid Coordinates',
            'latitude' => -95,
            'longitude' => 190,
        ]);
        $response->assertSessionHasErrors(['latitude', 'longitude']);
    }

    public function test_disabled_weather_service_does_not_send_coordinates(): void
    {
        config(['services.weather.enabled' => false]);
        Http::fake();
        $this->assertNull(app(WeatherService::class)->fetchCurrentWeather(10.25, 20.25));
        app(WeatherService::class)->logCurrentWeatherForActiveLocations();
        Http::assertNothingSent();
    }

    public function test_weather_service_fetches_weather_from_api(): void
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 22.5,
                    'relative_humidity_2m' => 60.0,
                    'wind_speed_10m' => 12.5,
                    'shortwave_radiation' => 350.0,
                    'weather_code' => 3,
                    'time' => '2026-05-25T23:45:00Z',
                ]
            ], 200)
        ]);

        $service = app(WeatherService::class);
        $weatherData = $service->fetchCurrentWeather(10.25, 20.25);

        $this->assertNotNull($weatherData);
        $this->assertEquals(22.5, $weatherData['temperature']);
        $this->assertEquals(60.0, $weatherData['humidity']);
        $this->assertEquals(12.5, $weatherData['wind_speed']);
        $this->assertEquals(350.0, $weatherData['solar_radiation']);
        $this->assertEquals(3, $weatherData['weather_code']);
    }

    public function test_sensor_log_created_hook_logs_weather_for_active_experiments(): void
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 24.0,
                    'relative_humidity_2m' => 55.0,
                    'wind_speed_10m' => 8.0,
                    'shortwave_radiation' => 450.0,
                    'weather_code' => 0,
                    'time' => '2026-05-25T23:45:00Z',
                ]
            ], 200)
        ]);

        $location = Location::create([
            'name' => 'My Lab',
            'latitude' => 10.5,
            'longitude' => 20.5,
        ]);

        $plant = Plant::create([
            'species' => 'Tomato',
            'condition' => 'excellent',
            'location_id' => $location->id,
        ]);

        // Create a running experiment
        $now = now();
        $experiment = Experiment::create([
            'name' => 'Running Heat Study',
            'plant_id' => $plant->id,
            'location_id' => $location->id,
            'stimuli' => ['panas'],
            'start_time' => $now->copy()->subHour(),
            'end_time' => $now->copy()->addHours(2),
            'status' => 'running',
        ]);

        // Prior to sensor log creation, no weather log exists
        $this->assertDatabaseCount('weather_logs', 0);

        // Creating a SensorLog inside the experiment time window should trigger weather logger
        SensorLog::create([
            'logged_at' => $now,
            'temperature' => 25.5,
            'humidity' => 50.0,
            'light_lux' => 1200.0,
            'pir_status' => false,
        ]);

        // Verify a WeatherLog was recorded automatically via boot hooks
        $this->assertDatabaseCount('weather_logs', 1);
        $this->assertDatabaseHas('weather_logs', [
            'location_id' => $location->id,
            'temperature' => 24.0,
            'humidity' => 55.0,
            'solar_radiation' => 450.0,
            'weather_code' => 0,
        ]);
    }

    public function test_experiment_show_loads_weather_chart_data(): void
    {
        $location = Location::create([
            'name' => 'Demo Chamber A',
            'latitude' => 10.25,
            'longitude' => 20.25,
        ]);

        $plant = Plant::create([
            'species' => 'Basil',
            'condition' => 'good',
            'location_id' => $location->id,
        ]);

        $now = now();
        $experiment = Experiment::create([
            'name' => 'Basil Light Test',
            'plant_id' => $plant->id,
            'location_id' => $location->id,
            'stimuli' => ['cahaya'],
            'start_time' => $now->copy()->subHours(2),
            'end_time' => $now->copy()->addHours(2),
            'status' => 'running',
        ]);

        // Add weather logs
        WeatherLog::create([
            'location_id' => $location->id,
            'logged_at' => $now->copy()->subHour(),
            'temperature' => 21.0,
            'humidity' => 65.0,
            'wind_speed' => 5.0,
            'solar_radiation' => 150.0,
            'weather_code' => 1,
        ]);

        $response = $this->actingAs($this->user)->get(route('experiments.show', $experiment));
        $response->assertStatus(200);
        $response->assertViewHas('weatherChartData');
        
        $weatherData = $response->viewData('weatherChartData');
        $this->assertCount(1, $weatherData);
        $this->assertEquals(21.0, $weatherData->first()->temperature);
    }
}
