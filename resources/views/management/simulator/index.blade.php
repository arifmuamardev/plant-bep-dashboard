@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ __('app.simulator.title') }}</h1>
            <p class="mt-1 text-sm text-secondary-500 dark:text-secondary-400 font-medium">{{ __('app.simulator.subtitle') }}</p>
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
    <div class="flex items-center gap-3 bg-primary-50 border border-primary-200 text-primary-800 px-4 py-3 rounded-lg">
        <svg class="w-5 h-5 flex-shrink-0 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Real-time Broadcast Panel --}}
        <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm p-6 lg:col-span-2">
            <h2 class="text-lg font-bold text-secondary-900 dark:text-white mb-4 flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse"></span>
                {{ __('app.simulator.send_realtime') }}
            </h2>
            
            <form action="{{ route('management.simulator.broadcast') }}" method="POST" class="space-y-6">
                @csrf
                
                {{-- Temperature --}}
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label for="temperature" class="text-sm font-semibold text-secondary-700 dark:text-secondary-300">{{ __('app.simulator.temperature') }}</label>
                        <span id="temp-val" class="text-sm font-mono font-bold text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-950/30 px-2 py-0.5 rounded">25.0</span>
                    </div>
                    <input type="range" name="temperature" id="temperature" min="0" max="50" step="0.1" value="25.0"
                        class="w-full h-2 bg-secondary-100 dark:bg-secondary-800 rounded-lg appearance-none cursor-pointer accent-primary-600"
                        oninput="document.getElementById('temp-val').innerText = parseFloat(this.value).toFixed(1)">
                </div>

                {{-- Humidity --}}
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label for="humidity" class="text-sm font-semibold text-secondary-700 dark:text-secondary-300">{{ __('app.simulator.humidity') }}</label>
                        <span id="humidity-val" class="text-sm font-mono font-bold text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-950/30 px-2 py-0.5 rounded">60.0</span>
                    </div>
                    <input type="range" name="humidity" id="humidity" min="0" max="100" step="0.1" value="60.0"
                        class="w-full h-2 bg-secondary-100 dark:bg-secondary-800 rounded-lg appearance-none cursor-pointer accent-primary-600"
                        oninput="document.getElementById('humidity-val').innerText = parseFloat(this.value).toFixed(1)">
                </div>

                {{-- Light Intensity --}}
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label for="light_lux" class="text-sm font-semibold text-secondary-700 dark:text-secondary-300">{{ __('app.simulator.light_intensity') }}</label>
                        <span id="light-val" class="text-sm font-mono font-bold text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-950/30 px-2 py-0.5 rounded">500</span>
                    </div>
                    <input type="range" name="light_lux" id="light_lux" min="0" max="2000" step="10" value="500"
                        class="w-full h-2 bg-secondary-100 dark:bg-secondary-800 rounded-lg appearance-none cursor-pointer accent-primary-600"
                        oninput="document.getElementById('light-val').innerText = this.value">
                </div>

                {{-- PIR (Motion) --}}
                <div class="flex items-center justify-between border-t border-secondary-100 dark:border-secondary-800 pt-4">
                    <div>
                        <label for="pir_status_toggle" class="text-sm font-semibold text-secondary-700 dark:text-secondary-300">{{ __('app.simulator.pir_sensor') }}</label>
                        <p class="text-xs text-secondary-400 dark:text-secondary-500">{{ __('app.simulator.pir_desc') }}</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="pir_status_toggle" class="sr-only peer" onchange="document.getElementById('pir_status').value = this.checked ? '1' : '0'">
                        <div class="w-11 h-6 bg-secondary-200 dark:bg-secondary-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-secondary-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
                    </label>
                    <input type="hidden" name="pir_status" id="pir_status" value="0">
                </div>

                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    {{ __('app.simulator.send_broadcast') }}
                </button>
            </form>
        </div>

        {{-- Bulk Generation & Info Panel --}}
        <div class="space-y-6">
            {{-- Bulk Generation Card --}}
            <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm p-6">
                <h3 class="text-md font-bold text-secondary-900 dark:text-white mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    {{ __('app.simulator.bulk_title') }}
                </h3>
                <p class="text-xs text-secondary-400 dark:text-secondary-500 mb-4">{{ __('app.simulator.bulk_desc') }}</p>
                
                <form action="{{ route('management.simulator.bulk') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="count" class="text-xs font-semibold text-secondary-700 dark:text-secondary-300 block mb-1">{{ __('app.simulator.data_count') }}</label>
                        <select name="count" id="count"
                            class="w-full text-sm border border-secondary-300 dark:border-secondary-750 rounded-lg p-2 bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-2 focus:ring-primary-500">
                            <option value="50">50 Data (~25 Menit)</option>
                            <option value="100">100 Data (~50 Menit)</option>
                            <option value="200">200 Data (~1.5 Jam)</option>
                            <option value="500">500 Data (~4 Jam)</option>
                        </select>
                    </div>
                    
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-secondary-800 hover:bg-secondary-900 text-white text-xs font-semibold rounded-lg transition-colors">
                        {{ __('app.simulator.start_bulk') }}
                    </button>
                </form>
            </div>

            {{-- Latest Data Info Card --}}
            <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm p-6">
                <h3 class="text-md font-bold text-secondary-900 dark:text-white mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                    </svg>
                    {{ __('app.simulator.latest_data') }}
                </h3>
                
                @if($latestLog)
                <div class="space-y-2 text-sm text-secondary-600 dark:text-secondary-400">
                    <div class="flex justify-between">
                        <span>{{ __('app.simulator.log_time') }}:</span>
                        <span class="font-mono font-medium dark:text-secondary-300">{{ $latestLog->display_logged_at->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="flex justify-between border-t border-secondary-100 dark:border-secondary-800 pt-2">
                        <span>{{ __('app.sensor.temperature') }}:</span>
                        <span class="font-semibold dark:text-white">{{ number_format($latestLog->temperature, 1) }}°C</span>
                    </div>
                    <div class="flex justify-between border-t border-secondary-100 dark:border-secondary-800 pt-2">
                        <span>{{ __('app.sensor.humidity') }}:</span>
                        <span class="font-semibold dark:text-white">{{ number_format($latestLog->humidity, 1) }}%</span>
                    </div>
                    <div class="flex justify-between border-t border-secondary-100 dark:border-secondary-800 pt-2">
                        <span>{{ __('app.sensor.light') }}:</span>
                        <span class="font-semibold dark:text-white">{{ number_format($latestLog->light_lux) }} Lux</span>
                    </div>
                    <div class="flex justify-between border-t border-secondary-100 dark:border-secondary-800 pt-2">
                        <span>{{ __('app.simulator.pir_detection') }}:</span>
                        <span class="font-semibold dark:text-white">{{ $latestLog->pir_status ? __('app.simulator.pir_yes') : __('app.simulator.pir_no') }}</span>
                    </div>
                </div>
                @else
                <p class="text-xs text-secondary-400 dark:text-secondary-500">{{ __('app.simulator.no_data') }}</p>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection
