@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ __('app.dashboard.title') }}</h1>
            <p class="mt-1 text-sm text-secondary-600 dark:text-secondary-400">
                {{ __('app.dashboard.subtitle') }}
            </p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <select id="timeframe-select" class="py-1.5 pl-3 pr-8 text-sm border border-secondary-300 dark:border-secondary-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800 text-secondary-700 dark:text-secondary-300">
                <option value="6">{{ __('app.dashboard.last_6h') }}</option>
                <option value="24" selected>{{ __('app.dashboard.last_24h') }}</option>
                <option value="72">{{ __('app.dashboard.last_3d') }}</option>
                <option value="168">{{ __('app.dashboard.last_7d') }}</option>
                <option value="720">{{ __('app.dashboard.last_30d') }}</option>
            </select>
            <select id="refresh-rate-select" class="py-1.5 pl-3 pr-8 text-sm border border-secondary-300 dark:border-secondary-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white dark:bg-secondary-800 text-secondary-700 dark:text-secondary-300">
                <option value="0">{{ __('app.dashboard.pause') }}</option>
                <option value="5000">{{ __('app.dashboard.every_5s') }}</option>
                <option value="15000">{{ __('app.dashboard.every_15s') }}</option>
                <option value="30000" selected>{{ __('app.dashboard.every_30s') }}</option>
                <option value="60000">{{ __('app.dashboard.every_1m') }}</option>
            </select>
            <div class="text-sm text-secondary-500 dark:text-secondary-400 whitespace-nowrap">
                {{ __('app.dashboard.last_updated') }}: <span id="last-update" class="font-mono">{{ now()->format('H:i:s') }}</span>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Temperature Card -->
        <div class="bg-white dark:bg-secondary-900 border border-transparent dark:border-secondary-800 rounded-xl shadow-md dark:shadow-secondary-950 p-6 hover:shadow-lg transition duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-red-100 dark:bg-red-950/50 rounded-lg p-3">
                    <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-secondary-600 dark:text-secondary-400">{{ __('app.dashboard.avg_temperature') }}</p>
                    <p class="text-2xl font-bold text-secondary-900 dark:text-white mt-1" id="avg-temperature">
                        {{ $stats && $stats->avg_temperature !== null ? number_format($stats->avg_temperature, 1) : '--' }}°C
                    </p>
                </div>
            </div>
        </div>

        <!-- Humidity Card -->
        <div class="bg-white dark:bg-secondary-900 border border-transparent dark:border-secondary-800 rounded-xl shadow-md dark:shadow-secondary-950 p-6 hover:shadow-lg transition duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 dark:bg-blue-950/50 rounded-lg p-3">
                    <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                    </svg>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-secondary-600 dark:text-secondary-400">{{ __('app.dashboard.humidity') }}</p>
                    <p class="text-2xl font-bold text-secondary-900 dark:text-white mt-1" id="avg-humidity">
                        {{ $stats && $stats->avg_humidity !== null ? number_format($stats->avg_humidity, 1) : '--' }}%
                    </p>
                </div>
            </div>
        </div>

        <!-- Light Card -->
        <div class="bg-white dark:bg-secondary-900 border border-transparent dark:border-secondary-800 rounded-xl shadow-md dark:shadow-secondary-950 p-6 hover:shadow-lg transition duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-yellow-100 dark:bg-yellow-950/40 rounded-lg p-3">
                    <svg class="h-6 w-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-secondary-600 dark:text-secondary-400">{{ __('app.dashboard.avg_light') }}</p>
                    <p class="text-2xl font-bold text-secondary-900 dark:text-white mt-1" id="avg-light">
                        {{ $stats && $stats->avg_light !== null ? number_format($stats->avg_light, 0) : '--' }} Lux
                    </p>
                </div>
            </div>
        </div>

        <!-- Total Readings Card -->
        <div class="bg-white dark:bg-secondary-900 border border-transparent dark:border-secondary-800 rounded-xl shadow-md dark:shadow-secondary-950 p-6 hover:shadow-lg transition duration-200">
            <div class="flex items-center">
                <div class="flex-shrink-0 bg-primary-100 dark:bg-primary-950/50 rounded-lg p-3">
                    <svg class="h-6 w-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <div class="ml-4 flex-1">
                    <p class="text-sm font-medium text-secondary-600 dark:text-secondary-400">{{ __('app.dashboard.total_readings') }}</p>
                    <p class="text-2xl font-bold text-secondary-900 dark:text-white mt-1" id="total-readings">
                        {{ $stats && $stats->total_readings !== null ? number_format($stats->total_readings) : '--' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Temperature Chart -->
        <div class="bg-white dark:bg-secondary-900 border border-transparent dark:border-secondary-800 rounded-xl shadow-md dark:shadow-secondary-950 p-6">
            <h3 class="text-lg font-bold text-secondary-900 dark:text-white mb-4">{{ __('app.dashboard.chart_temperature') }}</h3>
            <div class="relative" style="height: 300px;">
                <canvas id="temperatureChart"></canvas>
            </div>
        </div>

        <!-- Humidity Chart -->
        <div class="bg-white dark:bg-secondary-900 border border-transparent dark:border-secondary-800 rounded-xl shadow-md dark:shadow-secondary-950 p-6">
            <h3 class="text-lg font-bold text-secondary-900 dark:text-white mb-4">{{ __('app.dashboard.chart_humidity') }}</h3>
            <div class="relative" style="height: 300px;">
                <canvas id="humidityChart"></canvas>
            </div>
        </div>

        <!-- Light Chart -->
        <div class="bg-white dark:bg-secondary-900 border border-transparent dark:border-secondary-800 rounded-xl shadow-md dark:shadow-secondary-950 p-6">
            <h3 class="text-lg font-bold text-secondary-900 dark:text-white mb-4">{{ __('app.dashboard.chart_light') }}</h3>
            <div class="relative" style="height: 300px;">
                <canvas id="lightChart"></canvas>
            </div>
        </div>

        <!-- Motion Detection Chart -->
        <div class="bg-white dark:bg-secondary-900 border border-transparent dark:border-secondary-800 rounded-xl shadow-md dark:shadow-secondary-950 p-6">
            <h3 class="text-lg font-bold text-secondary-900 dark:text-white mb-4">{{ __('app.dashboard.chart_motion') }}</h3>
            <div class="relative" style="height: 300px;">
                <canvas id="motionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-secondary-900 border border-transparent dark:border-secondary-800 rounded-xl shadow-md dark:shadow-secondary-950 overflow-hidden">
        <div class="px-6 py-4 border-b border-secondary-200 dark:border-secondary-800">
            <h3 class="text-lg font-bold text-secondary-900 dark:text-white">{{ __('app.dashboard.latest_sensor_data') }}</h3>
            <p class="text-sm text-secondary-600 dark:text-secondary-400 mt-1">{{ __('app.dashboard.latest_readings') }}</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-secondary-200 dark:divide-secondary-800">
                <thead class="bg-secondary-50 dark:bg-secondary-900/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.sensor.time') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.sensor.temperature') }} (°C)</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.sensor.humidity') }} (%)</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.sensor.light') }} (Lux)</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.sensor.motion') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-secondary-900 divide-y divide-secondary-200 dark:divide-secondary-800" id="sensor-table-body">
                    @forelse($latestReadings->take(10) as $reading)
                    <tr class="hover:bg-secondary-50 dark:hover:bg-secondary-800/50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-secondary-900 dark:text-secondary-300">
                            {{ $reading->display_logged_at->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-secondary-900 dark:text-secondary-300 font-mono">
                            {{ $reading->temperature !== null ? number_format($reading->temperature, 1) : 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-secondary-900 dark:text-secondary-300 font-mono">
                            {{ $reading->humidity !== null ? number_format($reading->humidity, 1) : 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-secondary-900 dark:text-secondary-300 font-mono">
                            {{ $reading->light_lux !== null ? number_format($reading->light_lux, 0) : 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($reading->pir_status)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 dark:bg-red-950/50 text-red-800 dark:text-red-300">
                                    {{ __('app.dashboard.detected') }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-secondary-100 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-300">
                                    {{ __('app.dashboard.not_detected') }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-secondary-500 dark:text-secondary-400">
                            {{ __('app.dashboard.no_data') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 bg-secondary-50 dark:bg-secondary-900/50 border-t border-secondary-200 dark:border-secondary-800">
            <p class="text-sm text-secondary-600 dark:text-secondary-400">
                Menampilkan 10 dari <span id="sensor-table-count" class="font-semibold">{{ $latestReadings->count() }}</span> data terbaru
            </p>
        </div>
    </div>
</div>

<!-- Pass data to JavaScript -->
<script>
    window.chartData = @json($chartData);
    window.dashboardTimezone = @json(config('iot.display_timezone'));
</script>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@vite(['resources/js/dashboard.js', 'resources/js/reverb-listener.js'])
@endpush
