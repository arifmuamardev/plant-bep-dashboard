<?php

namespace App\Console\Commands;

use App\Models\Experiment;
use App\Models\SensorLog;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EvaluateSystem extends Command
{
    protected $signature = 'app:evaluate-system
        {--repetitions=10 : Number of response-time measurements per route}
        {--gap-threshold=300 : Sampling gap threshold in seconds}
        {--experiment-id= : Experiment ID used for the experiment traceability page}
        {--csv : Save results to storage/app/evaluation/system_evaluation.csv}
        {--extract-datasets : Save graph-ready and raw evaluation datasets to storage/app/evaluation/datasets}';

    protected $description = 'Generate system evaluation results for the IoT dashboard paper';

    public function handle(): int
    {
        $repetitions = max(1, min((int) $this->option('repetitions'), 100));
        $experiment = $this->resolveExperiment();

        $this->info('Data Completeness');
        $completenessRows = $this->dataCompletenessRows();
        $this->table(['Data quality item', 'Result', 'Interpretation'], $completenessRows);

        $this->newLine();
        $this->info('Data Freshness');
        $freshnessRows = $this->dataFreshnessRows();
        $this->table(['Metric', 'Result', 'Interpretation'], $freshnessRows);

        $this->newLine();
        $this->info('Sampling Interval Consistency');
        $samplingRows = $this->samplingIntervalRows((int) $this->option('gap-threshold'));
        $this->table(['Metric', 'Result', 'Interpretation'], $samplingRows);

        $this->newLine();
        $this->info('Data Validity / Range Check');
        $validityRows = $this->dataValidityRows();
        $this->table(['Validity item', 'Result', 'Interpretation'], $validityRows);

        $this->newLine();
        $this->info('Experiment Coverage');
        $coverageRows = $this->experimentCoverageRows();
        $this->table(['Experiment', 'Result', 'Interpretation'], $coverageRows);

        $this->newLine();
        $this->info('Database Query Performance');
        $queryRows = $this->queryPerformanceRows($repetitions, $experiment);
        $this->table(['Query', 'Mean', 'Min', 'Max', 'Purpose'], $queryRows);

        $this->newLine();
        $this->info('Response-Time Evaluation');
        $responseRows = $this->responseTimeRows($repetitions, $experiment);
        $this->table(['Page / endpoint', 'Mean response time', 'Min', 'Max', 'Status', 'Purpose'], $responseRows);

        if ($this->option('csv')) {
            $path = $this->writeCsv($completenessRows, $freshnessRows, $samplingRows, $validityRows, $coverageRows, $queryRows, $responseRows);
            $this->newLine();
            $this->info("CSV saved to storage/app/{$path}");
        }

        if ($this->option('extract-datasets')) {
            $paths = $this->writeDatasets($responseRows, $queryRows, (int) $this->option('gap-threshold'));
            $this->newLine();
            $this->info('Dataset CSV files saved:');
            foreach ($paths as $path) {
                $this->line("storage/app/{$path}");
            }
        }

        $this->newLine();
        $this->line('Suggested paper title: Table IV. Data Completeness and Response-Time Evaluation');
        $this->line("Response-time repetitions per route: {$repetitions}");

        return Command::SUCCESS;
    }

    private function dataCompletenessRows(): array
    {
        $totalRows = DB::table('sensor_logs')->count();

        $missing = DB::table('sensor_logs')
            ->selectRaw('
                COUNT(*) FILTER (WHERE logged_at IS NULL) AS missing_timestamp,
                COUNT(*) FILTER (WHERE temperature IS NULL) AS missing_temperature,
                COUNT(*) FILTER (WHERE humidity IS NULL) AS missing_humidity,
                COUNT(*) FILTER (WHERE light_lux IS NULL) AS missing_light,
                COUNT(*) FILTER (WHERE pir_status IS NULL) AS missing_pir
            ')
            ->first();

        $duplicateTimestampGroups = DB::query()
            ->fromSub(function ($query) {
                $query->from('sensor_logs')
                    ->select('logged_at')
                    ->whereNotNull('logged_at')
                    ->groupBy('logged_at')
                    ->havingRaw('COUNT(*) > 1');
            }, 'duplicated')
            ->count();

        return [
            ['Total sensor logs', number_format($totalRows), 'Available contextual sensor records'],
            ['Missing timestamp', number_format((int) $missing->missing_timestamp), $this->missingInterpretation((int) $missing->missing_timestamp, $totalRows, 'Timestamp')],
            ['Missing temperature', number_format((int) $missing->missing_temperature), $this->missingInterpretation((int) $missing->missing_temperature, $totalRows, 'Temperature')],
            ['Missing humidity', number_format((int) $missing->missing_humidity), $this->missingInterpretation((int) $missing->missing_humidity, $totalRows, 'Humidity')],
            ['Missing light value', number_format((int) $missing->missing_light), $this->missingInterpretation((int) $missing->missing_light, $totalRows, 'Light')],
            ['Missing PIR status', number_format((int) $missing->missing_pir), $this->missingInterpretation((int) $missing->missing_pir, $totalRows, 'PIR')],
            ['Duplicate timestamp groups', number_format($duplicateTimestampGroups), 'Needs interpretation based on logging interval and timestamp precision'],
        ];
    }

    private function dataFreshnessRows(): array
    {
        $latest = DB::table('sensor_logs')->max('logged_at');
        $oldest = DB::table('sensor_logs')->min('logged_at');

        if (! $latest) {
            return [
                ['Latest sensor timestamp', 'N/A', 'No timestamped sensor records were found'],
            ];
        }

        $oldestDisplay = $this->displayTimestamp($oldest);
        $latestDisplay = $this->displayTimestamp($latest);
        $latestAgeSeconds = \Illuminate\Support\Carbon::parse($latest, config('iot.source_timezone'))
            ->diffInSeconds(now(config('iot.source_timezone')), true);

        return [
            ['Oldest sensor timestamp', $oldestDisplay, 'Beginning of available contextual data in display timezone'],
            ['Latest sensor timestamp', $latestDisplay, 'Most recent contextual data available to the dashboard in display timezone'],
            ['Latest data age', $this->formatDuration((float) $latestAgeSeconds), 'Lower value indicates fresher monitoring data'],
        ];
    }

    private function samplingIntervalRows(int $gapThreshold): array
    {
        $stats = DB::query()
            ->fromSub(function ($query) {
                $query->fromSub(function ($innerQuery) {
                    $innerQuery->from('sensor_logs')
                        ->selectRaw('logged_at, LAG(logged_at) OVER (ORDER BY logged_at) AS previous_logged_at')
                        ->whereNotNull('logged_at');
                }, 'ordered_logs')
                    ->selectRaw('EXTRACT(EPOCH FROM (logged_at - previous_logged_at)) AS gap_seconds')
                    ->whereNotNull('previous_logged_at');
            }, 'gaps')
            ->selectRaw('
                COUNT(*) AS interval_count,
                AVG(gap_seconds) AS mean_gap,
                MIN(gap_seconds) AS min_gap,
                MAX(gap_seconds) AS max_gap,
                SUM(CASE WHEN gap_seconds > ? THEN 1 ELSE 0 END) AS long_gap_count
            ', [$gapThreshold])
            ->first();

        if (! $stats || (int) $stats->interval_count === 0) {
            return [
                ['Measured intervals', '0', 'Not enough timestamped records to calculate sampling interval'],
            ];
        }

        return [
            ['Measured intervals', number_format((int) $stats->interval_count), 'Number of gaps between consecutive timestamped records'],
            ['Mean sampling interval', $this->formatDuration((float) $stats->mean_gap), 'Average interval between consecutive sensor logs'],
            ['Minimum sampling interval', $this->formatDuration((float) $stats->min_gap), 'Shortest observed interval'],
            ['Maximum sampling interval', $this->formatDuration((float) $stats->max_gap), 'Longest observed interval'],
            ["Gaps > {$gapThreshold} seconds", number_format((int) $stats->long_gap_count), 'Potential interruptions or irregular logging periods'],
        ];
    }

    private function dataValidityRows(): array
    {
        $totalRows = DB::table('sensor_logs')->count();
        $invalid = DB::table('sensor_logs')
            ->selectRaw('
                COUNT(*) FILTER (WHERE temperature IS NOT NULL AND (temperature < 0 OR temperature > 60)) AS invalid_temperature,
                COUNT(*) FILTER (WHERE humidity IS NOT NULL AND (humidity < 0 OR humidity > 100)) AS invalid_humidity,
                COUNT(*) FILTER (WHERE light_lux IS NOT NULL AND light_lux < 0) AS invalid_light,
                COUNT(*) FILTER (WHERE pir_status IS NULL) AS invalid_pir
            ')
            ->first();

        return [
            ['Temperature outside 0-60 C', number_format((int) $invalid->invalid_temperature), $this->invalidInterpretation((int) $invalid->invalid_temperature, $totalRows)],
            ['Humidity outside 0-100%', number_format((int) $invalid->invalid_humidity), $this->invalidInterpretation((int) $invalid->invalid_humidity, $totalRows)],
            ['Negative light value', number_format((int) $invalid->invalid_light), $this->invalidInterpretation((int) $invalid->invalid_light, $totalRows)],
            ['Invalid PIR status', number_format((int) $invalid->invalid_pir), $this->invalidInterpretation((int) $invalid->invalid_pir, $totalRows)],
        ];
    }

    private function experimentCoverageRows(): array
    {
        $experiments = Experiment::query()
            ->orderBy('id')
            ->get();

        if ($experiments->isEmpty()) {
            return [
                ['N/A', 'No experiments', 'Experiment coverage cannot be calculated without experiment records'],
            ];
        }

        return $experiments->map(function (Experiment $experiment) {
            $stats = DB::table('sensor_logs')
                ->whereBetween('logged_at', [$experiment->start_time, $experiment->end_time])
                ->selectRaw('COUNT(*) AS records, MIN(logged_at) AS first_log, MAX(logged_at) AS last_log')
                ->first();

            $durationSeconds = max(1, $experiment->start_time->diffInSeconds($experiment->end_time));
            $coveredSeconds = ($stats->first_log && $stats->last_log)
                ? max(0, strtotime($stats->last_log) - strtotime($stats->first_log))
                : 0;
            $coverage = min(100, ($coveredSeconds / $durationSeconds) * 100);

            return [
                "#{$experiment->id} {$experiment->name}",
                number_format((int) $stats->records) . ' logs; ' . number_format($coverage, 2) . '% time-window span',
                $stats->records > 0
                    ? "Sensor context exists from {$stats->first_log} to {$stats->last_log}"
                    : 'No sensor logs found inside the experiment time window',
            ];
        })->all();
    }

    private function queryPerformanceRows(int $repetitions, ?Experiment $experiment): array
    {
        $queries = [
            ['Latest sensor logs', fn () => DB::table('sensor_logs')->orderByDesc('logged_at')->limit(100)->get(), 'Dashboard latest readings'],
            ['Daily statistics', fn () => DB::table('sensor_logs')
                ->where('logged_at', '>=', SensorLog::databaseTimeFromDisplay(now(config('iot.display_timezone'))->startOfDay()))
                ->selectRaw('AVG(temperature), AVG(humidity), AVG(light_lux), COUNT(*)')
                ->first(), 'Dashboard summary cards'],
            ['Chart data', fn () => DB::table('sensor_logs')
                ->where('logged_at', '>=', SensorLog::databaseTimeFromDisplay(now(config('iot.display_timezone'))->subHours(24)))
                ->orderByDesc('logged_at')
                ->limit(100)
                ->get(), 'Dashboard chart refresh'],
        ];

        if ($experiment) {
            $queries[] = [
                'Experiment-window logs',
                fn () => DB::table('sensor_logs')
                    ->whereBetween('logged_at', [$experiment->start_time, $experiment->end_time])
                    ->orderBy('logged_at')
                    ->limit(1000)
                    ->get(),
                'Experiment traceability view',
            ];
        }

        return array_map(function (array $query) use ($repetitions) {
            [$name, $callback, $purpose] = $query;
            $durations = [];

            for ($i = 0; $i < $repetitions; $i++) {
                $startedAt = hrtime(true);
                $callback();
                $durations[] = (hrtime(true) - $startedAt) / 1_000_000;
            }

            return [
                $name,
                $this->formatMilliseconds(array_sum($durations) / count($durations)),
                $this->formatMilliseconds(min($durations)),
                $this->formatMilliseconds(max($durations)),
                $purpose,
            ];
        }, $queries);
    }

    private function responseTimeRows(int $repetitions, ?Experiment $experiment): array
    {
        $experimentPath = $experiment ? "/experiments/{$experiment->id}" : null;
        $routes = array_filter([
            ['/dashboard', 'Dashboard page load'],
            ['/api/dashboard/stats', 'Statistics refresh'],
            ['/api/dashboard/chart-data', 'Chart refresh'],
            $experimentPath ? [$experimentPath, 'Experiment traceability page'] : null,
        ]);

        $user = User::query()->first();

        if (! $user) {
            return array_map(
                fn (array $route) => [$route[0], 'N/A', 'N/A', 'N/A', 'No user', $route[1]],
                $routes
            );
        }

        Auth::login($user);

        return array_map(function (array $route) use ($repetitions) {
            [$path, $purpose] = $route;
            $durations = [];
            $statuses = [];

            for ($i = 0; $i < $repetitions; $i++) {
                $startedAt = hrtime(true);
                $response = $this->dispatchRequest($path);
                $durations[] = (hrtime(true) - $startedAt) / 1_000_000;
                $statuses[] = $response->getStatusCode();
            }

            return [
                $path,
                $this->formatMilliseconds(array_sum($durations) / count($durations)),
                $this->formatMilliseconds(min($durations)),
                $this->formatMilliseconds(max($durations)),
                implode('/', array_values(array_unique($statuses))),
                $purpose,
            ];
        }, $routes);
    }

    private function dispatchRequest(string $path)
    {
        $kernel = app(Kernel::class);
        $request = Request::create($path, 'GET');
        $request->setLaravelSession(app('session')->driver());

        $response = $kernel->handle($request);
        $kernel->terminate($request, $response);

        return $response;
    }

    private function resolveExperiment(): ?Experiment
    {
        $experimentId = $this->option('experiment-id');

        if ($experimentId) {
            return Experiment::query()->find($experimentId);
        }

        return Experiment::query()->orderBy('id')->first();
    }

    private function formatMilliseconds(float $value): string
    {
        return number_format($value, 2) . ' ms';
    }

    private function formatDuration(float $seconds): string
    {
        if ($seconds < 1) {
            return number_format($seconds * 1000, 2) . ' ms';
        }

        if ($seconds < 60) {
            return number_format($seconds, 2) . ' s';
        }

        if ($seconds < 3600) {
            return number_format($seconds / 60, 2) . ' min';
        }

        if ($seconds < 86400) {
            return number_format($seconds / 3600, 2) . ' h';
        }

        return number_format($seconds / 86400, 2) . ' days';
    }

    private function missingInterpretation(int $missing, int $totalRows, string $label): string
    {
        if ($missing === 0) {
            return "{$label} field is complete";
        }

        $percentage = $totalRows > 0 ? ($missing / $totalRows) * 100 : 0;

        return sprintf(
            '%s field has %s missing values (%.2f%%); requires cleaning or explanation',
            $label,
            number_format($missing),
            $percentage
        );
    }

    private function invalidInterpretation(int $invalid, int $totalRows): string
    {
        if ($invalid === 0) {
            return 'No out-of-range values detected';
        }

        $percentage = $totalRows > 0 ? ($invalid / $totalRows) * 100 : 0;

        return sprintf(
            '%s out-of-range values (%.2f%%); requires cleaning or domain explanation',
            number_format($invalid),
            $percentage
        );
    }

    private function writeCsv(
        array $completenessRows,
        array $freshnessRows,
        array $samplingRows,
        array $validityRows,
        array $coverageRows,
        array $queryRows,
        array $responseRows
    ): string
    {
        $path = 'evaluation/system_evaluation.csv';
        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, ['Section', 'Metric', 'Result', 'Interpretation / Purpose', 'Mean', 'Min', 'Max', 'Status']);

        foreach ($completenessRows as $row) {
            fputcsv($handle, ['Data completeness', $row[0], $row[1], $row[2], '', '', '', '']);
        }

        foreach ($freshnessRows as $row) {
            fputcsv($handle, ['Data freshness', $row[0], $row[1], $row[2], '', '', '', '']);
        }

        foreach ($samplingRows as $row) {
            fputcsv($handle, ['Sampling interval consistency', $row[0], $row[1], $row[2], '', '', '', '']);
        }

        foreach ($validityRows as $row) {
            fputcsv($handle, ['Data validity', $row[0], $row[1], $row[2], '', '', '', '']);
        }

        foreach ($coverageRows as $row) {
            fputcsv($handle, ['Experiment coverage', $row[0], $row[1], $row[2], '', '', '', '']);
        }

        foreach ($queryRows as $row) {
            fputcsv($handle, ['Database query performance', $row[0], '', $row[4], $row[1], $row[2], $row[3], '']);
        }

        foreach ($responseRows as $row) {
            fputcsv($handle, ['Response time', $row[0], '', $row[5], $row[1], $row[2], $row[3], $row[4]]);
        }

        rewind($handle);
        Storage::put($path, stream_get_contents($handle));
        fclose($handle);

        return $path;
    }

    private function writeDatasets(array $responseRows, array $queryRows, int $gapThreshold): array
    {
        $paths = [];
        $totalRows = DB::table('sensor_logs')->count();
        $basePath = 'evaluation/datasets';

        $missing = DB::table('sensor_logs')
            ->selectRaw('
                COUNT(*) FILTER (WHERE logged_at IS NULL) AS timestamp,
                COUNT(*) FILTER (WHERE temperature IS NULL) AS temperature,
                COUNT(*) FILTER (WHERE humidity IS NULL) AS humidity,
                COUNT(*) FILTER (WHERE light_lux IS NULL) AS light_lux,
                COUNT(*) FILTER (WHERE pir_status IS NULL) AS pir_status
            ')
            ->first();

        $paths[] = $this->writeRows("{$basePath}/missing_values_by_field.csv", [
            ['field', 'missing_records', 'total_records', 'missing_percent'],
            ...collect([
                'timestamp' => $missing->timestamp,
                'temperature' => $missing->temperature,
                'humidity' => $missing->humidity,
                'light_lux' => $missing->light_lux,
                'pir_status' => $missing->pir_status,
            ])->map(fn ($count, $field) => [$field, (int) $count, $totalRows, $this->percentage((int) $count, $totalRows)])->values()->all(),
        ]);

        $invalid = DB::table('sensor_logs')
            ->selectRaw('
                COUNT(*) FILTER (WHERE temperature IS NOT NULL AND (temperature < 0 OR temperature > 60)) AS invalid_temperature,
                COUNT(*) FILTER (WHERE humidity IS NOT NULL AND (humidity < 0 OR humidity > 100)) AS invalid_humidity,
                COUNT(*) FILTER (WHERE light_lux IS NOT NULL AND light_lux < 0) AS invalid_light,
                COUNT(*) FILTER (WHERE pir_status IS NULL) AS invalid_pir
            ')
            ->first();

        $paths[] = $this->writeRows("{$basePath}/data_validity_by_issue.csv", [
            ['issue', 'invalid_records', 'total_records', 'invalid_percent'],
            ['temperature_outside_0_60_c', (int) $invalid->invalid_temperature, $totalRows, $this->percentage((int) $invalid->invalid_temperature, $totalRows)],
            ['humidity_outside_0_100_percent', (int) $invalid->invalid_humidity, $totalRows, $this->percentage((int) $invalid->invalid_humidity, $totalRows)],
            ['negative_light_value', (int) $invalid->invalid_light, $totalRows, $this->percentage((int) $invalid->invalid_light, $totalRows)],
            ['invalid_pir_status', (int) $invalid->invalid_pir, $totalRows, $this->percentage((int) $invalid->invalid_pir, $totalRows)],
        ]);

        $freshness = DB::table('sensor_logs')
            ->selectRaw('MIN(logged_at) AS oldest_logged_at, MAX(logged_at) AS latest_logged_at')
            ->first();

        $latestAgeSeconds = $freshness->latest_logged_at
            ? \Illuminate\Support\Carbon::parse($freshness->latest_logged_at, config('iot.source_timezone'))
                ->diffInSeconds(now(config('iot.source_timezone')), true)
            : null;

        $paths[] = $this->writeRows("{$basePath}/data_freshness.csv", [
            ['metric', 'value', 'unit'],
            ['source_timezone', config('iot.source_timezone'), 'timezone'],
            ['display_timezone', config('iot.display_timezone'), 'timezone'],
            ['oldest_logged_at_source', $freshness->oldest_logged_at, 'timestamp'],
            ['latest_logged_at_source', $freshness->latest_logged_at, 'timestamp'],
            ['oldest_logged_at_display', $this->displayTimestamp($freshness->oldest_logged_at), 'timestamp'],
            ['latest_logged_at_display', $this->displayTimestamp($freshness->latest_logged_at), 'timestamp'],
            ['latest_age_seconds', $latestAgeSeconds !== null ? round((float) $latestAgeSeconds, 2) : null, 'seconds'],
        ]);

        $sampling = DB::query()
            ->fromSub(function ($query) {
                $query->fromSub(function ($innerQuery) {
                    $innerQuery->from('sensor_logs')
                        ->selectRaw('logged_at, LAG(logged_at) OVER (ORDER BY logged_at) AS previous_logged_at')
                        ->whereNotNull('logged_at');
                }, 'ordered_logs')
                    ->selectRaw('EXTRACT(EPOCH FROM (logged_at - previous_logged_at)) AS gap_seconds')
                    ->whereNotNull('previous_logged_at');
            }, 'gaps')
            ->selectRaw('
                COUNT(*) AS interval_count,
                AVG(gap_seconds) AS mean_gap_seconds,
                MIN(gap_seconds) AS min_gap_seconds,
                MAX(gap_seconds) AS max_gap_seconds,
                SUM(CASE WHEN gap_seconds > ? THEN 1 ELSE 0 END) AS long_gap_count
            ', [$gapThreshold])
            ->first();

        $paths[] = $this->writeRows("{$basePath}/sampling_interval_summary.csv", [
            ['metric', 'value', 'unit'],
            ['interval_count', (int) $sampling->interval_count, 'count'],
            ['mean_gap_seconds', round((float) $sampling->mean_gap_seconds, 2), 'seconds'],
            ['min_gap_seconds', round((float) $sampling->min_gap_seconds, 2), 'seconds'],
            ['max_gap_seconds', round((float) $sampling->max_gap_seconds, 2), 'seconds'],
            ["gaps_over_{$gapThreshold}_seconds", (int) $sampling->long_gap_count, 'count'],
        ]);

        $experimentRows = [['experiment_id', 'experiment_name', 'start_time', 'end_time', 'sensor_log_count', 'first_log', 'last_log', 'duration_seconds', 'covered_seconds', 'coverage_percent']];
        Experiment::query()->orderBy('id')->get()->each(function (Experiment $experiment) use (&$experimentRows) {
            $stats = DB::table('sensor_logs')
                ->whereBetween('logged_at', [$experiment->start_time, $experiment->end_time])
                ->selectRaw('COUNT(*) AS records, MIN(logged_at) AS first_log, MAX(logged_at) AS last_log')
                ->first();

            $durationSeconds = max(1, $experiment->start_time->diffInSeconds($experiment->end_time));
            $coveredSeconds = ($stats->first_log && $stats->last_log)
                ? max(0, strtotime($stats->last_log) - strtotime($stats->first_log))
                : 0;

            $experimentRows[] = [
                $experiment->id,
                $experiment->name,
                $experiment->start_time,
                $experiment->end_time,
                (int) $stats->records,
                $stats->first_log,
                $stats->last_log,
                $durationSeconds,
                $coveredSeconds,
                round(min(100, ($coveredSeconds / $durationSeconds) * 100), 2),
            ];
        });
        $paths[] = $this->writeRows("{$basePath}/experiment_coverage.csv", $experimentRows);

        $paths[] = $this->writeRows("{$basePath}/response_time_by_endpoint.csv", [
            ['endpoint', 'mean_ms', 'min_ms', 'max_ms', 'status', 'purpose'],
            ...array_map(fn ($row) => [$row[0], $this->millisecondsToFloat($row[1]), $this->millisecondsToFloat($row[2]), $this->millisecondsToFloat($row[3]), $row[4], $row[5]], $responseRows),
        ]);

        $paths[] = $this->writeRows("{$basePath}/database_query_performance.csv", [
            ['query', 'mean_ms', 'min_ms', 'max_ms', 'purpose'],
            ...array_map(fn ($row) => [$row[0], $this->millisecondsToFloat($row[1]), $this->millisecondsToFloat($row[2]), $this->millisecondsToFloat($row[3]), $row[4]], $queryRows),
        ]);

        $sensorPath = "{$basePath}/sensor_logs_evaluation_extract.csv";
        $sensorHandle = fopen('php://temp', 'r+');
        fputcsv($sensorHandle, ['id', 'logged_at', 'temperature', 'humidity', 'light_lux', 'pir_status', 'event', 'created_at']);
        DB::table('sensor_logs')
            ->select(['id', 'logged_at', 'temperature', 'humidity', 'light_lux', 'pir_status', 'event', 'created_at'])
            ->orderBy('logged_at')
            ->chunk(1000, function ($logs) use ($sensorHandle) {
                foreach ($logs as $log) {
                    fputcsv($sensorHandle, [
                        $log->id,
                        $log->logged_at,
                        $log->temperature,
                        $log->humidity,
                        $log->light_lux,
                        $log->pir_status,
                        $log->event,
                        $log->created_at,
                    ]);
                }
            });
        rewind($sensorHandle);
        Storage::put($sensorPath, stream_get_contents($sensorHandle));
        fclose($sensorHandle);
        $paths[] = $sensorPath;

        return $paths;
    }

    private function writeRows(string $path, array $rows): string
    {
        $handle = fopen('php://temp', 'r+');

        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }

        rewind($handle);
        Storage::put($path, stream_get_contents($handle));
        fclose($handle);

        return $path;
    }

    private function millisecondsToFloat(string $value): float
    {
        return (float) str_replace([',', ' ms'], '', $value);
    }

    private function percentage(int $count, int $total): float
    {
        return $total > 0 ? round(($count / $total) * 100, 2) : 0.0;
    }


    private function displayTimestamp(?string $timestamp): ?string
    {
        if (! $timestamp) {
            return null;
        }

        return \Illuminate\Support\Carbon::parse($timestamp, config('iot.source_timezone'))
            ->setTimezone(config('iot.display_timezone'))
            ->format('Y-m-d H:i:s T');
    }
}
