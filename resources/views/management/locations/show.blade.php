@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('locations.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 bg-white dark:bg-secondary-900 border border-secondary-200 dark:border-secondary-800 rounded-lg text-secondary-500 hover:text-secondary-700 hover:bg-secondary-50 dark:hover:bg-secondary-800 shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ __('app.locations.detail_title') }}</h1>
            <p class="mt-0.5 text-sm text-secondary-500 dark:text-secondary-400">Detail data lokasi fisik penempatan sensor</p>
        </div>
        <div class="ml-auto">
            <a href="{{ route('locations.edit', $location) }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                {{ __('app.common.edit') }}
            </a>
        </div>
    </div>

    {{-- Details Card --}}
    <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm overflow-hidden transition-colors">
        <div class="px-6 py-4 border-b border-secondary-100 dark:border-secondary-800 bg-secondary-50 dark:bg-secondary-900/50">
            <h2 class="text-sm font-semibold text-secondary-700 dark:text-secondary-300 flex items-center gap-2">
                <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Informasi Lokasi
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <h3 class="text-xs font-semibold text-secondary-400 uppercase tracking-wider mb-1">{{ __('app.locations.name') }}</h3>
                    <p class="text-sm font-medium text-secondary-900 dark:text-white">{{ $location->name }}</p>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-secondary-400 uppercase tracking-wider mb-1">{{ __('app.locations.address') }}</h3>
                    <p class="text-sm font-medium text-secondary-900 dark:text-white">{{ $location->address ?? '—' }}</p>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-secondary-400 uppercase tracking-wider mb-1">{{ __('app.locations.coordinates') }}</h3>
                    @if($location->latitude !== null && $location->longitude !== null)
                        <p class="text-sm font-medium text-secondary-900 dark:text-white flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ number_format($location->latitude, 6) }}, {{ number_format($location->longitude, 6) }}
                        </p>
                    @else
                        <p class="text-sm font-medium text-secondary-500 dark:text-secondary-400">—</p>
                    @endif
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-secondary-400 uppercase tracking-wider mb-1">{{ __('app.locations.description') }}</h3>
                    <p class="text-sm font-medium text-secondary-900 dark:text-white whitespace-pre-line">{{ $location->description ?? '—' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Weather Panel --}}
    @if($location->latitude !== null && $location->longitude !== null)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Current Weather Panel --}}
            <div class="lg:col-span-1 bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm overflow-hidden transition-colors flex flex-col">
                <div class="px-6 py-4 border-b border-secondary-100 dark:border-secondary-800 bg-secondary-50 dark:bg-secondary-900/50">
                    <h2 class="text-sm font-semibold text-secondary-700 dark:text-secondary-300 flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                        </svg>
                        {{ __('app.locations.outside_weather') }}
                    </h2>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    @if($latestWeather)
                        <div class="space-y-6">
                            {{-- Weather Condition Header --}}
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-400 to-primary-600 dark:from-primary-600 dark:to-primary-850 flex items-center justify-center text-white shadow-md shadow-primary-500/10 flex-shrink-0">
                                    {{-- Weather icon dynamic depending on weather_code --}}
                                    @if(in_array($latestWeather->weather_code, [0, 1]))
                                        <svg class="w-10 h-10 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    @elseif(in_array($latestWeather->weather_code, [2, 3]))
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                        </svg>
                                    @elseif(in_array($latestWeather->weather_code, [45, 48]))
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                        </svg>
                                    @else
                                        <svg class="w-10 h-10 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-secondary-400 dark:text-secondary-500 uppercase tracking-wider">{{ __('app.locations.weather_condition') }}</p>
                                    <h3 class="text-base font-bold text-secondary-900 dark:text-white mt-0.5">{{ $latestWeather->weather_condition_label }}</h3>
                                </div>
                            </div>

                            {{-- Stats Grid --}}
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-secondary-50 dark:bg-secondary-800/40 rounded-xl p-4 border border-secondary-100 dark:border-secondary-800/60 transition-colors">
                                    <span class="text-[10px] font-bold text-secondary-400 dark:text-secondary-500 uppercase tracking-wider">{{ __('app.locations.outside_temp') }}</span>
                                    <p class="text-xl font-bold text-secondary-900 dark:text-white mt-1">{{ number_format($latestWeather->temperature, 1) }}°C</p>
                                </div>
                                <div class="bg-secondary-50 dark:bg-secondary-800/40 rounded-xl p-4 border border-secondary-100 dark:border-secondary-800/60 transition-colors">
                                    <span class="text-[10px] font-bold text-secondary-400 dark:text-secondary-500 uppercase tracking-wider">{{ __('app.locations.outside_humidity') }}</span>
                                    <p class="text-xl font-bold text-secondary-900 dark:text-white mt-1">{{ number_format($latestWeather->humidity, 0) }}%</p>
                                </div>
                                <div class="bg-secondary-50 dark:bg-secondary-800/40 rounded-xl p-4 border border-secondary-100 dark:border-secondary-800/60 transition-colors">
                                    <span class="text-[10px] font-bold text-secondary-400 dark:text-secondary-500 uppercase tracking-wider">{{ __('app.locations.solar_radiation') }}</span>
                                    <p class="text-xl font-bold text-secondary-900 dark:text-white mt-1">{{ number_format($latestWeather->solar_radiation, 0) }} <span class="text-xs font-normal text-secondary-400">W/m²</span></p>
                                </div>
                                <div class="bg-secondary-50 dark:bg-secondary-800/40 rounded-xl p-4 border border-secondary-100 dark:border-secondary-800/60 transition-colors">
                                    <span class="text-[10px] font-bold text-secondary-400 dark:text-secondary-500 uppercase tracking-wider">{{ __('app.locations.wind_speed') }}</span>
                                    <p class="text-xl font-bold text-secondary-900 dark:text-white mt-1">{{ number_format($latestWeather->wind_speed, 1) }} <span class="text-xs font-normal text-secondary-400">km/h</span></p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-secondary-100 dark:border-secondary-800 text-right">
                            <span class="text-[10px] text-secondary-400 font-mono">Last update: {{ $latestWeather->logged_at->timezone(config('iot.display_timezone'))->format('H:i:s d M Y') }}</span>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-12 text-secondary-400 flex-1">
                            <svg class="w-12 h-12 mb-2 text-secondary-300 dark:text-secondary-700 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                            </svg>
                            <p class="text-sm text-center text-secondary-500 px-4">{{ __('app.locations.no_weather_data') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Historical Logs Card --}}
            <div class="lg:col-span-2 bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm overflow-hidden transition-colors flex flex-col">
                <div class="px-6 py-4 border-b border-secondary-100 dark:border-secondary-800 bg-secondary-50 dark:bg-secondary-900/50 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-secondary-700 dark:text-secondary-300 flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Riwayat Cuaca (Recent Logs)
                    </h2>
                    <span class="px-2.5 py-0.5 bg-primary-100 dark:bg-primary-950/30 text-primary-800 dark:text-primary-400 text-xs font-semibold rounded-full">
                        {{ $weatherLogs->count() }} logs
                    </span>
                </div>
                <div class="p-6 flex-1 overflow-x-auto">
                    @if($weatherLogs->isEmpty())
                        <div class="flex flex-col items-center justify-center py-12 text-secondary-400 flex-1">
                            <svg class="w-12 h-12 mb-2 text-secondary-300 dark:text-secondary-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm text-center text-secondary-500">Belum ada riwayat data cuaca yang tercatat.</p>
                        </div>
                    @else
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="text-xs font-semibold text-secondary-400 dark:text-secondary-500 uppercase border-b border-secondary-100 dark:border-secondary-800">
                                    <th class="pb-3">Waktu</th>
                                    <th class="pb-3">Suhu</th>
                                    <th class="pb-3">Kelembaban</th>
                                    <th class="pb-3">Radiasi</th>
                                    <th class="pb-3">Angin</th>
                                    <th class="pb-3">Kondisi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-secondary-100 dark:divide-secondary-800/60 font-medium">
                                @foreach($weatherLogs as $log)
                                    <tr class="text-secondary-900 dark:text-secondary-200">
                                        <td class="py-3 font-mono text-xs text-secondary-500 dark:text-secondary-400">{{ $log->logged_at->timezone(config('iot.display_timezone'))->format('d M Y H:i') }}</td>
                                        <td class="py-3">{{ number_format($log->temperature, 1) }}°C</td>
                                        <td class="py-3">{{ number_format($log->humidity, 0) }}%</td>
                                        <td class="py-3 font-mono text-xs text-secondary-500 dark:text-secondary-400">{{ number_format($log->solar_radiation, 0) }} W/m²</td>
                                        <td class="py-3">{{ number_format($log->wind_speed, 1) }} km/h</td>
                                        <td class="py-3 text-xs"><span class="px-2 py-0.5 bg-secondary-100 dark:bg-secondary-800/80 rounded text-secondary-700 dark:text-secondary-300 font-semibold">{{ $log->weather_condition_label }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Plants and Experiments Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Active Plants --}}
        <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm overflow-hidden transition-colors flex flex-col">
            <div class="px-6 py-4 border-b border-secondary-100 dark:border-secondary-800 bg-secondary-50 dark:bg-secondary-900/50 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-secondary-700 dark:text-secondary-300 flex items-center gap-2">
                    <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                    {{ __('app.locations.active_plants') }}
                </h2>
                <span class="px-2.5 py-0.5 bg-primary-100 dark:bg-primary-950/30 text-primary-800 dark:text-primary-400 text-xs font-semibold rounded-full">
                    {{ $activePlants->count() }}
                </span>
            </div>
            <div class="p-6 flex-1">
                @if($activePlants->isEmpty())
                    <div class="flex flex-col items-center justify-center h-48 text-secondary-400">
                        <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                        <p class="text-sm">Tidak ada tanaman aktif di lokasi ini</p>
                    </div>
                @else
                    <div class="divide-y divide-secondary-100 dark:divide-secondary-800">
                        @foreach($activePlants as $plant)
                            <div class="py-3 flex items-center justify-between first:pt-0 last:pb-0">
                                <div>
                                    <h4 class="text-sm font-semibold text-secondary-900 dark:text-white">
                                        <a href="{{ route('plants.show', $plant) }}" class="hover:text-primary-600 dark:hover:text-primary-400">{{ $plant->species }}</a>
                                    </h4>
                                    <p class="text-xs text-secondary-400 mt-0.5">
                                        @if($plant->age) {{ $plant->age }} {{ __('app.plants.age_unit') }} @else Umur tidak diketahui @endif
                                        @if($plant->position) — {{ $plant->position }} @endif
                                    </p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $plant->getConditionBadgeClass() }}">
                                    {{ $plant->getConditionLabel() }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Conducted Experiments --}}
        <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm overflow-hidden transition-colors flex flex-col">
            <div class="px-6 py-4 border-b border-secondary-100 dark:border-secondary-800 bg-secondary-50 dark:bg-secondary-900/50 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-secondary-700 dark:text-secondary-300 flex items-center gap-2">
                    <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                    {{ __('app.locations.conducted_experiments') }}
                </h2>
                <span class="px-2.5 py-0.5 bg-primary-100 dark:bg-primary-950/30 text-primary-800 dark:text-primary-400 text-xs font-semibold rounded-full">
                    {{ $experiments->count() }}
                </span>
            </div>
            <div class="p-6 flex-1">
                @if($experiments->isEmpty())
                    <div class="flex flex-col items-center justify-center h-48 text-secondary-400">
                        <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                        <p class="text-sm">Tidak ada eksperimen di lokasi ini</p>
                    </div>
                @else
                    <div class="divide-y divide-secondary-100 dark:divide-secondary-800">
                        @foreach($experiments as $experiment)
                            <div class="py-3 flex items-center justify-between first:pt-0 last:pb-0">
                                <div>
                                    <h4 class="text-sm font-semibold text-secondary-900 dark:text-white">
                                        <a href="{{ route('experiments.show', $experiment) }}" class="hover:text-primary-600 dark:hover:text-primary-400">{{ $experiment->name }}</a>
                                    </h4>
                                    <p class="text-xs text-secondary-400 mt-0.5">
                                        Plants: <span class="font-medium">{{ $experiment->plants->pluck('species')->implode(', ') }}</span> — {{ $experiment->start_time->format('d M Y') }}
                                    </p>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $experiment->status_badge_class }}">
                                    {{ $experiment->status_label }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection
