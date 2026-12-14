<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard jika sudah login, atau ke login jika belum
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Language Switcher
Route::get('/language/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])
    ->name('language.switch')
    ->middleware('auth');

// Protected Routes (Require Authentication)
Route::middleware(['auth'])->group(function () {
    // Dashboard - accessible by all authenticated users
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // AJAX endpoints for dashboard
    Route::get('/api/dashboard/latest', [DashboardController::class, 'getLatestData'])->name('dashboard.latest');
    Route::get('/api/dashboard/stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
    Route::get('/api/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');

    // Admin Only Routes
    Route::middleware(['role:admin'])->prefix('management')->name('management.')->group(function () {
        // User Management
        Route::resource('users', \App\Http\Controllers\Management\UserController::class);
        Route::post('users/{user}/toggle-active', [\App\Http\Controllers\Management\UserController::class, 'toggleActive'])
            ->name('users.toggle-active');

        // Role Management
        Route::get('roles', [\App\Http\Controllers\Management\RoleController::class, 'index'])
            ->name('roles.index');
        Route::get('roles/{role}/edit', [\App\Http\Controllers\Management\RoleController::class, 'edit'])
            ->name('roles.edit');
        Route::put('roles/{role}', [\App\Http\Controllers\Management\RoleController::class, 'update'])
            ->name('roles.update');

        // Sensor Simulator
        Route::get('simulator', [\App\Http\Controllers\Management\SimulatorController::class, 'index'])->name('simulator.index');
        Route::post('simulator/broadcast', [\App\Http\Controllers\Management\SimulatorController::class, 'broadcast'])->name('simulator.broadcast');
        Route::post('simulator/bulk', [\App\Http\Controllers\Management\SimulatorController::class, 'bulkSimulate'])->name('simulator.bulk');

        // Alert Rule Management
        Route::post('alert-rules/{id}/toggle', [\App\Http\Controllers\Management\AlertRuleController::class, 'toggleActive'])->name('alert-rules.toggle');
        Route::resource('alert-rules', \App\Http\Controllers\Management\AlertRuleController::class);
    });

    // Plant Management - accessible by all authenticated users
    Route::post('plants/{id}/restore', [\App\Http\Controllers\Management\PlantController::class, 'restore'])->name('plants.restore');
    Route::delete('plants/{id}/force-delete', [\App\Http\Controllers\Management\PlantController::class, 'forceDelete'])->name('plants.force-delete');
    Route::resource('plants', \App\Http\Controllers\Management\PlantController::class);

    // Location Management - accessible by all authenticated users
    Route::post('locations/{id}/restore', [\App\Http\Controllers\Management\LocationController::class, 'restore'])->name('locations.restore');
    Route::delete('locations/{id}/force-delete', [\App\Http\Controllers\Management\LocationController::class, 'forceDelete'])->name('locations.force-delete');
    Route::resource('locations', \App\Http\Controllers\Management\LocationController::class);

    // Experiment Management
    Route::post('experiments/{id}/restore', [\App\Http\Controllers\ExperimentController::class, 'restore'])->name('experiments.restore');
    Route::delete('experiments/{id}/force-delete', [\App\Http\Controllers\ExperimentController::class, 'forceDelete'])->name('experiments.force-delete');
    Route::get('experiments/compare', [\App\Http\Controllers\ExperimentController::class, 'compare'])
        ->name('experiments.compare');
    Route::get('api/experiments/compare-data', [\App\Http\Controllers\ExperimentController::class, 'compareData'])
        ->name('api.experiments.compare-data');
    Route::post('api/copilot/chat', [\App\Http\Controllers\CopilotController::class, 'chat'])
        ->name('api.copilot.chat');
    Route::get('experiments/{experiment}/ai-report', [\App\Http\Controllers\CopilotController::class, 'downloadReport'])
        ->name('experiments.ai-report');
    Route::get('experiments/{experiment}/export/csv', [\App\Http\Controllers\ExperimentController::class, 'exportCsv'])
        ->name('experiments.export.csv');
    Route::get('experiments/{experiment}/export/json', [\App\Http\Controllers\ExperimentController::class, 'exportJson'])
        ->name('experiments.export.json');
    Route::resource('experiments', \App\Http\Controllers\ExperimentController::class);
    Route::post('experiments/{experiment}/events', [\App\Http\Controllers\ExperimentController::class, 'storeEvent'])
        ->name('experiments.events.store');
    Route::delete('experiments/{experiment}/events/{event}', [\App\Http\Controllers\ExperimentController::class, 'destroyEvent'])
        ->name('experiments.events.destroy');
    Route::post('experiments/{experiment}/label', [\App\Http\Controllers\ExperimentController::class, 'label'])
        ->name('experiments.label');

    // Alerts History & Read Management (accessible by all authenticated users)
    Route::get('alerts', [\App\Http\Controllers\AlertController::class, 'index'])->name('alerts.index');
    Route::post('alerts/mark-all-read', [\App\Http\Controllers\AlertController::class, 'markAllAsRead'])->name('alerts.mark-all-read');
    Route::post('alerts/{alert}/mark-read', [\App\Http\Controllers\AlertController::class, 'markAsRead'])->name('alerts.mark-read');
    Route::delete('alerts/{alert}', [\App\Http\Controllers\AlertController::class, 'destroy'])->name('alerts.destroy');

    // Protocol Library Routes
    Route::prefix('library')->name('library.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ProtocolLibraryController::class, 'index'])->name('index');
        Route::get('/{slug}', [\App\Http\Controllers\ProtocolLibraryController::class, 'show'])->name('show');
    });
});



