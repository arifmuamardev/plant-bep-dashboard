<?php

namespace App\Http\Controllers;

use App\Models\SensorLog;
use App\Services\AlertEngine;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show dashboard
     */
    public function index()
    {
        // Run alert checker
        AlertEngine::checkNewLogs();

        // Get today's statistics
        $stats = SensorLog::getTodayStats();

        // Get latest 100 readings for table
        $latestReadings = SensorLog::getLatest(100);

        // Get chart data (last 24 hours, max 100 points)
        $chartData = SensorLog::getChartData(24, 100);

        return view('dashboard.index', compact('stats', 'latestReadings', 'chartData'));
    }

    /**
     * Get latest sensor data (API endpoint for real-time updates)
     */
    public function getLatestData()
    {
        AlertEngine::checkNewLogs();

        $latestReading = SensorLog::getLatestReading();

        if (!$latestReading) {
            return response()->json([
                'success' => false,
                'message' => 'No data available',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $latestReading,
        ]);
    }

    /**
     * Get statistics (API endpoint)
     */
    public function getStats()
    {
        AlertEngine::checkNewLogs();

        $stats = SensorLog::getTodayStats();

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Get chart data (API endpoint)
     */
    public function getChartData(Request $request)
    {
        AlertEngine::checkNewLogs();

        $hours = SensorLog::normalizeHours($request->input('hours', SensorLog::DEFAULT_CHART_HOURS));
        $limit = SensorLog::normalizeLimit($request->input('limit', SensorLog::DEFAULT_QUERY_LIMIT));

        $chartData = SensorLog::getChartData($hours, $limit);

        return response()->json([
            'success' => true,
            'meta' => [
                'hours' => $hours,
                'limit' => $limit,
            ],
            'data' => $chartData,
        ]);
    }
}
