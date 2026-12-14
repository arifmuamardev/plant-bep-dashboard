<?php

namespace App\Http\Controllers;

use App\Models\Experiment;
use App\Models\ExperimentEvent;
use App\Models\Plant;
use App\Models\SensorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExperimentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filterStatus = $request->input('status');

        $now = now();

        $query = Experiment::with(['plants', 'location']);

        if ($filterStatus === 'trash') {
            $query = $query->onlyTrashed();
        } else {
            $query = $query->when($filterStatus, function ($query) use ($filterStatus, $now) {
                return match ($filterStatus) {
                    'not_started' => $query->where('start_time', '>', $now),
                    'running' => $query->where('start_time', '<=', $now)->where('end_time', '>=', $now),
                    'complete' => $query->where('end_time', '<', $now),
                    default => $query,
                };
            });
        }

        $experiments = $query->when($search, fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhereHas('plants', fn($q2) => $q2->where('species', 'like', "%{$search}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statusCounts = Experiment::query()
            ->get(['id', 'status', 'start_time', 'end_time'])
            ->countBy(fn (Experiment $experiment) => $experiment->computedStatus($now));

        $totalCount    = $statusCounts->sum();
        $runningCount  = $statusCounts->get('running', 0);
        $completeCount = $statusCounts->get('complete', 0);

        return view('experiments.index', compact(
            'experiments', 'search', 'filterStatus',
            'totalCount', 'runningCount', 'completeCount'
        ));
    }

    public function create()
    {
        $plants    = Plant::orderBy('species')->get();
        $stimuli   = Experiment::allStimuli();
        $locations = \App\Models\Location::all();
        return view('experiments.create', compact('plants', 'stimuli', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'location_id' => 'required|exists:locations,id',
            'stimuli'     => 'required|array|min:1',
            'stimuli.*'   => 'in:panas,cahaya,kelembapan,angin,movement',
            'start_time'  => 'required|date',
            'end_time'    => 'required|date|after:start_time',
            'notes'       => 'nullable|string|max:1000',

            // Single plant fallback
            'plant_id'    => 'required_without:plants|nullable|exists:plants,id',

            // Multiple plants structure
            'plants'      => 'required_without:plant_id|nullable|array|min:1|max:8',
            'plants.*.plant_id' => 'required_with:plants|exists:plants,id',
            'plants.*.channel'  => 'required_with:plants|integer|between:1,8',
        ], [
            'stimuli.required' => 'Pilih minimal satu stimulus.',
            'end_time.after'   => 'Waktu selesai harus setelah waktu mulai.',
        ]);

        // Determine plants and channels to sync
        $plantsToSync = [];
        if ($request->filled('plant_id')) {
            $plantsToSync[$request->input('plant_id')] = ['channel' => 1];
        } elseif ($request->has('plants')) {
            $channels = [];
            $plantIds = [];
            foreach ($request->input('plants') as $item) {
                $channel = (int) $item['channel'];
                $plantId = (int) $item['plant_id'];

                if (in_array($channel, $channels)) {
                    return back()->withErrors(['plants' => 'Setiap tanaman harus ditetapkan ke channel yang unik.'])->withInput();
                }
                if (in_array($plantId, $plantIds)) {
                    return back()->withErrors(['plants' => 'Tanaman yang sama tidak boleh dimasukkan lebih dari sekali.'])->withInput();
                }

                $channels[] = $channel;
                $plantIds[] = $plantId;
                $plantsToSync[$plantId] = ['channel' => $channel];
            }
        }

        $experiment = Experiment::create(collect($validated)->except(['plant_id', 'plants'])->toArray());
        $experiment->plants()->sync($plantsToSync);
        $this->logPlantExperimentAssignments($experiment, $plantsToSync);
        $experiment->syncStatus();

        return redirect()->route('experiments.show', $experiment)
            ->with('success', 'Eksperimen berhasil dibuat.');
    }

    public function show(Request $request, Experiment $experiment)
    {
        $experiment->load(['plants', 'events.creator']);

        $perPage = in_array((int) $request->input('per_page'), [20, 50, 100, 500])
            ? (int) $request->input('per_page')
            : 20;

        // Sensor logs within the experiment window, paginated
        $sensorLogs = SensorLog::whereBetween('logged_at', [
                $experiment->start_time,
                $experiment->end_time,
            ])
            ->orderBy('logged_at', 'asc')
            ->paginate($perPage)
            ->withQueryString();

        // Aggregate stats from sensor logs in this window
        $stats = SensorLog::whereBetween('logged_at', [
                $experiment->start_time,
                $experiment->end_time,
            ])
            ->selectRaw('
                COUNT(*) as total,
                AVG(temperature) as avg_temp,
                MIN(temperature) as min_temp,
                MAX(temperature) as max_temp,
                AVG(humidity) as avg_humidity,
                MIN(humidity) as min_humidity,
                MAX(humidity) as max_humidity,
                AVG(light_lux) as avg_light,
                MIN(light_lux) as min_light,
                MAX(light_lux) as max_light,
                COUNT(CASE WHEN pir_status = TRUE THEN 1 ELSE 0 END) as motion_count
            ')
            ->first();

        $qualitySummary = $this->qualitySummaryFor($experiment);

        // Get non-paginated sensor logs for Chart.js (limit to 1000 points to prevent browser freeze)
        $experimentChartData = SensorLog::whereBetween('logged_at', [
                $experiment->start_time,
                $experiment->end_time,
            ])
            ->orderBy('logged_at', 'asc')
            ->limit(1000)
            ->get();

        // Get non-paginated weather logs for Chart.js
        $weatherChartData = [];
        if ($experiment->location_id) {
            $weatherChartData = \App\Models\WeatherLog::where('location_id', $experiment->location_id)
                ->whereBetween('logged_at', [
                    $experiment->start_time,
                    $experiment->end_time,
                ])
                ->orderBy('logged_at', 'asc')
                ->limit(1000)
                ->get();
        }

        $events = $experiment->events;

        return view('experiments.show', compact(
            'experiment', 'sensorLogs', 'stats', 'perPage', 
            'qualitySummary', 'events', 'experimentChartData', 'weatherChartData'
        ));
    }

    public function edit(Experiment $experiment)
    {
        $experiment->load('plants');
        $plants    = Plant::orderBy('species')->get();
        $stimuli   = Experiment::allStimuli();
        $locations = \App\Models\Location::all();
        return view('experiments.edit', compact('experiment', 'plants', 'stimuli', 'locations'));
    }

    public function update(Request $request, Experiment $experiment)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'location_id' => 'required|exists:locations,id',
            'stimuli'     => 'required|array|min:1',
            'stimuli.*'   => 'in:panas,cahaya,kelembapan,angin,movement',
            'start_time'  => 'required|date',
            'end_time'    => 'required|date|after:start_time',
            'status'      => 'required|in:not_started,running,complete',
            'notes'       => 'nullable|string|max:1000',

            // Single plant fallback
            'plant_id'    => 'required_without:plants|nullable|exists:plants,id',

            // Multiple plants structure
            'plants'      => 'required_without:plant_id|nullable|array|min:1|max:8',
            'plants.*.plant_id' => 'required_with:plants|exists:plants,id',
            'plants.*.channel'  => 'required_with:plants|integer|between:1,8',
        ], [
            'stimuli.required' => 'Pilih minimal satu stimulus.',
            'end_time.after'   => 'Waktu selesai harus setelah waktu mulai.',
        ]);

        // Determine plants and channels to sync
        $plantsToSync = [];
        if ($request->filled('plant_id')) {
            $plantsToSync[$request->input('plant_id')] = ['channel' => 1];
        } elseif ($request->has('plants')) {
            $channels = [];
            $plantIds = [];
            foreach ($request->input('plants') as $item) {
                $channel = (int) $item['channel'];
                $plantId = (int) $item['plant_id'];

                if (in_array($channel, $channels)) {
                    return back()->withErrors(['plants' => 'Setiap tanaman harus ditetapkan ke channel yang unik.'])->withInput();
                }
                if (in_array($plantId, $plantIds)) {
                    return back()->withErrors(['plants' => 'Tanaman yang sama tidak boleh dimasukkan lebih dari sekali.'])->withInput();
                }

                $channels[] = $channel;
                $plantIds[] = $plantId;
                $plantsToSync[$plantId] = ['channel' => $channel];
            }
        }

        $experiment->update(collect($validated)->except(['plant_id', 'plants'])->toArray());
        $experiment->plants()->sync($plantsToSync);
        $this->logPlantExperimentAssignments($experiment, $plantsToSync);

        return redirect()->route('experiments.show', $experiment)
            ->with('success', 'Eksperimen berhasil diperbarui.');
    }

    public function destroy(Experiment $experiment)
    {
        $experiment->delete();
        return redirect()->route('experiments.index')
            ->with('success', 'Eksperimen berhasil dihapus.');
    }

    protected function logPlantExperimentAssignments(Experiment $experiment, array $plantsToSync)
    {
        foreach ($plantsToSync as $plantId => $pivotData) {
            $channel = $pivotData['channel'] ?? 1;
            
            $plant = Plant::find($plantId);
            if ($plant) {
                $plant->historyLogs()->create([
                    'event_type' => 'experiment_assigned',
                    'description' => "Ditugaskan ke eksperimen '{$experiment->name}' pada Saluran CH{$channel}.",
                    'new_value' => "Eksperimen ID: {$experiment->id}, CH{$channel}",
                    'logged_at' => now(),
                ]);
            }
        }
    }


    public function exportJson(Experiment $experiment)
    {
        $experiment->load('plants');
        $stats = $this->sensorSummaryFor($experiment);
        $sensorLogs = $this->sensorLogsFor($experiment)
            ->get()
            ->map(fn (SensorLog $log) => $this->sensorLogExportRow($log));

        return response()->json([
            'generated_at' => now(config('iot.display_timezone'))->toIso8601String(),
            'source_timezone' => config('iot.source_timezone'),
            'display_timezone' => config('iot.display_timezone'),
            'experiment' => [
                'id' => $experiment->id,
                'name' => $experiment->name,
                'status' => $experiment->effective_status,
                'stimuli' => $experiment->stimuli,
                'start_time' => optional($experiment->start_time)->toIso8601String(),
                'end_time' => optional($experiment->end_time)->toIso8601String(),
                'duration_seconds' => $experiment->duration_seconds,
                'notes' => $experiment->notes,
            ],
            'plant' => $experiment->plant ? [
                'id' => $experiment->plant->id,
                'species' => $experiment->plant->species,
                'age' => $experiment->plant->age,
                'condition' => $experiment->plant->condition,
                'electrode_position' => $experiment->plant->electrode_position,
                'position' => $experiment->plant->position,
            ] : null,
            'plants' => $experiment->plants->map(fn ($p) => [
                'id' => $p->id,
                'species' => $p->species,
                'channel' => $p->pivot->channel,
                'age' => $p->age,
                'condition' => $p->condition,
                'electrode_position' => $p->electrode_position,
                'position' => $p->position,
            ])->toArray(),
            'summary' => $stats,
            'events' => $experiment->events()
                ->with('creator')
                ->get()
                ->map(fn (ExperimentEvent $event) => $this->experimentEventExportRow($event)),
            'sensor_logs' => $sensorLogs,
        ]);
    }

    public function exportCsv(Experiment $experiment)
    {
        $experiment->load('plants');
        $filename = $this->exportFilename($experiment, 'csv');

        return response()->streamDownload(function () use ($experiment) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'experiment_id',
                'experiment_name',
                'experiment_status',
                'experiment_start_time',
                'experiment_end_time',
                'plant_id',
                'plant_species',
                'sensor_log_id',
                'logged_at_source',
                'logged_at_display',
                'temperature',
                'humidity',
                'light_lux',
                'pir_status',
                'event',
                'created_at',
            ]);

            $plantIdsStr = implode('; ', $experiment->plants->map(fn($p) => "CH{$p->pivot->channel}:{$p->id}")->toArray());
            $plantSpeciesStr = implode('; ', $experiment->plants->map(fn($p) => "CH{$p->pivot->channel}:{$p->species}")->toArray());

            $this->sensorLogsFor($experiment)
                ->chunk(1000, function ($logs) use ($handle, $experiment, $plantIdsStr, $plantSpeciesStr) {
                    foreach ($logs as $log) {
                        fputcsv($handle, [
                            $experiment->id,
                            $experiment->name,
                            $experiment->effective_status,
                            optional($experiment->start_time)->toIso8601String(),
                            optional($experiment->end_time)->toIso8601String(),
                            $plantIdsStr ?: $experiment->plant?->id,
                            $plantSpeciesStr ?: $experiment->plant?->species,
                            $log->id,
                            optional($log->logged_at)->toIso8601String(),
                            optional($log->display_logged_at)->toIso8601String(),
                            $log->temperature,
                            $log->humidity,
                            $log->light_lux,
                            $log->pir_status ? 1 : 0,
                            $log->event,
                            optional($log->created_at)->toIso8601String(),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }


    public function storeEvent(Request $request, Experiment $experiment)
    {
        $stimulusKeys = array_keys(Experiment::allStimuli());

        $validated = $request->validate([
            'event_time' => [
                'required',
                'date',
                'after_or_equal:' . $experiment->start_time->format('Y-m-d H:i:s'),
                'before_or_equal:' . $experiment->end_time->format('Y-m-d H:i:s'),
            ],
            'event_type' => ['required', Rule::in(['stimulus', 'observation', 'sync_marker', 'note'])],
            'stimulus_type' => ['nullable', Rule::in($stimulusKeys)],
            'state' => ['nullable', Rule::in(['on', 'off'])],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['experiment_id'] = $experiment->id;
        $validated['created_by'] = auth()->id();

        ExperimentEvent::create($validated);

        return back()
            ->withFragment('experiment-events')
            ->with('success', 'Event eksperimen berhasil ditambahkan.');
    }

    public function destroyEvent(Experiment $experiment, ExperimentEvent $event)
    {
        abort_unless($event->experiment_id === $experiment->id, 404);

        $event->delete();

        return back()
            ->withFragment('experiment-events')
            ->with('success', 'Event eksperimen berhasil dihapus.');
    }

    public function label(Request $request, Experiment $experiment)
    {
        $request->validate([
            'log_ids'        => 'required|array|min:1',
            'log_ids.*'      => 'integer|exists:sensor_logs,id',
            'stimulus_state' => 'required|array|min:1',
        ]);

        // Build event string: "Panas On, Cahaya Off, ..."
        $allStimuli  = Experiment::allStimuli();
        $eventParts  = [];

        foreach ($experiment->stimuli as $key) {
            $label = $allStimuli[$key] ?? ucfirst($key);
            $state = ($request->input("stimulus_state.{$key}") === 'on') ? 'On' : 'Off';
            $eventParts[] = "{$label} {$state}";
        }

        $eventString = implode(', ', $eventParts);

        // Only update logs that belong to this experiment's time window
        SensorLog::whereIn('id', $request->log_ids)
            ->whereBetween('logged_at', [$experiment->start_time, $experiment->end_time])
            ->update(['event' => $eventString]);

        $count = count($request->log_ids);

        return back()
            ->withFragment('sensor-logs-table')
            ->with('success', "Label berhasil diterapkan ke {$count} data: \"{$eventString}\"");
    }

    private function sensorLogsFor(Experiment $experiment)
    {
        return SensorLog::whereBetween('logged_at', [
                $experiment->start_time,
                $experiment->end_time,
            ])
            ->orderBy('logged_at')
            ->orderBy('id');
    }

    private function sensorSummaryFor(Experiment $experiment): array
    {
        $stats = SensorLog::whereBetween('logged_at', [
                $experiment->start_time,
                $experiment->end_time,
            ])
            ->selectRaw('
                COUNT(*) as total,
                AVG(temperature) as avg_temperature,
                MIN(temperature) as min_temperature,
                MAX(temperature) as max_temperature,
                AVG(humidity) as avg_humidity,
                MIN(humidity) as min_humidity,
                MAX(humidity) as max_humidity,
                AVG(light_lux) as avg_light,
                MIN(light_lux) as min_light,
                MAX(light_lux) as max_light,
                SUM(CASE WHEN pir_status = TRUE THEN 1 ELSE 0 END) as motion_detected,
                COUNT(*) FILTER (WHERE temperature IS NULL) as missing_temperature,
                COUNT(*) FILTER (WHERE humidity IS NULL) as missing_humidity,
                COUNT(*) FILTER (WHERE light_lux IS NULL) as missing_light,
                COUNT(*) FILTER (WHERE pir_status IS NULL) as missing_pir
            ')
            ->first();

        return [
            'total' => (int) ($stats->total ?? 0),
            'avg_temperature' => $stats->avg_temperature !== null ? round((float) $stats->avg_temperature, 2) : null,
            'min_temperature' => $stats->min_temperature !== null ? round((float) $stats->min_temperature, 2) : null,
            'max_temperature' => $stats->max_temperature !== null ? round((float) $stats->max_temperature, 2) : null,
            'avg_humidity' => $stats->avg_humidity !== null ? round((float) $stats->avg_humidity, 2) : null,
            'min_humidity' => $stats->min_humidity !== null ? round((float) $stats->min_humidity, 2) : null,
            'max_humidity' => $stats->max_humidity !== null ? round((float) $stats->max_humidity, 2) : null,
            'avg_light' => $stats->avg_light !== null ? round((float) $stats->avg_light, 2) : null,
            'min_light' => $stats->min_light !== null ? round((float) $stats->min_light, 2) : null,
            'max_light' => $stats->max_light !== null ? round((float) $stats->max_light, 2) : null,
            'motion_detected' => (int) ($stats->motion_detected ?? 0),
            'missing_temperature' => (int) ($stats->missing_temperature ?? 0),
            'missing_humidity' => (int) ($stats->missing_humidity ?? 0),
            'missing_light' => (int) ($stats->missing_light ?? 0),
            'missing_pir' => (int) ($stats->missing_pir ?? 0),
        ];
    }


    private function qualitySummaryFor(Experiment $experiment): array
    {
        $summary = $this->sensorSummaryFor($experiment);
        $window = SensorLog::whereBetween('logged_at', [
                $experiment->start_time,
                $experiment->end_time,
            ])
            ->selectRaw('MIN(logged_at) as first_log, MAX(logged_at) as last_log')
            ->first();

        $durationSeconds = max(1, $experiment->start_time->diffInSeconds($experiment->end_time));
        $coveredSeconds = ($window->first_log && $window->last_log)
            ? max(0, strtotime($window->last_log) - strtotime($window->first_log))
            : 0;
        $coveragePercent = min(100, ($coveredSeconds / $durationSeconds) * 100);
        $missingTotal = $summary['missing_temperature']
            + $summary['missing_humidity']
            + $summary['missing_light']
            + $summary['missing_pir'];
        $total = max(1, $summary['total']);
        $fieldCount = 4;

        return [
            'total_logs' => $summary['total'],
            'missing_total' => $missingTotal,
            'missing_percent' => round(($missingTotal / ($total * $fieldCount)) * 100, 2),
            'coverage_percent' => round($coveragePercent, 2),
            'first_log' => $window->first_log,
            'last_log' => $window->last_log,
            'missing_temperature' => $summary['missing_temperature'],
            'missing_humidity' => $summary['missing_humidity'],
            'missing_light' => $summary['missing_light'],
            'missing_pir' => $summary['missing_pir'],
        ];
    }


    private function experimentEventExportRow(ExperimentEvent $event): array
    {
        return [
            'id' => $event->id,
            'event_time' => optional($event->event_time)->toIso8601String(),
            'event_type' => $event->event_type,
            'stimulus_type' => $event->stimulus_type,
            'state' => $event->state,
            'note' => $event->note,
            'created_by' => $event->created_by,
            'created_by_name' => $event->creator?->name,
            'created_at' => optional($event->created_at)->toIso8601String(),
        ];
    }

    private function sensorLogExportRow(SensorLog $log): array
    {
        return [
            'id' => $log->id,
            'logged_at_source' => optional($log->logged_at)->toIso8601String(),
            'logged_at_display' => optional($log->display_logged_at)->toIso8601String(),
            'temperature' => $log->temperature,
            'humidity' => $log->humidity,
            'light_lux' => $log->light_lux,
            'pir_status' => $log->pir_status,
            'event' => $log->event,
            'created_at' => optional($log->created_at)->toIso8601String(),
        ];
    }

    private function exportFilename(Experiment $experiment, string $extension): string
    {
        $name = Str::slug($experiment->name) ?: 'experiment';

        return "experiment-{$experiment->id}-{$name}.{$extension}";
    }

    public function restore($id)
    {
        $experiment = Experiment::onlyTrashed()->findOrFail($id);
        $experiment->restore();

        return redirect()->route('experiments.index')
            ->with('success', 'Eksperimen berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $experiment = Experiment::onlyTrashed()->findOrFail($id);
        $experiment->forceDelete();

        return redirect()->route('experiments.index', ['status' => 'trash'])
            ->with('success', 'Eksperimen berhasil dihapus secara permanen.');
    }

    public function compare(Request $request)
    {
        $experiments = Experiment::with('plants')->orderBy('start_time', 'desc')->get();
        $selectedIds = (array) $request->input('ids', []);

        return view('experiments.compare', compact('experiments', 'selectedIds'));
    }

    public function compareData(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:experiments,id',
        ]);

        $ids = $request->input('ids');
        $experiments = Experiment::with('plants')->whereIn('id', $ids)->get();

        $data = [];

        foreach ($experiments as $experiment) {
            $startTime = \Illuminate\Support\Carbon::parse($experiment->start_time);
            $endTime = \Illuminate\Support\Carbon::parse($experiment->end_time);
            $durationSeconds = (int) $startTime->diffInSeconds($endTime);

            $logs = SensorLog::whereBetween('logged_at', [
                    $experiment->start_time,
                    $experiment->end_time,
                ])
                ->orderBy('logged_at', 'asc')
                ->limit(1000)
                ->get();

            $formattedLogs = $logs->map(function ($log) use ($startTime) {
                $logTime = \Illuminate\Support\Carbon::parse($log->logged_at);
                return [
                    'elapsed_seconds' => (int) $startTime->diffInSeconds($logTime),
                    'temperature' => $log->temperature !== null ? (float) $log->temperature : null,
                    'humidity' => $log->humidity !== null ? (float) $log->humidity : null,
                    'light_lux' => $log->light_lux !== null ? (float) $log->light_lux : null,
                    'ch1_val' => $log->ch1_val !== null ? (float) $log->ch1_val : null,
                    'ch2_val' => $log->ch2_val !== null ? (float) $log->ch2_val : null,
                    'ch3_val' => $log->ch3_val !== null ? (float) $log->ch3_val : null,
                    'ch4_val' => $log->ch4_val !== null ? (float) $log->ch4_val : null,
                    'ch5_val' => $log->ch5_val !== null ? (float) $log->ch5_val : null,
                    'ch6_val' => $log->ch6_val !== null ? (float) $log->ch6_val : null,
                    'ch7_val' => $log->ch7_val !== null ? (float) $log->ch7_val : null,
                    'ch8_val' => $log->ch8_val !== null ? (float) $log->ch8_val : null,
                ];
            });

            $data[] = [
                'id' => $experiment->id,
                'name' => $experiment->name,
                'duration_seconds' => $durationSeconds,
                'plant_species' => $experiment->plants->pluck('species')->implode(', ') ?: 'Tanpa Tanaman',
                'logs' => $formattedLogs,
            ];
        }

        return response()->json([
            'experiments' => $data,
        ]);
    }
}
