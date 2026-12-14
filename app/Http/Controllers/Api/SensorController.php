<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SensorLog;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    /**
     * Get latest sensor readings
     */
    public function latest(Request $request)
    {
        $limit = SensorLog::normalizeLimit($request->input('limit', SensorLog::DEFAULT_QUERY_LIMIT));
        $data = SensorLog::getLatest($limit);

        return response()->json([
            'success' => true,
            'count' => $data->count(),
            'meta' => [
                'limit' => $limit,
            ],
            'data' => $data,
        ]);
    }

    /**
     * Get today's statistics
     */
    public function stats()
    {
        $stats = SensorLog::getTodayStats();

        return response()->json([
            'success' => true,
            'data' => [
                'avg_temperature' => round($stats->avg_temperature ?? 0, 2),
                'avg_humidity' => round($stats->avg_humidity ?? 0, 2),
                'avg_light' => round($stats->avg_light ?? 0, 2),
                'total_readings' => $stats->total_readings ?? 0,
                'motion_detected' => $stats->motion_detected ?? 0,
            ],
        ]);
    }

    /**
     * Get chart data
     */
    public function chartData(Request $request)
    {
        $hours = SensorLog::normalizeHours($request->input('hours', SensorLog::DEFAULT_CHART_HOURS));
        $limit = SensorLog::normalizeLimit($request->input('limit', SensorLog::DEFAULT_QUERY_LIMIT));

        $data = SensorLog::getChartData($hours, $limit);

        return response()->json([
            'success' => true,
            'count' => $data->count(),
            'meta' => [
                'hours' => $hours,
                'limit' => $limit,
            ],
            'data' => $data,
        ]);
    }

    /**
     * Get single latest reading
     */
    public function latestReading()
    {
        $reading = SensorLog::getLatestReading();

        if (!$reading) {
            return response()->json([
                'success' => false,
                'message' => 'No data available',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $reading,
        ]);
    }
}
