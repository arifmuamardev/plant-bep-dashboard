@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('plants.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 bg-white border border-secondary-200 rounded-lg text-secondary-500 hover:text-secondary-700 hover:bg-secondary-50 shadow-sm transition-colors duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-secondary-900">Detail Tanaman</h1>
            <p class="mt-0.5 text-sm text-secondary-500">Informasi lengkap data tanaman</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('plants.edit', $plant) }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit
            </a>
            <form action="{{ route('plants.destroy', $plant) }}" method="POST" class="inline"
                onsubmit="return confirm('Yakin ingin menghapus tanaman \'{{ addslashes($plant->species) }}\'?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-red-300 hover:bg-red-50 text-red-600 text-sm font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="max-w-3xl space-y-4">

        {{-- Identity Card --}}
        <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 flex items-center gap-4">
                <div class="flex-shrink-0 w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 class="text-xl font-bold text-secondary-900">{{ $plant->species }}</h2>
                    <div class="mt-1 flex items-center gap-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $plant->getConditionBadgeClass() }}">
                            {{ $plant->getConditionLabel() }}
                        </span>
                        <span class="text-xs text-secondary-400 font-mono">ID #{{ $plant->id }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail Grid --}}
        <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-secondary-100 bg-secondary-50">
                <h3 class="text-sm font-semibold text-secondary-700">Informasi Detail</h3>
            </div>
            <div class="divide-y divide-secondary-100">

                <div class="px-6 py-4 flex items-start gap-4">
                    <div class="flex-shrink-0 w-8 h-8 bg-secondary-100 rounded-lg flex items-center justify-center mt-0.5">
                        <svg class="w-4 h-4 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide">Umur Tanaman</p>
                        <p class="mt-0.5 text-sm font-semibold text-secondary-900">
                            {{ $plant->age ? $plant->age . ' tahun' : '—' }}
                        </p>
                    </div>
                </div>

                <div class="px-6 py-4 flex items-start gap-4">
                    <div class="flex-shrink-0 w-8 h-8 bg-secondary-100 rounded-lg flex items-center justify-center mt-0.5">
                        <svg class="w-4 h-4 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide">Posisi Elektroda</p>
                        <p class="mt-0.5 text-sm font-semibold text-secondary-900">
                            {{ $plant->electrode_position ?? '—' }}
                        </p>
                    </div>
                </div>

                <div class="px-6 py-4 flex items-start gap-4">
                    <div class="flex-shrink-0 w-8 h-8 bg-secondary-100 rounded-lg flex items-center justify-center mt-0.5">
                        <svg class="w-4 h-4 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-secondary-400 uppercase tracking-wide">Lokasi Fisik</p>
                        <p class="mt-0.5 text-sm font-semibold text-secondary-900">
                            @if($plant->location)
                                <a href="{{ route('locations.show', $plant->location) }}" class="text-primary-600 hover:underline">
                                    {{ $plant->location->name }}
                                </a>
                            @else
                                <span class="text-secondary-400">Belum diatur</span>
                            @endif
                        </p>
                        @if($plant->position)
                            <p class="mt-1 text-xs text-secondary-400">Sub-Posisi: {{ $plant->position }}</p>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        {{-- Biography Timeline --}}
        <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-secondary-100 bg-secondary-50 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-secondary-700">Biografi & Riwayat Linimasa Tanaman</h3>
                    <p class="text-xs text-secondary-400 mt-0.5">Semua pergerakan lokasi, perubahan kondisi, dan partisipasi eksperimen dari spesimen ini</p>
                </div>
                <span class="px-2.5 py-0.5 bg-primary-50 text-primary-700 rounded-full text-xs font-bold font-mono">
                    {{ $plant->historyLogs->count() }} Peristiwa
                </span>
            </div>
            
            <div class="p-6">
                @if($plant->historyLogs->isEmpty())
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 text-secondary-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm text-secondary-400">Belum ada linimasa terekam untuk tanaman ini.</p>
                    </div>
                @else
                    <div class="relative border-l border-secondary-200 ml-4 pl-6 space-y-6">
                        @foreach($plant->historyLogs as $log)
                            <div class="relative">
                                {{-- Timeline Dot / Icon --}}
                                <span class="absolute -left-[34px] top-1.5 flex items-center justify-center w-6 h-6 rounded-full ring-4 ring-white shadow-sm
                                    @if($log->event_type === 'created') bg-emerald-500 text-white
                                    @elseif($log->event_type === 'location_changed') bg-blue-500 text-white
                                    @elseif($log->event_type === 'condition_changed') bg-amber-500 text-white
                                    @elseif($log->event_type === 'experiment_assigned') bg-violet-500 text-white
                                    @else bg-secondary-500 text-white
                                    @endif">
                                    
                                    @if($log->event_type === 'created')
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                        </svg>
                                    @elseif($log->event_type === 'location_changed')
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    @elseif($log->event_type === 'condition_changed')
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    @elseif($log->event_type === 'experiment_assigned')
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.22a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                        </svg>
                                    @else
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    @endif
                                </span>
                                
                                {{-- Card body --}}
                                <div class="bg-secondary-50 border border-secondary-100 rounded-lg p-4 transition-all hover:bg-white hover:shadow-sm">
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="text-[10px] font-bold tracking-wide uppercase
                                            @if($log->event_type === 'created') text-emerald-600
                                            @elseif($log->event_type === 'location_changed') text-blue-600
                                            @elseif($log->event_type === 'condition_changed') text-amber-600
                                            @elseif($log->event_type === 'experiment_assigned') text-violet-600
                                            @else text-secondary-600
                                            @endif">
                                            
                                            @if($log->event_type === 'created') Pembuatan Spesimen
                                            @elseif($log->event_type === 'location_changed') Perpindahan Lokasi
                                            @elseif($log->event_type === 'condition_changed') Pembaruan Kesehatan
                                            @elseif($log->event_type === 'experiment_assigned') Alokasi Eksperimen
                                            @else Perubahan Data
                                            @endif
                                        </span>
                                        <span class="text-[10px] text-secondary-400 font-medium">
                                            {{ $log->logged_at ? $log->logged_at->diffForHumans() : $log->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-secondary-600 mt-2 font-medium leading-relaxed">
                                        {{ $log->description }}
                                    </p>
                                    <div class="mt-2.5 flex items-center gap-1.5 text-[9px] text-secondary-400 font-mono">
                                        <svg class="w-3.5 h-3.5 text-secondary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ ($log->logged_at ?? $log->created_at)->format('d M Y - H:i:s') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    window.plantId = {{ $plant->id }};
</script>
@endpush
