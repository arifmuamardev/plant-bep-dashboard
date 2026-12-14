@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900">{{ $filterStatus === 'trash' ? 'Sampah Eksperimen' : 'Experiments' }}</h1>
            <p class="mt-1 text-sm text-secondary-500">{{ $filterStatus === 'trash' ? 'Daftar eksperimen yang telah dihapus' : __('app.experiments.subtitle') }}</p>
        </div>
        @if($filterStatus !== 'trash')
        <a href="{{ route('experiments.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Buat Eksperimen
        </a>
        @endif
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

    {{-- Stats --}}
    @if($filterStatus !== 'trash')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-secondary-200 shadow-sm px-5 py-4 flex items-center gap-4">
            <div class="w-10 h-10 bg-secondary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-secondary-500 font-medium uppercase tracking-wide">Total</p>
                <p class="text-2xl font-bold text-secondary-900">{{ $totalCount }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-secondary-200 shadow-sm px-5 py-4 flex items-center gap-4">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-secondary-500 font-medium uppercase tracking-wide">{{ __('app.experiments.status_running') }}</p>
                <p class="text-2xl font-bold text-secondary-900">{{ $runningCount }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-secondary-200 shadow-sm px-5 py-4 flex items-center gap-4">
            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-secondary-500 font-medium uppercase tracking-wide">{{ __('app.experiments.status_complete') }}</p>
                <p class="text-2xl font-bold text-secondary-900">{{ $completeCount }}</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Table Card --}}
    <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">

        {{-- Toolbar --}}
        <div class="px-5 py-4 border-b border-secondary-100 flex flex-col sm:flex-row sm:items-center gap-3">
            <form method="GET" action="{{ route('experiments.index') }}" class="flex flex-1 items-center gap-2 flex-wrap">
                @if($filterStatus)
                <input type="hidden" name="status" value="{{ $filterStatus }}">
                @endif
                {{-- Search --}}
                <div class="relative flex-1 min-w-[200px] max-w-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="{{ __('app.experiments.search_placeholder') }}"
                        class="w-full pl-9 pr-4 py-2 text-sm border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-secondary-50 placeholder-secondary-400">
                </div>
                @if($filterStatus !== 'trash')
                {{-- Status filter --}}
                <select name="status"
                    class="py-2 pl-3 pr-8 text-sm border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 bg-secondary-50 text-secondary-700">
                    <option value="">{{ __('app.common.all_status') }}</option>
                    <option value="not_started" {{ $filterStatus == 'not_started' ? 'selected' : '' }}>{{ __('app.experiments.status_not_started') }}</option>
                    <option value="running"     {{ $filterStatus == 'running'     ? 'selected' : '' }}>{{ __('app.experiments.status_running') }}</option>
                    <option value="complete"    {{ $filterStatus == 'complete'    ? 'selected' : '' }}>{{ __('app.experiments.status_complete') }}</option>
                </select>
                @endif
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Filter
                </button>
                @if($search || ($filterStatus && $filterStatus !== 'trash'))
                <a href="{{ route('experiments.index', ['status' => $filterStatus]) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-secondary-100 hover:bg-secondary-200 text-secondary-700 text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Reset
                </a>
                @endif
            </form>
            <div class="flex items-center gap-3">
                @if($filterStatus === 'trash')
                <a href="{{ route('experiments.index') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-secondary-100 hover:bg-secondary-200 text-secondary-700 text-sm font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Daftar Eksperimen
                </a>
                @else
                <a href="{{ route('experiments.index', ['status' => 'trash']) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-yellow-50 hover:bg-yellow-100 text-yellow-800 text-sm font-medium rounded-lg border border-yellow-200 transition-colors duration-150">
                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Sampah
                </a>
                @endif
                <p class="text-xs text-secondary-400 whitespace-nowrap">{{ $experiments->total() }} eksperimen</p>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-secondary-100">
                <thead>
                    <tr class="bg-secondary-50">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider w-10">#</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">Nama Eksperimen</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">Tanaman</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">Stimulus</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">Waktu Mulai</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">Durasi</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">Data Sensor</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-secondary-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-secondary-100">
                    @forelse($experiments as $exp)
                    <tr class="hover:bg-secondary-50 transition-colors duration-100">
                        <td class="px-5 py-4 text-sm text-secondary-400 font-mono">{{ $exp->id }}</td>
                        <td class="px-5 py-4">
                            <p class="text-sm font-semibold text-secondary-900">{{ $exp->name }}</p>
                            @if($exp->notes)
                            <p class="text-xs text-secondary-400 mt-0.5 truncate max-w-[180px]" title="{{ $exp->notes }}">{{ $exp->notes }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 bg-primary-100 rounded-md flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-secondary-700 block" title="{{ $exp->plants->pluck('species')->implode(', ') }}">
                                        @if($exp->plants->count() > 2)
                                            {{ $exp->plants->take(2)->pluck('species')->implode(', ') }}...
                                        @else
                                            {{ $exp->plants->pluck('species')->implode(', ') ?: '—' }}
                                        @endif
                                    </span>
                                    @if($exp->location)
                                        <span class="text-[10px] bg-secondary-100 text-secondary-600 dark:bg-secondary-800 dark:text-secondary-400 px-1 py-0.5 rounded inline-flex items-center gap-0.5 mt-0.5 font-semibold">
                                            📍 {{ $exp->location->name }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach($exp->stimuli as $s)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-secondary-100 text-secondary-700">
                                    {{ \App\Models\Experiment::allStimuli()[$s] ?? $s }}
                                </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-5 py-4 text-sm text-secondary-600 whitespace-nowrap">
                            {{ $exp->start_time->format('d/m/Y') }}<br>
                            <span class="text-xs text-secondary-400">{{ $exp->start_time->format('H:i:s') }}</span>
                        </td>
                        <td class="px-5 py-4 text-sm text-secondary-700 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $exp->duration }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1 text-sm font-semibold text-secondary-900">
                                <svg class="w-3.5 h-3.5 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                {{ number_format($exp->sensor_logs_count) }}
                            </span>
                            <p class="text-xs text-secondary-400">data log</p>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $exp->status_badge_class }}">
                                @if($exp->effective_status === 'running')
                                <span class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-1.5 animate-pulse"></span>
                                @endif
                                {{ $exp->status_label }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-1.5">
                                @if($filterStatus === 'trash')
                                    {{-- Restore --}}
                                    <form action="{{ route('experiments.restore', $exp->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            title="Pulihkan"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 text-xs font-medium rounded-md transition-colors duration-150">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89" />
                                            </svg>
                                            Pulihkan
                                        </button>
                                    </form>
                                    {{-- Hapus Permanen --}}
                                    <form action="{{ route('experiments.force-delete', $exp->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus eksperimen \'{{ addslashes($exp->name) }}\' secara permanen? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            title="Hapus Permanen"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 text-xs font-medium rounded-md transition-colors duration-150">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus Permanen
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('experiments.show', $exp) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-secondary-100 hover:bg-secondary-200 text-secondary-700 text-xs font-medium rounded-md transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Detail
                                    </a>
                                    <a href="{{ route('experiments.edit', $exp) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-primary-50 hover:bg-primary-100 text-primary-700 text-xs font-medium rounded-md transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('experiments.destroy', $exp) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus eksperimen \'{{ addslashes($exp->name) }}\'?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-medium rounded-md transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 bg-secondary-100 rounded-full flex items-center justify-center">
                                    <svg class="w-7 h-7 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                </div>
                                @if($search || $filterStatus)
                                    <p class="text-sm font-medium text-secondary-700">Tidak ada hasil yang cocok</p>
                                    <a href="{{ route('experiments.index', ['status' => $filterStatus]) }}" class="text-xs text-primary-600 hover:underline">Reset pencarian</a>
                                @else
                                    <p class="text-sm font-medium text-secondary-700">{{ $filterStatus === 'trash' ? 'Tempat sampah kosong.' : 'Belum ada eksperimen' }}</p>
                                    <p class="text-xs text-secondary-400">{{ $filterStatus === 'trash' ? 'Eksperimen yang Anda hapus akan muncul di sini.' : '' }}</p>
                                    @if($filterStatus !== 'trash')
                                    <a href="{{ route('experiments.create') }}"
                                        class="mt-1 inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary-600 hover:bg-primary-700 text-white text-xs font-medium rounded-lg transition-colors">
                                        Buat Eksperimen Pertama
                                    </a>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($experiments->hasPages())
        <div class="px-5 py-4 bg-secondary-50 border-t border-secondary-100">
            {{ $experiments->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
