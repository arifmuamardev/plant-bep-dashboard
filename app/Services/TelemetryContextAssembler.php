<?php

namespace App\Services;

use App\Models\Experiment;
use App\Models\Plant;
use App\Models\SensorLog;
use App\Models\Alert;
use Illuminate\Support\Carbon;

class TelemetryContextAssembler
{
    /**
     * Compile structured experiment telemetry, plant channels, and stimulus event markers.
     */
    public function compileExperimentContext(int $experimentId): string
    {
        $experiment = Experiment::with(['plants', 'location', 'events.creator'])->find($experimentId);
        if (!$experiment) {
            return '';
        }

        // Fetch aggregated stats inside the experiment window
        $stats = SensorLog::whereBetween('logged_at', [$experiment->start_time, $experiment->end_time])
            ->selectRaw('
                COUNT(*) as total_logs,
                AVG(temperature) as avg_temp,
                MIN(temperature) as min_temp,
                MAX(temperature) as max_temp,
                AVG(humidity) as avg_humidity,
                MIN(humidity) as min_humidity,
                MAX(humidity) as max_humidity,
                AVG(light_lux) as avg_light,
                COUNT(CASE WHEN pir_status = TRUE THEN 1 END) as motion_detected_count
            ')
            ->first();

        // Compile plant channel assignments
        $plantDetails = [];
        foreach ($experiment->plants as $plant) {
            $ch = $plant->pivot->channel ?? 1;
            $plantDetails[] = "CH{$ch}: ID {$plant->id} - {$plant->species} (Condition: {$plant->condition})";
        }

        // Retrieve chronological events
        $eventDetails = [];
        foreach ($experiment->events as $evt) {
            $time = Carbon::parse($evt->logged_at)->format('H:i');
            $eventDetails[] = "[Time {$time}] Event type '{$evt->event_type}' is set to '{$evt->event_state}' (Stimulus: " . ($evt->stimulus_active ? 'Active' : 'Inactive') . "). Note: {$evt->notes}";
        }

        // Get recent logs sample (last 20 logs) to supply trend signals without breaching prompt limits
        $recentLogs = SensorLog::whereBetween('logged_at', [$experiment->start_time, $experiment->end_time])
            ->orderBy('logged_at', 'desc')
            ->limit(20)
            ->get();

        $logRows = [];
        foreach ($recentLogs->reverse() as $log) {
            $time = Carbon::parse($log->logged_at)->format('H:i:s');
            
            // Calculate mathematical average of active biosignal channels for context
            $bioSum = 0;
            $bioCount = 0;
            for ($c = 1; $c <= 8; $c++) {
                $val = $log->{"ch{$c}_val"};
                if ($val !== null) {
                    $bioSum += $val;
                    $bioCount++;
                }
            }
            $avgBio = $bioCount > 0 ? round($bioSum / $bioCount, 3) : 'null';

            $logRows[] = "T:{$time} | Temp:{$log->temperature}°C | Hum:{$log->humidity}% | Light:{$log->light_lux}Lx | PIR:{$log->pir_status} | AvgBio:{$avgBio}V";
        }

        $context = "\n--- TELEMETRY CONTEXT - EXPERIMENT: '{$experiment->name}' ---\n";
        $context .= "Experiment Status: {$experiment->status}\n";
        $context .= "Location: " . ($experiment->location->name ?? 'None') . "\n";
        $context .= "Assigned Specimen Channels:\n  " . implode("\n  ", $plantDetails) . "\n\n";
        
        if ($stats && $stats->total_logs > 0) {
            $context .= "Telemetry Summary (Total logs: {$stats->total_logs}):\n";
            $context .= "  - Temperature: Avg " . round($stats->avg_temp, 2) . "°C (Min " . round($stats->min_temp, 1) . " / Max " . round($stats->max_temp, 1) . ")\n";
            $context .= "  - Humidity: Avg " . round($stats->avg_humidity, 2) . "% (Min " . round($stats->min_humidity, 1) . " / Max " . round($stats->max_humidity, 1) . ")\n";
            $context .= "  - Light: Avg " . round($stats->avg_light, 1) . " Lux\n";
            $context .= "  - PIR Motion triggers: {$stats->motion_detected_count} times\n\n";
        }

        if (!empty($eventDetails)) {
            $context .= "Stimulus Event Marker Logs:\n  " . implode("\n  ", $eventDetails) . "\n\n";
        }

        if (!empty($logRows)) {
            $context .= "Recent Telemetry Logs Sequence (Chronological):\n  " . implode("\n  ", $logRows) . "\n";
        }
        $context .= "---------------------------------\n";

        return $context;
    }

    /**
     * Compile structured plant history specimen logs and condition assessments.
     */
    public function compilePlantContext(int $plantId): string
    {
        $plant = Plant::with(['location', 'historyLogs' => function($q) {
            $q->orderBy('logged_at', 'desc')->limit(20);
        }])->find($plantId);

        if (!$plant) {
            return '';
        }

        $historyRows = [];
        foreach ($plant->historyLogs as $log) {
            $time = Carbon::parse($log->logged_at)->format('Y-m-d H:i');
            $historyRows[] = "[{$time}] Event: '{$log->event_type}' | {$log->description}";
        }

        // Pull any active alerts for this specific plant's running experiments
        $activeExperiments = $plant->experiments()->where('status', 'running')->pluck('id');
        $alertsList = [];
        if ($activeExperiments->isNotEmpty()) {
            $recentAlerts = Alert::orderBy('created_at', 'desc')->limit(5)->get();
            foreach ($recentAlerts as $alt) {
                $alertsList[] = "[" . $alt->created_at->format('H:i') . "] ALERT TRIGGERED: {$alt->localized_message}";
            }
        }

        $context = "\n--- SPECIMEN BIOGRAPHY CONTEXT - PLANT ID: {$plant->id} ---\n";
        $context .= "Species: {$plant->species}\n";
        $context .= "Current Condition Status: {$plant->condition}\n";
        $context .= "Placement Location: " . ($plant->location->name ?? 'None') . "\n\n";

        if (!empty($historyRows)) {
            $context .= "Biography Chronological History Logs (Recent first):\n  " . implode("\n  ", $historyRows) . "\n\n";
        }

        if (!empty($alertsList)) {
            $context .= "Recent Environmental Alerts Checked:\n  " . implode("\n  ", $alertsList) . "\n";
        }
        $context .= "---------------------------------\n";

        return $context;
    }
}
