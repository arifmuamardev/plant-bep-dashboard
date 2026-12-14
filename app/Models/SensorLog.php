<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class SensorLog extends Model
{
    use HasFactory;

    public const DEFAULT_CHART_HOURS = 24;
    public const MIN_CHART_HOURS = 1;
    public const MAX_CHART_HOURS = 720;
    public const DEFAULT_QUERY_LIMIT = 100;
    public const MIN_QUERY_LIMIT = 10;
    public const MAX_QUERY_LIMIT = 500;

    /**
     * The table associated with the model.
     */
    protected $table = 'sensor_logs';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'id';

    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = false;

    /**
     * Extra attributes returned in JSON responses.
     */
    protected $appends = [
        'display_logged_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'logged_at' => 'datetime',
        'temperature' => 'float',
        'humidity' => 'float',
        'light_lux' => 'float',
        'pir_status' => 'boolean',
        'created_at' => 'datetime',
        'ch1_val' => 'float',
        'ch2_val' => 'float',
        'ch3_val' => 'float',
        'ch4_val' => 'float',
        'ch5_val' => 'float',
        'ch6_val' => 'float',
        'ch7_val' => 'float',
        'ch8_val' => 'float',
    ];

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'logged_at',
        'temperature',
        'humidity',
        'light_lux',
        'pir_status',
        'event',
        'created_at',
        'ch1_val',
        'ch2_val',
        'ch3_val',
        'ch4_val',
        'ch5_val',
        'ch6_val',
        'ch7_val',
        'ch8_val',
    ];

    // ── Auto-Labeling Boot Hook ────────────────────────────────────────────────

    protected static function booted()
    {
        static::creating(function ($sensorLog) {
            if (empty($sensorLog->event)) {
                $sensorLog->event = self::calculateActiveEventString($sensorLog->logged_at);
            }
        });

        static::created(function ($sensorLog) {
            try {
                app(\App\Services\WeatherService::class)->logCurrentWeatherForActiveLocations();
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to trigger weather logger on SensorLog creation: " . $e->getMessage());
            }
        });
    }

    /**
     * Calculate the active stimulus event string for a given timestamp.
     *
     * Finds any running experiment at that moment, inspects its stimulus events
     * timeline, and builds a label like "Panas On, Cahaya Off".
     */
    public static function calculateActiveEventString($loggedAt, ?Experiment $experiment = null): ?string
    {
        if (!$loggedAt) {
            return null;
        }

        $loggedAt = Carbon::parse($loggedAt);

        // Find an active experiment covering this timestamp if not pre-loaded
        if ($experiment === null) {
            $experiment = Experiment::where('start_time', '<=', $loggedAt)
                ->where('end_time', '>=', $loggedAt)
                ->first();
        }

        if (!$experiment || empty($experiment->stimuli)) {
            return null;
        }

        return self::buildEventStringForExperiment($experiment, $loggedAt);
    }

    /**
     * Build the event label string for a specific experiment and timestamp.
     *
     * Iterates over the experiment's configured stimuli list and determines
     * each stimulus state based on the most recent ExperimentEvent before
     * the given timestamp.
     */
    public static function buildEventStringForExperiment(Experiment $experiment, Carbon $loggedAt): ?string
    {
        $allStimuli = Experiment::allStimuli();

        // Fetch all stimulus events for this experiment up to the given time in-memory if pre-loaded
        $events = $experiment->relationLoaded('events')
            ? $experiment->events
                ->filter(function($evt) use ($loggedAt) {
                    return $evt->event_type === 'stimulus' && 
                           Carbon::parse($evt->event_time)->lte($loggedAt);
                })
                ->sortByDesc('event_time')
            : ExperimentEvent::where('experiment_id', $experiment->id)
                ->where('event_type', 'stimulus')
                ->where('event_time', '<=', $loggedAt)
                ->orderBy('event_time', 'desc')
                ->get();

        $eventParts = [];

        foreach ($experiment->stimuli as $key) {
            $label = $allStimuli[$key] ?? ucfirst($key);

            // Find the most recent event for this stimulus type
            $latestEvent = $events->firstWhere('stimulus_type', $key);

            $state = ($latestEvent && $latestEvent->state === 'on') ? 'On' : 'Off';
            $eventParts[] = "{$label} {$state}";
        }

        return count($eventParts) > 0 ? implode(', ', $eventParts) : null;
    }

    /**
     * Re-label all sensor logs within an experiment's time window.
     *
     * Called automatically when ExperimentEvents are created, updated, or deleted
     * to keep sensor log labels in sync with the event timeline.
     */
    public static function autoLabelLogsForExperiment(Experiment $experiment): int
    {
        if (empty($experiment->stimuli)) {
            return 0;
        }

        $allStimuli = Experiment::allStimuli();

        // Fetch all stimulus events for this experiment, sorted chronologically
        $events = ExperimentEvent::where('experiment_id', $experiment->id)
            ->where('event_type', 'stimulus')
            ->orderBy('event_time', 'asc')
            ->get();

        // Fetch all sensor logs in the experiment's time window
        $logs = self::whereBetween('logged_at', [$experiment->start_time, $experiment->end_time])
            ->orderBy('logged_at', 'asc')
            ->get();

        $updated = 0;

        foreach ($logs as $log) {
            $logTime = $log->logged_at;
            $eventParts = [];

            foreach ($experiment->stimuli as $key) {
                $label = $allStimuli[$key] ?? ucfirst($key);

                // Find the most recent event for this stimulus at or before this log's timestamp
                $latestEvent = $events
                    ->where('stimulus_type', $key)
                    ->where('event_time', '<=', $logTime)
                    ->last();

                $state = ($latestEvent && $latestEvent->state === 'on') ? 'On' : 'Off';
                $eventParts[] = "{$label} {$state}";
            }

            $newLabel = implode(', ', $eventParts);

            if ($log->event !== $newLabel) {
                $log->event = $newLabel;
                $log->saveQuietly(); // saveQuietly to avoid re-triggering the creating hook
                $updated++;
            }
        }

        return $updated;
    }

    /**
     * Get latest sensor logs
     */
    public static function getLatest($limit = self::DEFAULT_QUERY_LIMIT)
    {
        $limit = self::normalizeLimit($limit);

        return self::orderBy('logged_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get today's statistics
     */
    public static function getTodayStats()
    {
        $today = self::databaseTimeFromDisplay(now(config('iot.display_timezone'))->startOfDay());

        return self::where('logged_at', '>=', $today)
            ->select([
                DB::raw('AVG(temperature) as avg_temperature'),
                DB::raw('AVG(humidity) as avg_humidity'),
                DB::raw('AVG(light_lux) as avg_light'),
                DB::raw('COUNT(*) as total_readings'),
                DB::raw('SUM(CASE WHEN pir_status = true THEN 1 ELSE 0 END) as motion_detected'),
            ])
            ->first();
    }

    /**
     * Get chart data for specific period
     */
    public static function getChartData($hours = self::DEFAULT_CHART_HOURS, $limit = self::DEFAULT_QUERY_LIMIT)
    {
        $hours = self::normalizeHours($hours);
        $limit = self::normalizeLimit($limit);

        $intervalMinutes = self::getDownsampleIntervalMinutes($hours);
        $now = now(config('iot.display_timezone'));
        $startTime = $now->copy()->subHours($hours);

        // If timeframe is 24h or less, run fresh query directly with no downsampling
        if ($hours <= 24) {
            return self::queryDownsampledData($startTime, $now, 0, $limit)
                ->reverse()
                ->values();
        }

        // Split timeframe:
        // 1. Historical Segment: from $startTime up to 24 hours ago, rounded down to nearest hour
        $historicalEndTime = $now->copy()->subHours(24);

        $roundedStart = $startTime->copy()->startOfHour();
        $roundedEnd = $historicalEndTime->copy()->startOfHour();

        // 2. Live Segment: from $roundedEnd to current exact time
        // Generate Cache Key for the historical segment
        $cacheKey = "sensor_logs_history_{$roundedStart->timestamp}_{$roundedEnd->timestamp}_{$intervalMinutes}";

        $historicalData = Cache::remember($cacheKey, 3600, function () use ($roundedStart, $roundedEnd, $intervalMinutes, $limit) {
            return self::queryDownsampledData($roundedStart, $roundedEnd, $intervalMinutes, $limit)->toBase();
        });

        // Query the live segment (fresh data)
        $liveData = self::queryDownsampledData($roundedEnd, $now, $intervalMinutes, $limit)->toBase();

        // Merge, sort chronologically, and limit
        $merged = $liveData->merge($historicalData)
            ->unique(fn($item) => $item->logged_at ? $item->logged_at->timestamp : null)
            ->sortByDesc('logged_at')
            ->take($limit)
            ->reverse()
            ->values();

        return $merged;
    }

    /**
     * Determine downsampling interval in minutes based on $hours
     */
    public static function getDownsampleIntervalMinutes(int $hours): int
    {
        if ($hours <= 24) {
            return 0; // Raw logs
        } elseif ($hours <= 72) {
            return 5; // 5-minute averages
        } elseif ($hours <= 168) {
            return 15; // 15-minute averages
        } else {
            return 60; // 60-minute averages (up to 30 days)
        }
    }

    /**
     * Query data with downsampling averages grouped by bucket interval
     */
    protected static function queryDownsampledData(\Carbon\Carbon $startTime, \Carbon\Carbon $endTime, int $intervalMinutes, int $limit)
    {
        $driver = DB::getDriverName();
        $seconds = $intervalMinutes * 60;

        $dbStartTime = self::databaseTimeFromDisplay($startTime);
        $dbEndTime = self::databaseTimeFromDisplay($endTime);

        $query = self::where('logged_at', '>=', $dbStartTime)
            ->where('logged_at', '<', $dbEndTime);

        if ($intervalMinutes <= 0) {
            // No downsampling (standard query)
            return $query->orderBy('logged_at', 'desc')
                ->limit($limit)
                ->get();
        }

        // Downsampling query based on DB driver
        if ($driver === 'pgsql') {
            $timeBucket = "to_timestamp(floor(extract(epoch from logged_at) / {$seconds}) * {$seconds})";
        } else {
            // Default to SQLite time grouping
            $timeBucket = "datetime(floor(strftime('%s', logged_at) / {$seconds}) * {$seconds}, 'unixepoch')";
        }

        return $query->select([
                DB::raw("{$timeBucket} as time_bucket"),
                DB::raw('AVG(temperature) as temperature'),
                DB::raw('AVG(humidity) as humidity'),
                DB::raw('AVG(light_lux) as light_lux'),
                DB::raw('MAX(CASE WHEN pir_status = true THEN 1 ELSE 0 END) as pir_status'),
                DB::raw('AVG(ch1_val) as ch1_val'),
                DB::raw('AVG(ch2_val) as ch2_val'),
                DB::raw('AVG(ch3_val) as ch3_val'),
                DB::raw('AVG(ch4_val) as ch4_val'),
                DB::raw('AVG(ch5_val) as ch5_val'),
                DB::raw('AVG(ch6_val) as ch6_val'),
                DB::raw('AVG(ch7_val) as ch7_val'),
                DB::raw('AVG(ch8_val) as ch8_val'),
                DB::raw('MIN(logged_at) as logged_at'),
            ])
            ->groupBy('time_bucket')
            ->orderBy('time_bucket', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($row) {
                // Ensure proper numeric casting
                $row->temperature = (float) $row->temperature;
                $row->humidity = (float) $row->humidity;
                $row->light_lux = (float) $row->light_lux;
                $row->pir_status = (bool) $row->pir_status;
                for ($ch = 1; $ch <= 8; $ch++) {
                    $col = "ch{$ch}_val";
                    $row->$col = $row->$col !== null ? (float) $row->$col : null;
                }
                return $row;
            });
    }

    public static function normalizeHours($hours): int
    {
        $hours = (int) $hours;

        if ($hours <= 0) {
            $hours = self::DEFAULT_CHART_HOURS;
        }

        return min(max($hours, self::MIN_CHART_HOURS), self::MAX_CHART_HOURS);
    }

    public static function normalizeLimit($limit): int
    {
        $limit = (int) $limit;

        if ($limit <= 0) {
            $limit = self::DEFAULT_QUERY_LIMIT;
        }

        return min(max($limit, self::MIN_QUERY_LIMIT), self::MAX_QUERY_LIMIT);
    }

    /**
     * Get latest reading
     */
    public static function getLatestReading()
    {
        return self::orderBy('logged_at', 'desc')->first();
    }

    /**
     * Timestamp converted from the device timezone to the dashboard timezone.
     */
    public function getDisplayLoggedAtAttribute(): ?Carbon
    {
        $raw = $this->getRawOriginal('logged_at') ?? $this->attributes['logged_at'] ?? null;

        if (!$raw) {
            return null;
        }

        return Carbon::parse($raw, config('iot.source_timezone'))
            ->setTimezone(config('iot.display_timezone'));
    }

    /**
     * Convert a dashboard/display time into the device timestamp stored in DB.
     */
    public static function databaseTimeFromDisplay(Carbon $time): string
    {
        return $time->copy()
            ->setTimezone(config('iot.source_timezone'))
            ->format('Y-m-d H:i:s');
    }

    /**
     * Generate simulated biosignal values for all 8 channels for a given timestamp.
     */
    public static function generateSimulatedChannels($loggedAt, ?Experiment $experiment = null): array
    {
        $loggedAt = \Illuminate\Support\Carbon::parse($loggedAt);
        $timestamp = $loggedAt->timestamp;
        
        if ($experiment === null) {
            $experiment = Experiment::where('start_time', '<=', $loggedAt)
                ->where('end_time', '>=', $loggedAt)
                ->first();
        }
            
        $channels = [];
        
        if ($experiment) {
            if (!$experiment->relationLoaded('plants')) {
                $experiment->load('plants');
            }
            $plantMap = $experiment->plants->pluck('pivot.channel')->toArray();
            
            // Check if stimulus events are active
            $eventLabel = self::calculateActiveEventString($loggedAt, $experiment);
            $stimulusActive = false;
            if ($eventLabel) {
                $stimulusActive = str_contains($eventLabel, 'On');
            }
            
            for ($ch = 1; $ch <= 8; $ch++) {
                if (in_array($ch, $plantMap)) {
                    // circadin rhythm + dynamic stimulus response + noise
                    $base = 1.8 + 0.4 * sin($timestamp / 3600);
                    $noise = rand(-50, 50) / 1000;
                    $val = $base + $noise;
                    
                    if ($stimulusActive) {
                        $val += 0.65 + rand(-10, 10) / 100;
                    }
                    
                    $channels["ch{$ch}_val"] = round(max(0.1, min(5.0, $val)), 3);
                } else {
                    $channels["ch{$ch}_val"] = round(0.02 + rand(0, 30) / 1000, 3);
                }
            }
        } else {
            for ($ch = 1; $ch <= 8; $ch++) {
                $channels["ch{$ch}_val"] = round(0.05 + rand(-20, 20) / 1000, 3);
            }
        }
        
        return $channels;
    }
}
