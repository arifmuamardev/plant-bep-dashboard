<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Events\SensorDataUpdated;
use App\Models\SensorLog;
use Illuminate\Http\Request;

class SimulatorController extends Controller
{
    public function index()
    {
        $latestLog = SensorLog::getLatestReading();
        return view('management.simulator.index', compact('latestLog'));
    }

    public function broadcast(Request $request)
    {
        $validated = $request->validate([
            'temperature' => 'required|numeric|between:0,100',
            'humidity'    => 'required|numeric|between:0,100',
            'light_lux'   => 'required|numeric|between:0,5000',
            'pir_status'  => 'required|boolean',
        ]);

        $now = now();
        $channels = SensorLog::generateSimulatedChannels($now);
        $sensorLog = SensorLog::create(array_merge([
            'logged_at'   => $now,
            'temperature' => (float) $validated['temperature'],
            'humidity'    => (float) $validated['humidity'],
            'light_lux'   => (float) $validated['light_lux'],
            'pir_status'  => (bool) $validated['pir_status'],
            'created_at'  => $now,
        ], $channels));

        event(new SensorDataUpdated($sensorLog));

        return redirect()->route('management.simulator.index')
            ->with('success', 'Data sensor berhasil dikirim secara real-time.');
    }

    public function bulkSimulate(Request $request)
    {
        $validated = $request->validate([
            'count' => 'required|integer|between:1,500',
        ]);

        $count = (int) $validated['count'];
        $now = now();
        $startTime = $now->copy()->subSeconds($count * 30);

        // Preload overlapping experiments with their plants and events to avoid N+1 database queries inside the loop
        $experiments = \App\Models\Experiment::with(['plants', 'events' => function($q) {
                $q->where('event_type', 'stimulus')->orderBy('event_time', 'asc');
            }])
            ->where('start_time', '<=', $now)
            ->where('end_time', '>=', $startTime)
            ->get();

        $logsData = [];

        for ($i = 0; $i < $count; $i++) {
            $loggedAt = $now->copy()->subSeconds(($count - $i) * 30);
            
            // Find matching experiment in-memory from our preloaded collection
            $matchingExperiment = $experiments->first(function($exp) use ($loggedAt) {
                return \Illuminate\Support\Carbon::parse($exp->start_time)->lte($loggedAt) && 
                       \Illuminate\Support\Carbon::parse($exp->end_time)->gte($loggedAt);
            });

            $channels = SensorLog::generateSimulatedChannels($loggedAt, $matchingExperiment);
            
            // Calculate active stimulus event label in-memory using our preloaded experiment
            $eventLabel = SensorLog::calculateActiveEventString($loggedAt, $matchingExperiment);

            $logsData[] = array_merge([
                'logged_at'   => $loggedAt->format('Y-m-d H:i:s'),
                'temperature' => rand(200, 350) / 10,
                'humidity'    => rand(400, 800) / 10,
                'light_lux'   => rand(100, 1000),
                'pir_status'  => rand(0, 1) == 1,
                'event'       => $eventLabel,
                'created_at'  => $now->format('Y-m-d H:i:s'),
            ], $channels);
        }

        // Perform bulk insertion in a single batch query (takes less than 1 second!)
        if (!empty($logsData)) {
            SensorLog::insert($logsData);
        }

        // Trigger weather logging once at the end of the batch
        try {
            app(\App\Services\WeatherService::class)->logCurrentWeatherForActiveLocations();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to trigger weather logger on bulk simulator finish: " . $e->getMessage());
        }

        return redirect()->route('management.simulator.index')
            ->with('success', "Berhasil mensimulasikan {$count} data sensor ke database.");
    }
}
