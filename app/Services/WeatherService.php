<?php

namespace App\Services;

use App\Models\Location;
use App\Models\WeatherLog;
use App\Models\Experiment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    /**
     * Fetch current weather conditions from Open-Meteo API.
     * Returns an array of parsed data, or null on failure.
     */
    public function fetchCurrentWeather(float $latitude, float $longitude): ?array
    {
        if (!config('services.weather.enabled', false)) {
            return null;
        }

        try {
            $url = "https://api.open-meteo.com/v1/forecast";
            
            $response = Http::timeout(5)->get($url, [
                'latitude' => $latitude,
                'longitude' => $longitude,
                'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m,shortwave_radiation',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['current'])) {
                    $current = $data['current'];
                    return [
                        'temperature'      => (float) $current['temperature_2m'],
                        'humidity'         => (float) $current['relative_humidity_2m'],
                        'wind_speed'       => (float) $current['wind_speed_10m'],
                        'solar_radiation'  => (float) $current['shortwave_radiation'],
                        'weather_code'     => (int) $current['weather_code'],
                        'logged_at'        => isset($current['time']) ? \Carbon\Carbon::parse($current['time']) : now(),
                    ];
                }
            }

            Log::warning("Weather API call failed. Status: " . $response->status());
        } catch (\Exception $e) {
            Log::error("Weather API request failed.");
        }

        return null;
    }

    /**
     * Automatically log weather for all locations with running experiments.
     * Throttled to once every 15 minutes per location.
     */
    public function logCurrentWeatherForActiveLocations(): void
    {
        if (!config('services.weather.enabled', false)) {
            return;
        }

        $now = now();

        // 1. Find all active experiments
        $activeLocationIds = Experiment::where('start_time', '<=', $now)
            ->where('end_time', '>=', $now)
            ->where('status', 'running')
            ->whereNotNull('location_id')
            ->pluck('location_id')
            ->unique();

        if ($activeLocationIds->isEmpty()) {
            return;
        }

        // 2. Load the corresponding locations
        $locations = Location::whereIn('id', $activeLocationIds)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        foreach ($locations as $location) {
            // 3. Throttle check: has weather been logged in the last 15 minutes?
            $lastLog = WeatherLog::where('location_id', $location->id)
                ->orderBy('logged_at', 'desc')
                ->first();

            if ($lastLog && $lastLog->logged_at->diffInMinutes($now) < 15) {
                // Already logged recently, skip
                continue;
            }

            // 4. Fetch live weather and store it
            $weatherData = $this->fetchCurrentWeather($location->latitude, $location->longitude);

            if ($weatherData) {
                WeatherLog::create([
                    'location_id'     => $location->id,
                    'logged_at'       => $weatherData['logged_at'],
                    'temperature'      => $weatherData['temperature'],
                    'humidity'         => $weatherData['humidity'],
                    'wind_speed'       => $weatherData['wind_speed'],
                    'solar_radiation'  => $weatherData['solar_radiation'],
                    'weather_code'     => $weatherData['weather_code'],
                ]);

                Log::info("Recorded weather log for Location '{$location->name}' at {$weatherData['logged_at']}");
            }
        }
    }
}
