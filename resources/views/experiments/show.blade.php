@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div class="flex items-start gap-3">
            <a href="{{ route('experiments.index') }}"
                class="inline-flex items-center justify-center w-9 h-9 bg-white border border-secondary-200 rounded-lg text-secondary-500 hover:text-secondary-700 hover:bg-secondary-50 shadow-sm transition-colors flex-shrink-0 mt-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="text-2xl font-bold text-secondary-900">{{ $experiment->name }}</h1>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $experiment->status_badge_class }}">
                        @if($experiment->effective_status === 'running')
                        <span class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-1.5 animate-pulse"></span>
                        @endif
                        {{ $experiment->status_label }}
                    </span>
                </div>
                <p class="mt-0.5 text-sm text-secondary-500 font-mono">ID #{{ $experiment->id }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0 flex-wrap">
            <button onclick="toggleQuickStartModal()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg shadow-sm transition-colors border border-transparent">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                {{ __('app.experiments.quick_start_gl900') }}
            </button>
            <a href="{{ route('experiments.export.csv', $experiment) }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-secondary-300 hover:bg-secondary-50 text-secondary-700 text-sm font-medium rounded-lg shadow-sm transition-colors">
                CSV
            </a>
            <a href="{{ route('experiments.export.json', $experiment) }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-secondary-300 hover:bg-secondary-50 text-secondary-700 text-sm font-medium rounded-lg shadow-sm transition-colors">
                JSON
            </a>
            @if(config('services.gemini.enabled', false) && filled(config('services.gemini.key')))
            <a href="{{ route('experiments.ai-report', $experiment) }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 border border-indigo-200 hover:bg-indigo-100 text-indigo-700 text-sm font-medium rounded-lg shadow-sm transition-colors">
                <svg class="w-4 h-4 text-indigo-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
                AI Report
            </a>
            @endif
            <a href="{{ route('experiments.edit', $experiment) }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                {{ __('app.common.edit') }}
            </a>

            <form action="{{ route('experiments.destroy', $experiment) }}" method="POST" class="inline"
                onsubmit="return confirm('Hapus eksperimen ini?')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-red-300 hover:bg-red-50 text-red-600 text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    {{ __('app.common.delete') }}
                </button>
            </form>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
    <div class="flex items-center gap-3 bg-primary-50 border border-primary-200 text-primary-800 px-4 py-3 rounded-lg">
        <svg class="w-5 h-5 flex-shrink-0 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif

    {{-- Top Info Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Experiment Info --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Details Card --}}
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-secondary-100 bg-secondary-50">
                    <h2 class="text-sm font-semibold text-secondary-700">{{ __('app.experiments.detail_experiment') }}</h2>
                </div>
                <div class="divide-y divide-secondary-100">
                    <div class="px-6 py-4 flex items-start gap-4">
                        <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                        </div>
                        <div class="flex-1 col-span-2">
                            <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide mb-2">{{ __('app.experiments.plants_channels') }}</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @forelse($experiment->plants as $p)
                                    <div class="flex items-center justify-between p-2.5 bg-secondary-50 rounded-xl border border-secondary-100 shadow-xs">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center justify-center px-2 py-0.5 bg-primary-100 text-primary-800 font-bold text-[10px] rounded-lg">
                                                CH{{ $p->pivot->channel }}
                                            </span>
                                            <div>
                                                <p class="text-xs font-bold text-secondary-900">
                                                    <a href="{{ route('plants.show', $p) }}" class="hover:text-primary-600">
                                                        {{ $p->species }}
                                                    </a>
                                                </p>
                                                <p class="text-[10px] text-secondary-400 mt-0.5">📍 {{ $p->position ?? '—' }}</p>
                                            </div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-semibold {{ $p->getConditionBadgeClass() }} flex-shrink-0">
                                            {{ $p->getConditionLabel() }}
                                        </span>
                                    </div>
                                @empty
                                    <p class="text-sm font-medium text-secondary-500">—</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    @if($experiment->location)
                    <div class="px-6 py-4 flex items-start gap-4">
                        <div class="w-8 h-8 bg-secondary-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide">{{ __('app.experiments.experiment_location') }}</p>
                            <p class="mt-0.5 text-sm font-semibold text-secondary-900">
                                <a href="{{ route('locations.show', $experiment->location) }}" class="text-primary-600 hover:underline">
                                    {{ $experiment->location->name }}
                                </a>
                            </p>
                            @if($experiment->location->address)
                            <p class="text-xs text-secondary-400 mt-0.5">📍 {{ $experiment->location->address }}</p>
                            @endif
                        </div>
                    </div>
                    @endif
                    <div class="px-6 py-4 flex items-start gap-4">
                        <div class="w-8 h-8 bg-secondary-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide">{{ __('app.experiments.stimulus') }}</p>
                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                @php
                                    $stimulusColors = [
                                        'panas'      => 'bg-red-100 text-red-700',
                                        'cahaya'     => 'bg-yellow-100 text-yellow-700',
                                        'kelembapan' => 'bg-blue-100 text-blue-700',
                                        'angin'      => 'bg-cyan-100 text-cyan-700',
                                        'movement'   => 'bg-purple-100 text-purple-700',
                                    ];
                                @endphp
                                @foreach($experiment->stimuli as $s)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $stimulusColors[$s] ?? 'bg-secondary-100 text-secondary-700' }}">
                                    {{ \App\Models\Experiment::allStimuli()[$s] ?? $s }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @if($experiment->notes)
                    <div class="px-6 py-4 flex items-start gap-4">
                        <div class="w-8 h-8 bg-secondary-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide">{{ __('app.experiments.event_note') }}</p>
                            <p class="mt-0.5 text-sm text-secondary-700">{{ $experiment->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Time Window Card --}}
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-secondary-100 bg-secondary-50">
                    <h2 class="text-sm font-semibold text-secondary-700">{{ __('app.experiments.time_window') }}</h2>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-secondary-50 rounded-lg p-4">
                        <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide mb-1">{{ __('app.experiments.start') }}</p>
                        <p class="text-sm font-bold text-secondary-900">{{ $experiment->start_time->format('d M Y') }}</p>
                        <p class="text-lg font-mono font-semibold text-primary-600">{{ $experiment->start_time->format('H:i:s') }}</p>
                    </div>
                    <div class="bg-secondary-50 rounded-lg p-4">
                        <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide mb-1">{{ __('app.experiments.finish') }}</p>
                        <p class="text-sm font-bold text-secondary-900">{{ $experiment->end_time->format('d M Y') }}</p>
                        <p class="text-lg font-mono font-semibold text-secondary-700">{{ $experiment->end_time->format('H:i:s') }}</p>
                    </div>
                    <div class="bg-primary-50 rounded-lg p-4 border border-primary-100">
                        <p class="text-xs font-medium text-primary-500 uppercase tracking-wide mb-1">{{ __('app.experiments.duration') }}</p>
                        <p class="text-sm font-bold text-primary-800">{{ $experiment->duration }}</p>
                        <p class="text-xs text-primary-500 mt-0.5">{{ number_format($experiment->duration_seconds) }} {{ __('app.experiments.seconds') }}</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Sensor Stats Sidebar --}}
        <div class="space-y-4">

            {{-- Total Logs --}}
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm p-5">
                <p class="text-xs font-semibold text-secondary-500 uppercase tracking-wide mb-3">{{ __('app.experiments.sensor_summary') }}</p>
                <div class="text-center py-2">
                    <p class="text-4xl font-bold text-secondary-900">{{ number_format($stats->total ?? 0) }}</p>
                    <p class="text-sm text-secondary-500 mt-1">{{ __('app.experiments.total_logs') }}</p>
                </div>
            </div>

            @if($stats && $stats->total > 0)
            {{-- Temperature --}}
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm p-5">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-red-100 rounded-md flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-secondary-600 uppercase tracking-wide">{{ __('app.sensor.temperature') }} (°C)</p>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div><p class="text-xs text-secondary-400">Min</p><p class="text-sm font-bold text-secondary-900">{{ number_format($stats->min_temp, 1) }}</p></div>
                    <div class="border-x border-secondary-100"><p class="text-xs text-secondary-400">Rata</p><p class="text-sm font-bold text-primary-600">{{ number_format($stats->avg_temp, 1) }}</p></div>
                    <div><p class="text-xs text-secondary-400">Max</p><p class="text-sm font-bold text-secondary-900">{{ number_format($stats->max_temp, 1) }}</p></div>
                </div>
            </div>

            {{-- Humidity --}}
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm p-5">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-blue-100 rounded-md flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-secondary-600 uppercase tracking-wide">{{ __('app.sensor.humidity') }} (%)</p>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div><p class="text-xs text-secondary-400">Min</p><p class="text-sm font-bold text-secondary-900">{{ number_format($stats->min_humidity, 1) }}</p></div>
                    <div class="border-x border-secondary-100"><p class="text-xs text-secondary-400">Rata</p><p class="text-sm font-bold text-blue-600">{{ number_format($stats->avg_humidity, 1) }}</p></div>
                    <div><p class="text-xs text-secondary-400">Max</p><p class="text-sm font-bold text-secondary-900">{{ number_format($stats->max_humidity, 1) }}</p></div>
                </div>
            </div>

            {{-- Light --}}
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm p-5">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-yellow-100 rounded-md flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-secondary-600 uppercase tracking-wide">{{ __('app.sensor.light') }} (Lux)</p>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div><p class="text-xs text-secondary-400">Min</p><p class="text-sm font-bold text-secondary-900">{{ number_format($stats->min_light, 0) }}</p></div>
                    <div class="border-x border-secondary-100"><p class="text-xs text-secondary-400">Rata</p><p class="text-sm font-bold text-yellow-600">{{ number_format($stats->avg_light, 0) }}</p></div>
                    <div><p class="text-xs text-secondary-400">Max</p><p class="text-sm font-bold text-secondary-900">{{ number_format($stats->max_light, 0) }}</p></div>
                </div>
            </div>

            {{-- Motion --}}
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm p-5">
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-7 h-7 bg-purple-100 rounded-md flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-secondary-600 uppercase tracking-wide">{{ __('app.sensor.motion_full') }}</p>
                </div>
                <p class="text-2xl font-bold text-secondary-900">{{ number_format($stats->motion_count) }}</p>
                <p class="text-xs text-secondary-400">{{ __('app.experiments.motion_count') }}</p>
            </div>
            @else
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm p-5 text-center">
                <svg class="w-8 h-8 text-secondary-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <p class="text-sm text-secondary-500">{{ __('app.experiments.no_sensor_data') }}</p>
            </div>
            @endif

            {{-- Outside Weather Card --}}
            @if(!empty($weatherChartData) && count($weatherChartData) > 0)
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm p-5">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 bg-primary-100 rounded-md flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                        </svg>
                    </div>
                    <p class="text-xs font-semibold text-secondary-600 uppercase tracking-wide">{{ __('app.experiments.outside_weather_api') }}</p>
                </div>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-secondary-50 rounded-lg p-2.5 text-center">
                            <span class="text-[9px] text-secondary-400 font-bold uppercase tracking-wider">{{ __('app.experiments.avg_temp') }}</span>
                            <p class="text-sm font-bold text-secondary-900 mt-0.5">{{ number_format($weatherChartData->avg('temperature'), 1) }}°C</p>
                        </div>
                        <div class="bg-secondary-50 rounded-lg p-2.5 text-center">
                            <span class="text-[9px] text-secondary-400 font-bold uppercase tracking-wider">{{ __('app.experiments.humidity_label') }}</span>
                            <p class="text-sm font-bold text-secondary-900 mt-0.5">{{ number_format($weatherChartData->avg('humidity'), 0) }}%</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-secondary-50 rounded-lg p-2.5 text-center">
                            <span class="text-[9px] text-secondary-400 font-bold uppercase tracking-wider">{{ __('app.experiments.max_radiation') }}</span>
                            <p class="text-xs font-bold text-secondary-900 mt-1">{{ number_format($weatherChartData->max('solar_radiation'), 0) }} W/m²</p>
                        </div>
                        <div class="bg-secondary-50 rounded-lg p-2.5 text-center flex flex-col justify-center items-center">
                            <span class="text-[9px] text-secondary-400 font-bold uppercase tracking-wider">{{ __('app.experiments.condition') }}</span>
                            <p class="text-[10px] font-bold text-primary-600 mt-0.5 truncate w-full text-center" title="{{ $weatherChartData->last()->weather_condition_label }}">{{ $weatherChartData->last()->weather_condition_label }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>

    {{-- Charts Section --}}
    @if($experimentChartData->count() > 0)
    <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden p-6">
        <div class="border-b border-secondary-100 pb-4 mb-6">
            <h2 class="text-sm font-semibold text-secondary-700">{{ __('app.experiments.chart_sensor_event') }}</h2>
            <p class="text-xs text-secondary-400 mt-0.5">{{ __('app.experiments.chart_sensor_desc') }}</p>
        </div>
        <div class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Temperature Chart -->
                <div class="bg-secondary-50 rounded-lg p-4 border border-secondary-100">
                    <h3 class="text-xs font-semibold text-secondary-600 mb-2">{{ __('app.experiments.chart_temp') }}</h3>
                    <div class="relative h-[250px]">
                        <canvas id="expTemperatureChart"></canvas>
                    </div>
                </div>
                <!-- Humidity Chart -->
                <div class="bg-secondary-50 rounded-lg p-4 border border-secondary-100">
                    <h3 class="text-xs font-semibold text-secondary-600 mb-2">{{ __('app.experiments.chart_humidity') }}</h3>
                    <div class="relative h-[250px]">
                        <canvas id="expHumidityChart"></canvas>
                    </div>
                </div>
                <!-- Light Chart -->
                <div class="bg-secondary-50 rounded-lg p-4 border border-secondary-100">
                    <h3 class="text-xs font-semibold text-secondary-600 mb-2">{{ __('app.experiments.chart_light') }}</h3>
                    <div class="relative h-[250px]">
                        <canvas id="expLightChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Per-Channel Plant Biosignal Chart -->
            <div class="bg-secondary-50 rounded-lg p-4 border border-secondary-100 mt-6">
                <h3 class="text-xs font-semibold text-secondary-600 mb-2">{{ __('app.experiments.chart_biosignal') }}</h3>
                <p class="text-[10px] text-secondary-400 mb-3">{{ __('app.experiments.chart_biosignal_desc') }}</p>
                <div class="relative h-[320px]">
                    <canvas id="expBiosignalChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Experiment Events --}}
    <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden" id="experiment-events">
        <div class="px-6 py-4 border-b border-secondary-100 bg-secondary-50">
            <h2 class="text-sm font-semibold text-secondary-700">Event Eksperimen</h2>
            <p class="text-xs text-secondary-400 mt-0.5">Catatan stimulus, observasi, dan marker sinkronisasi dalam rentang eksperimen</p>
        </div>
        <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <form method="POST" action="{{ route('experiments.events.store', $experiment) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-secondary-500 mb-1">Waktu Event</label>
                    <input type="datetime-local" name="event_time" value="{{ old('event_time', $experiment->start_time->format('Y-m-d\\TH:i')) }}"
                        class="w-full rounded-lg border-secondary-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-secondary-500 mb-1">Tipe</label>
                        <select name="event_type" class="w-full rounded-lg border-secondary-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                            <option value="stimulus">Stimulus</option>
                            <option value="observation">Observation</option>
                            <option value="sync_marker">Sync Marker</option>
                            <option value="note">Note</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-secondary-500 mb-1">State</label>
                        <select name="state" class="w-full rounded-lg border-secondary-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                            <option value="">-</option>
                            <option value="on">On</option>
                            <option value="off">Off</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-secondary-500 mb-1">Stimulus</label>
                    <select name="stimulus_type" class="w-full rounded-lg border-secondary-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                        <option value="">-</option>
                        @foreach(\App\Models\Experiment::allStimuli() as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-secondary-500 mb-1">Catatan</label>
                    <textarea name="note" rows="3" class="w-full rounded-lg border-secondary-300 text-sm focus:border-primary-500 focus:ring-primary-500" placeholder="Catatan event atau marker sinkronisasi">{{ old('note') }}</textarea>
                </div>
                <button type="submit" class="inline-flex items-center justify-center w-full px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg transition-colors">
                    Tambah Event
                </button>
            </form>

            <div class="lg:col-span-2">
                <div class="flow-root max-h-[500px] overflow-y-auto pr-2">
                    <ul role="list" class="-mb-8">
                        @forelse($events as $event)
                        <li>
                            <div class="relative pb-8">
                                @if(!$loop->last)
                                <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-secondary-200" aria-hidden="true"></span>
                                @endif
                                <div class="relative flex space-x-3">
                                    <div>
                                        @php
                                            $iconClasses = match($event->event_type) {
                                                'stimulus' => 'bg-blue-500 text-white',
                                                'observation' => 'bg-emerald-500 text-white',
                                                'sync_marker' => 'bg-red-500 text-white',
                                                'note' => 'bg-secondary-500 text-white',
                                                default => 'bg-secondary-500 text-white'
                                            };
                                            $iconSvg = match($event->event_type) {
                                                'stimulus' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>',
                                                'observation' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>',
                                                'sync_marker' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
                                                'note' => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>',
                                                default => '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>'
                                            };
                                        @endphp
                                        <span class="h-8 w-8 rounded-full flex items-center justify-center ring-8 ring-white {{ $iconClasses }}">
                                            {!! $iconSvg !!}
                                        </span>
                                    </div>
                                    <div class="flex-1 min-w-0 pt-1.5">
                                        <div class="flex justify-between items-start gap-4">
                                            <div>
                                                <p class="text-sm text-secondary-600">
                                                    <span class="font-semibold text-secondary-900">{{ str_replace('_', ' ', ucfirst($event->event_type)) }}</span>
                                                    @if($event->stimulus_type)
                                                    berupa <span class="font-medium text-secondary-800 bg-secondary-100 px-2 py-0.5 rounded text-xs">{{ \App\Models\Experiment::allStimuli()[$event->stimulus_type] ?? $event->stimulus_type }}</span>
                                                    @endif
                                                    @if($event->state)
                                                    di-set <span class="font-bold {{ $event->state === 'on' ? 'text-primary-600' : 'text-red-600' }}">{{ strtoupper($event->state) }}</span>
                                                    @endif
                                                </p>
                                                @if($event->note)
                                                <div class="mt-2 text-sm text-secondary-700 bg-secondary-50 p-2.5 rounded-lg border border-secondary-200">
                                                    {{ $event->note }}
                                                </div>
                                                @endif
                                            </div>
                                            <div class="text-right text-xs whitespace-nowrap text-secondary-400 font-mono flex flex-col items-end gap-1">
                                                <time datetime="{{ $event->event_time->toIso8601String() }}">{{ $event->event_time->format('d/m/Y H:i:s') }}</time>
                                                @if($event->creator)
                                                <span class="text-secondary-400 text-xs">oleh {{ $event->creator->name }}</span>
                                                @endif
                                                <form method="POST" action="{{ route('experiments.events.destroy', [$experiment, $event]) }}" onsubmit="return confirm('Hapus event ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-700 transition-colors mt-1">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @empty
                        <div class="py-12 text-center">
                            <svg class="w-12 h-12 text-secondary-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm font-medium text-secondary-500">Belum ada event eksperimen.</p>
                        </div>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Data Quality Summary --}}
    <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-secondary-100 bg-secondary-50">
            <h2 class="text-sm font-semibold text-secondary-700">Ringkasan Kualitas Data</h2>
            <p class="text-xs text-secondary-400 mt-0.5">Kelengkapan data sensor dalam rentang eksperimen</p>
        </div>
        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-secondary-50 rounded-lg p-4">
                <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide mb-1">Coverage</p>
                <p class="text-2xl font-bold text-secondary-900">{{ number_format($qualitySummary['coverage_percent'], 2) }}%</p>
                <p class="text-xs text-secondary-500 mt-1">rentang waktu tercakup sensor</p>
            </div>
            <div class="bg-secondary-50 rounded-lg p-4">
                <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide mb-1">Missing Total</p>
                <p class="text-2xl font-bold text-secondary-900">{{ number_format($qualitySummary['missing_total']) }}</p>
                <p class="text-xs text-secondary-500 mt-1">{{ number_format($qualitySummary['missing_percent'], 2) }}% dari field sensor utama</p>
            </div>
            <div class="bg-secondary-50 rounded-lg p-4">
                <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide mb-1">Missing T/H</p>
                <p class="text-2xl font-bold text-secondary-900">{{ number_format($qualitySummary['missing_temperature']) }} / {{ number_format($qualitySummary['missing_humidity']) }}</p>
                <p class="text-xs text-secondary-500 mt-1">temperature / humidity</p>
            </div>
            <div class="bg-secondary-50 rounded-lg p-4">
                <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide mb-1">Missing Light/PIR</p>
                <p class="text-2xl font-bold text-secondary-900">{{ number_format($qualitySummary['missing_light']) }} / {{ number_format($qualitySummary['missing_pir']) }}</p>
                <p class="text-xs text-secondary-500 mt-1">light / PIR</p>
            </div>
        </div>
    </div>

    {{-- Sensor Logs Table --}}
    <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden" id="sensor-logs-table">
        <div class="px-6 py-4 border-b border-secondary-100 bg-secondary-50 flex flex-col sm:flex-row sm:items-center gap-3">
            <div class="flex-1">
                <h2 class="text-sm font-semibold text-secondary-700">Data Sensor Log</h2>
                <p class="text-xs text-secondary-400 mt-0.5">
                    Rentang: {{ $experiment->start_time->format('d/m/Y H:i:s') }} — {{ $experiment->end_time->format('d/m/Y H:i:s') }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('experiments.show', $experiment) }}" class="flex items-center gap-2">
                    <label class="text-xs text-secondary-500 whitespace-nowrap">Tampilkan:</label>
                    <select name="per_page" onchange="this.form.submit()"
                        class="py-1.5 pl-2.5 pr-7 text-xs border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 bg-white text-secondary-700">
                        @foreach([20, 50, 100, 500] as $option)
                        <option value="{{ $option }}" {{ $perPage == $option ? 'selected' : '' }}>{{ $option }} data</option>
                        @endforeach
                    </select>
                </form>
                <span class="text-xs font-semibold text-secondary-500 bg-secondary-100 px-2.5 py-1 rounded-full whitespace-nowrap">
                    {{ number_format($sensorLogs->total()) }} total
                </span>
            </div>
        </div>

        @if($sensorLogs->count() > 0)

        <form id="labeling-form" action="{{ route('experiments.label', $experiment) }}" method="POST">
            @csrf

            <div id="label-toolbar" class="hidden px-5 py-3 bg-primary-50 border-b border-primary-100">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="flex items-center gap-2 text-sm text-primary-700 font-medium whitespace-nowrap">
                        <svg class="w-4 h-4 text-primary-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span id="selected-count" class="font-bold">0</span> data dipilih
                    </div>
                    <div class="flex flex-wrap items-center gap-2 flex-1">
                        <span class="text-xs text-primary-600 font-medium">Set stimulus:</span>
                        @foreach($experiment->stimuli as $stimKey)
                        @php $stimLabel = \App\Models\Experiment::allStimuli()[$stimKey] ?? ucfirst($stimKey); @endphp
                        <div class="flex items-center gap-1.5 bg-white border border-secondary-200 rounded-lg px-2.5 py-1.5 shadow-sm">
                            <span class="text-xs font-semibold text-secondary-700">{{ $stimLabel }}</span>
                            <div class="flex rounded-md overflow-hidden border border-secondary-200 text-xs font-semibold">
                                <label class="cursor-pointer">
                                    <input type="radio" name="stimulus_state[{{ $stimKey }}]" value="on" class="sr-only stim-radio" data-key="{{ $stimKey }}" checked>
                                    <span class="stim-on block px-2.5 py-1 bg-primary-500 text-white transition-colors">On</span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="stimulus_state[{{ $stimKey }}]" value="off" class="sr-only stim-radio" data-key="{{ $stimKey }}">
                                    <span class="stim-off block px-2.5 py-1 bg-white text-secondary-400 transition-colors">Off</span>
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold rounded-lg transition-colors shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Terapkan Label
                        </button>
                        <button type="button" id="clear-selection"
                            class="inline-flex items-center gap-1 px-3 py-1.5 bg-white border border-secondary-300 hover:bg-secondary-50 text-secondary-600 text-xs font-medium rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Batal
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-secondary-100">
                    <thead>
                        <tr class="bg-secondary-50">
                            <th class="px-4 py-3 w-10 text-center">
                                <input type="checkbox" id="check-all" class="w-4 h-4 rounded border-secondary-300 text-primary-600 focus:ring-primary-500 cursor-pointer">
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider w-10">No</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">Waktu</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">
                                <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>Suhu (°C)</span>
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">
                                <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>Kelembapan (%)</span>
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">
                                <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>Cahaya (Lux)</span>
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">
                                <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>Motion</span>
                            </th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">
                                <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>Event</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-secondary-100">
                        @foreach($sensorLogs as $index => $log)
                        <tr class="log-row hover:bg-secondary-50 transition-colors duration-100">
                            <td class="px-4 py-3 text-center">
                                <input type="checkbox" name="log_ids[]" value="{{ $log->id }}"
                                    class="row-checkbox w-4 h-4 rounded border-secondary-300 text-primary-600 focus:ring-primary-500 cursor-pointer">
                            </td>
                            <td class="px-4 py-3 text-xs text-secondary-400 font-mono">{{ $sensorLogs->firstItem() + $index }}</td>
                            <td class="px-5 py-3 text-sm text-secondary-700 whitespace-nowrap font-mono">{{ $log->display_logged_at->format('d/m/Y H:i:s') }}</td>
                            <td class="px-5 py-3 text-sm font-semibold whitespace-nowrap {{ $log->temperature > 30 ? 'text-red-600' : ($log->temperature < 20 ? 'text-blue-600' : 'text-secondary-900') }}">
                                {{ $log->temperature !== null ? number_format($log->temperature, 1) : '—' }}
                            </td>
                            <td class="px-5 py-3 text-sm font-semibold whitespace-nowrap {{ $log->humidity > 70 ? 'text-blue-600' : 'text-secondary-900' }}">
                                {{ $log->humidity !== null ? number_format($log->humidity, 1) : '—' }}
                            </td>
                            <td class="px-5 py-3 text-sm font-semibold whitespace-nowrap text-secondary-900">
                                {{ $log->light_lux !== null ? number_format($log->light_lux, 0) : '—' }}
                            </td>
                            <td class="px-5 py-3 whitespace-nowrap">
                                @if($log->pir_status)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                    <span class="w-1.5 h-1.5 bg-purple-500 rounded-full"></span>Terdeteksi
                                </span>
                                @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-secondary-100 text-secondary-500">Tidak</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 min-w-[200px]">
                                @if($log->event)
                                <div class="flex flex-wrap gap-1">
                                    @foreach(explode(', ', $log->event) as $part)
                                    @php $isOn = str_ends_with(trim($part), 'On'); @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold {{ $isOn ? 'bg-primary-100 text-primary-700' : 'bg-secondary-100 text-secondary-500' }}">
                                        {{ trim($part) }}
                                    </span>
                                    @endforeach
                                </div>
                                @else
                                <span class="text-secondary-300 text-xs italic">Belum dilabeli</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>

        <div class="px-5 py-4 bg-secondary-50 border-t border-secondary-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-xs text-secondary-500">
                Menampilkan <span class="font-semibold text-secondary-700">{{ number_format($sensorLogs->firstItem()) }}</span>
                – <span class="font-semibold text-secondary-700">{{ number_format($sensorLogs->lastItem()) }}</span>
                dari <span class="font-semibold text-secondary-700">{{ number_format($sensorLogs->total()) }}</span> data
            </p>
            <div>{{ $sensorLogs->links() }}</div>
        </div>

        @else
        <div class="px-5 py-16 text-center">
            <div class="flex flex-col items-center gap-3">
                <div class="w-14 h-14 bg-secondary-100 rounded-full flex items-center justify-center">
                    <svg class="w-7 h-7 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-secondary-700">Tidak ada data sensor pada rentang waktu ini</p>
                <p class="text-xs text-secondary-400">
                    Data sensor akan muncul jika ada log antara<br>
                    {{ $experiment->start_time->format('d/m/Y H:i:s') }} — {{ $experiment->end_time->format('d/m/Y H:i:s') }}
                </p>
            </div>
        </div>
        @endif
    </div>

    {{-- Quick Start Checklist Modal --}}
    <div id="quick-start-modal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Modal Background Overlay -->
            <div class="fixed inset-0 bg-secondary-900 bg-opacity-70 transition-opacity" aria-hidden="true" onclick="toggleQuickStartModal()"></div>

            <!-- Modal Panel -->
            <div class="inline-block align-bottom bg-white dark:bg-secondary-900 rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-secondary-200 dark:border-secondary-800">
                <div class="px-6 py-4 bg-secondary-50 dark:bg-secondary-900 border-b border-secondary-200 dark:border-secondary-800 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-secondary-800 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        Panduan Cepat & Checklist GL900
                    </h3>
                    <button onclick="toggleQuickStartModal()" class="text-secondary-400 hover:text-secondary-600 dark:text-secondary-500 dark:hover:text-secondary-300 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="p-6 max-h-[70vh] overflow-y-auto custom-scrollbar bg-white dark:bg-secondary-950">
                    <article class="prose prose-slate dark:prose-invert max-w-none text-xs
                        prose-headings:font-bold prose-headings:text-secondary-900 dark:prose-headings:text-white
                        prose-h2:text-sm prose-h2:mt-4 prose-h2:mb-2 prose-h2:border-b prose-h2:border-secondary-100 dark:prose-h2:border-secondary-800 prose-h2:pb-1
                        prose-p:text-xs prose-p:text-secondary-600 dark:prose-p:text-secondary-300 prose-p:my-2
                        prose-ul:list-none prose-ul:pl-0 prose-ul:my-2
                        prose-li:text-xs prose-li:text-secondary-600 dark:prose-li:text-secondary-300 prose-li:my-1.5 prose-li:flex prose-li:items-start prose-li:gap-2"
                        id="quick-start-content">
                        @php
                            $checklistPath = config('iot.protocol_path') . '/instrument-checklist.md';
                            $checklistHtml = '';
                            if (is_file($checklistPath) && !is_link($checklistPath)) {
                                $checklistHtml = \Illuminate\Support\Str::markdown(\Illuminate\Support\Facades\File::get($checklistPath), ['html_input' => 'strip', 'allow_unsafe_links' => false]);
                            }
                        @endphp
                        {!! $checklistHtml ?: '<p class="text-secondary-500 italic">File instrument-checklist.md tidak ditemukan di folder protokol.</p>' !!}
                    </article>
                </div>
                <div class="px-6 py-3 bg-secondary-50 dark:bg-secondary-900/50 border-t border-secondary-200 dark:border-secondary-800 flex justify-end">
                    <button onclick="toggleQuickStartModal()" class="px-4 py-2 bg-secondary-200 hover:bg-secondary-300 dark:bg-secondary-800 dark:hover:bg-secondary-700 text-secondary-800 dark:text-secondary-200 text-xs font-semibold rounded-lg transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleQuickStartModal() {
            const modal = document.getElementById('quick-start-modal');
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                
                // Convert list items with checkboxes to look like interactive checklists
                const listItems = document.querySelectorAll('#quick-start-content li');
                listItems.forEach(li => {
                    const text = li.innerText;
                    if (text.startsWith('[ ]') || text.startsWith('🔲')) {
                        const cleanText = text.replace(/^\[\s*\]\s*/, '').replace(/^🔲\s*/, '');
                        li.innerHTML = `
                            <input type="checkbox" class="w-3.5 h-3.5 text-primary-600 border-secondary-300 rounded focus:ring-primary-500 mt-0.5 cursor-pointer">
                            <span class="text-xs text-secondary-700 dark:text-secondary-300">${cleanText}</span>
                        `;
                    }
                });
            } else {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }
    </script>
</div>
@endsection

@push('scripts')
<script>
    window.experimentId = {{ $experiment->id }};
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@3.0.1/dist/chartjs-plugin-annotation.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Render experiment charts with annotations
    const rawChartData = @json($experimentChartData);
    const rawEvents = @json($events);
    const displayTimezone = @json(config('iot.display_timezone'));
    const rawWeatherChart = @json($weatherChartData);

    if (rawChartData && rawChartData.length > 0) {
        function formatTime(dateTimeStr) {
            const date = new Date(dateTimeStr);
            return date.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                timeZone: displayTimezone || 'Asia/Tokyo'
            });
        }

        const labels = rawChartData.map(d => formatTime(d.display_logged_at || d.logged_at));
        const temperatures = rawChartData.map(d => d.temperature);
        const humidities = rawChartData.map(d => d.humidity);
        const lights = rawChartData.map(d => d.light_lux);

        // Align weather logs to sensor log timestamps
        const extTemperatures = rawChartData.map(d => {
            const sensorTime = new Date(d.display_logged_at || d.logged_at).getTime();
            if (!rawWeatherChart || rawWeatherChart.length === 0) return null;
            let closestWeather = null;
            let minDiff = Infinity;
            rawWeatherChart.forEach(w => {
                const weatherTime = new Date(w.logged_at).getTime();
                const diff = Math.abs(sensorTime - weatherTime);
                if (diff < minDiff) {
                    minDiff = diff;
                    closestWeather = w;
                }
            });
            return (closestWeather && minDiff < 60 * 60 * 1000) ? closestWeather.temperature : null;
        });

        const extHumidities = rawChartData.map(d => {
            const sensorTime = new Date(d.display_logged_at || d.logged_at).getTime();
            if (!rawWeatherChart || rawWeatherChart.length === 0) return null;
            let closestWeather = null;
            let minDiff = Infinity;
            rawWeatherChart.forEach(w => {
                const weatherTime = new Date(w.logged_at).getTime();
                const diff = Math.abs(sensorTime - weatherTime);
                if (diff < minDiff) {
                    minDiff = diff;
                    closestWeather = w;
                }
            });
            return (closestWeather && minDiff < 60 * 60 * 1000) ? closestWeather.humidity : null;
        });

        const extSolars = rawChartData.map(d => {
            const sensorTime = new Date(d.display_logged_at || d.logged_at).getTime();
            if (!rawWeatherChart || rawWeatherChart.length === 0) return null;
            let closestWeather = null;
            let minDiff = Infinity;
            rawWeatherChart.forEach(w => {
                const weatherTime = new Date(w.logged_at).getTime();
                const diff = Math.abs(sensorTime - weatherTime);
                if (diff < minDiff) {
                    minDiff = diff;
                    closestWeather = w;
                }
            });
            return (closestWeather && minDiff < 60 * 60 * 1000) ? closestWeather.solar_radiation : null;
        });

        const annotations = {};
        rawEvents.forEach((event, index) => {
            const eventTimeLabel = formatTime(event.event_time);
            let closestLabel = eventTimeLabel;
            let minDiff = Infinity;
            const eventTime = new Date(event.event_time).getTime();
            
            rawChartData.forEach(d => {
                const t = new Date(d.display_logged_at || d.logged_at).getTime();
                const diff = Math.abs(t - eventTime);
                if (diff < minDiff) {
                    minDiff = diff;
                    closestLabel = formatTime(d.display_logged_at || d.logged_at);
                }
            });

            let labelText = '';
            if (event.event_type === 'stimulus') {
                const stimLabel = event.stimulus_type ? (event.stimulus_type.charAt(0).toUpperCase() + event.stimulus_type.slice(1)) : 'Stimulus';
                labelText = `${stimLabel} ${event.state ? event.state.toUpperCase() : ''}`;
            } else if (event.event_type === 'sync_marker') {
                labelText = 'Sync Marker';
            } else if (event.event_type === 'observation') {
                labelText = 'Obs';
            } else {
                labelText = 'Note';
            }

            const colorMap = {
                'stimulus': '#3b82f6',
                'observation': '#10b981',
                'sync_marker': '#ef4444',
                'note': '#6b7280'
            };
            const color = colorMap[event.event_type] || '#6b7280';

            annotations['event_' + index] = {
                type: 'line',
                scaleID: 'x',
                value: closestLabel,
                borderColor: color,
                borderWidth: 2,
                borderDash: [5, 5],
                label: {
                    content: labelText,
                    display: true,
                    position: 'start',
                    backgroundColor: color,
                    color: '#fff',
                    font: {
                        size: 9,
                        weight: 'bold'
                    },
                    padding: 4
                }
            };
        });

        const hasWeatherData = rawWeatherChart && rawWeatherChart.length > 0;

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: hasWeatherData,
                    position: 'top',
                    labels: {
                        boxWidth: 10,
                        font: {
                            size: 9,
                            weight: '600'
                        }
                    }
                },
                annotation: {
                    annotations: annotations
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    grid: { color: 'rgba(0, 0, 0, 0.05)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        };

        const tempCtx = document.getElementById('expTemperatureChart');
        if (tempCtx) {
            new Chart(tempCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Suhu Sensor (°C)',
                            data: temperatures,
                            borderColor: 'rgb(239, 68, 68)',
                            backgroundColor: 'rgba(239, 68, 68, 0.05)',
                            tension: 0.2,
                            fill: true
                        },
                        ...(hasWeatherData ? [{
                            label: 'Suhu Luar API (°C)',
                            data: extTemperatures,
                            borderColor: 'rgba(239, 68, 68, 0.45)',
                            borderDash: [5, 5],
                            backgroundColor: 'transparent',
                            tension: 0.2,
                            fill: false
                        }] : [])
                    ]
                },
                options: commonOptions
            });
        }

        const humCtx = document.getElementById('expHumidityChart');
        if (humCtx) {
            new Chart(humCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Kelembaban Sensor (%)',
                            data: humidities,
                            borderColor: 'rgb(59, 130, 246)',
                            backgroundColor: 'rgba(59, 130, 246, 0.05)',
                            tension: 0.2,
                            fill: true
                        },
                        ...(hasWeatherData ? [{
                            label: 'Kelembaban Luar API (%)',
                            data: extHumidities,
                            borderColor: 'rgba(59, 130, 246, 0.45)',
                            borderDash: [5, 5],
                            backgroundColor: 'transparent',
                            tension: 0.2,
                            fill: false
                        }] : [])
                    ]
                },
                options: commonOptions
            });
        }

        const lightCtx = document.getElementById('expLightChart');
        if (lightCtx) {
            const lightDatasets = [
                {
                    label: 'Cahaya Sensor (Lux)',
                    data: lights,
                    borderColor: 'rgb(234, 179, 8)',
                    backgroundColor: 'rgba(234, 179, 8, 0.05)',
                    tension: 0.2,
                    fill: true,
                    yAxisID: 'y'
                }
            ];

            if (hasWeatherData) {
                lightDatasets.push({
                    label: 'Radiasi Surya API (W/m²)',
                    data: extSolars,
                    borderColor: 'rgb(249, 115, 22)',
                    borderDash: [4, 4],
                    backgroundColor: 'transparent',
                    tension: 0.2,
                    fill: false,
                    yAxisID: 'y1'
                });
            }

            const lightOptions = {
                ...commonOptions,
                scales: {
                    ...commonOptions.scales,
                    ...(hasWeatherData ? {
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            grid: { drawOnChartArea: false },
                            title: {
                                display: true,
                                text: 'W/m²',
                                font: { size: 9, weight: 'bold' }
                            }
                        }
                    } : {})
                }
            };

            new Chart(lightCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: lightDatasets
                },
                options: lightOptions
            });
        }

        const bioCtx = document.getElementById('expBiosignalChart');
        if (bioCtx) {
            const assignedPlants = @json($experiment->plants);
            
            const plantMap = {};
            assignedPlants.forEach(p => {
                if (p.pivot && p.pivot.channel) {
                    plantMap[p.pivot.channel] = p;
                }
            });
            
            const channelColors = {
                1: { border: 'rgb(59, 130, 246)', bg: 'rgba(59, 130, 246, 0.05)' },    // Blue
                2: { border: 'rgb(16, 185, 129)', bg: 'rgba(16, 185, 129, 0.05)' },   // Emerald
                3: { border: 'rgb(245, 158, 11)', bg: 'rgba(245, 158, 11, 0.05)' },   // Amber
                4: { border: 'rgb(139, 92, 246)', bg: 'rgba(139, 92, 246, 0.05)' },   // Purple
                5: { border: 'rgb(236, 72, 153)', bg: 'rgba(236, 72, 153, 0.05)' },   // Pink
                6: { border: 'rgb(20, 184, 166)', bg: 'rgba(20, 184, 166, 0.05)' },   // Teal
                7: { border: 'rgb(249, 115, 22)', bg: 'rgba(249, 115, 22, 0.05)' },   // Orange
                8: { border: 'rgb(107, 114, 128)', bg: 'rgba(107, 114, 128, 0.05)' }  // Gray
            };
            
            const biosignalDatasets = [];
            for (let ch = 1; ch <= 8; ch++) {
                const hasData = rawChartData.some(d => d[`ch${ch}_val`] !== undefined && d[`ch${ch}_val`] !== null);
                const plant = plantMap[ch];
                
                if (plant || hasData) {
                    const label = plant ? `CH${ch}: ${plant.species} (ID: ${plant.id})` : `CH${ch}: Tanpa Tanaman`;
                    const data = rawChartData.map(d => d[`ch${ch}_val`] !== undefined ? d[`ch${ch}_val`] : null);
                    
                    biosignalDatasets.push({
                        label: label,
                        data: data,
                        borderColor: channelColors[ch] ? channelColors[ch].border : 'rgb(107, 114, 128)',
                        backgroundColor: channelColors[ch] ? channelColors[ch].bg : 'transparent',
                        tension: 0.2,
                        fill: false,
                        hidden: !plant // hide empty channels by default
                    });
                }
            }
            
            const bioOptions = {
                ...commonOptions,
                plugins: {
                    ...commonOptions.plugins,
                    legend: {
                        display: true, // always show legend for biosignal lines
                        position: 'top',
                        labels: {
                            boxWidth: 10,
                            font: { size: 9, weight: '600' }
                        }
                    }
                },
                scales: {
                    ...commonOptions.scales,
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0, 0, 0, 0.05)' },
                        title: {
                            display: true,
                            text: 'Voltase (V)',
                            font: { size: 9, weight: 'bold' }
                        }
                    }
                }
            };
            
            new Chart(bioCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: biosignalDatasets
                },
                options: bioOptions
            });
        }
    }
    const checkAll = document.getElementById('check-all');
    const toolbar  = document.getElementById('label-toolbar');
    const countEl  = document.getElementById('selected-count');
    const clearBtn = document.getElementById('clear-selection');

    function getChecked() { return document.querySelectorAll('.row-checkbox:checked'); }

    function updateToolbar() {
        const checked = getChecked();
        const count   = checked.length;
        const all     = document.querySelectorAll('.row-checkbox');
        countEl.textContent = count;
        toolbar.classList.toggle('hidden', count === 0);
        checkAll.indeterminate = count > 0 && count < all.length;
        checkAll.checked = count > 0 && count === all.length;
    }

    checkAll.addEventListener('change', function () {
        document.querySelectorAll('.row-checkbox').forEach(cb => {
            cb.checked = this.checked;
            cb.closest('tr').classList.toggle('bg-primary-50', this.checked);
        });
        updateToolbar();
    });

    document.querySelectorAll('.row-checkbox').forEach(cb => {
        cb.addEventListener('change', function () {
            this.closest('tr').classList.toggle('bg-primary-50', this.checked);
            updateToolbar();
        });
    });

    clearBtn.addEventListener('click', function () {
        document.querySelectorAll('.row-checkbox').forEach(cb => {
            cb.checked = false;
            cb.closest('tr').classList.remove('bg-primary-50');
        });
        checkAll.checked = false;
        checkAll.indeterminate = false;
        updateToolbar();
    });

    document.querySelectorAll('.stim-radio').forEach(radio => {
        radio.addEventListener('change', function () {
            const key = this.dataset.key;
            document.querySelectorAll('.stim-radio[data-key="' + key + '"]').forEach(r => {
                const onSpan  = r.closest('label').querySelector('.stim-on');
                const offSpan = r.closest('label').querySelector('.stim-off');
                if (r.value === 'on' && onSpan) {
                    onSpan.classList.toggle('bg-primary-500', r.checked);
                    onSpan.classList.toggle('text-white', r.checked);
                    onSpan.classList.toggle('bg-white', !r.checked);
                    onSpan.classList.toggle('text-secondary-400', !r.checked);
                }
                if (r.value === 'off' && offSpan) {
                    offSpan.classList.toggle('bg-red-500', r.checked);
                    offSpan.classList.toggle('text-white', r.checked);
                    offSpan.classList.toggle('bg-white', !r.checked);
                    offSpan.classList.toggle('text-secondary-400', !r.checked);
                }
            });
        });
    });

    document.getElementById('labeling-form').addEventListener('submit', function (e) {
        const count = getChecked().length;
        if (count === 0) { e.preventDefault(); alert('Pilih minimal 1 data untuk dilabeli.'); return; }
        const parts = [];
        document.querySelectorAll('.stim-radio:checked').forEach(r => {
            const wrap  = r.closest('div.flex.items-center.gap-1\\.5');
            const label = wrap ? wrap.querySelector('span.text-xs.font-semibold.text-secondary-700').textContent.trim() : r.dataset.key;
            parts.push(label + ' ' + (r.value === 'on' ? 'On' : 'Off'));
        });
        if (!confirm('Terapkan label "' + parts.join(', ') + '" ke ' + count + ' data yang dipilih?')) {
            e.preventDefault();
        }
    });
});
</script>
@endpush
