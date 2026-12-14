<?php

use App\Http\Controllers\Api\SensorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Sensor Data Endpoints
    Route::prefix('sensor')->group(function () {
        Route::get('/latest', [SensorController::class, 'latest']);
        Route::get('/latest-reading', [SensorController::class, 'latestReading']);
        Route::get('/stats', [SensorController::class, 'stats']);
        Route::get('/chart-data', [SensorController::class, 'chartData']);
    });
});
