@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ $status === 'trash' ? 'Sampah Lokasi' : __('app.locations.title') }}</h1>
            <p class="mt-1 text-sm text-secondary-500 dark:text-secondary-400">{{ $status === 'trash' ? 'Daftar lokasi yang telah dihapus' : __('app.locations.subtitle') }}</p>
        </div>
        @if($status !== 'trash')
        <a href="{{ route('locations.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            {{ __('app.locations.add') }}
        </a>
        @endif
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
    <div class="flex items-center gap-3 bg-primary-50 dark:bg-primary-950/20 border border-primary-200 dark:border-primary-900 text-primary-800 dark:text-primary-300 px-4 py-3 rounded-lg">
        <svg class="w-5 h-5 flex-shrink-0 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif

    {{-- Stats Card --}}
    @if($status !== 'trash')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm px-5 py-4 flex items-center gap-4 transition-colors">
            <div class="flex-shrink-0 w-10 h-10 bg-primary-100 dark:bg-primary-950/30 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-secondary-500 dark:text-secondary-400 font-medium uppercase tracking-wide">{{ __('app.locations.total') }}</p>
                <p class="text-2xl font-bold text-secondary-900 dark:text-white">{{ $totalLocations }}</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Table Card --}}
    <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm overflow-hidden transition-colors">

        {{-- Table Toolbar --}}
        <div class="px-5 py-4 border-b border-secondary-100 dark:border-secondary-800 flex flex-col sm:flex-row sm:items-center gap-3">
            <form method="GET" action="{{ route('locations.index') }}" class="flex-1 flex items-center gap-2">
                @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <div class="relative flex-1 max-w-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="{{ __('app.locations.search_placeholder') }}"
                        class="w-full pl-9 pr-4 py-2 text-sm border border-secondary-300 dark:border-secondary-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-secondary-50 dark:bg-secondary-950 placeholder-secondary-400 text-secondary-900 dark:text-white transition-colors">
                </div>
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    {{ __('app.common.search') }}
                </button>
                @if($search)
                <a href="{{ route('locations.index', ['status' => $status]) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-secondary-100 hover:bg-secondary-200 dark:bg-secondary-800 dark:hover:bg-secondary-700 text-secondary-700 dark:text-secondary-300 text-sm font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ __('app.common.reset') }}
                </a>
                @endif
            </form>
            <div class="flex items-center gap-3">
                @if($status === 'trash')
                <a href="{{ route('locations.index') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-secondary-100 hover:bg-secondary-200 dark:bg-secondary-800 dark:hover:bg-secondary-700 text-secondary-700 dark:text-secondary-300 text-sm font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Daftar Lokasi
                </a>
                @else
                <a href="{{ route('locations.index', ['status' => 'trash']) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-yellow-50 hover:bg-yellow-100 dark:bg-yellow-950/20 hover:dark:bg-yellow-950/30 text-yellow-800 dark:text-yellow-400 text-sm font-medium rounded-lg border border-yellow-200 dark:border-yellow-900 transition-colors duration-150">
                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Sampah
                </a>
                @endif
                <p class="text-xs text-secondary-400 whitespace-nowrap">
                    {{ $locations->total() }} {{ __('app.common.data') }}
                </p>
            </div>
        </div>

        {{-- Search Result Info --}}
        @if($search)
        <div class="px-5 py-2 bg-primary-50 dark:bg-primary-950/20 border-b border-primary-100 dark:border-primary-900 text-sm text-primary-700 dark:text-primary-300">
            {{ __('app.common.showing') }}: <span class="font-semibold">"{{ $search }}"</span>
        </div>
        @endif

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-secondary-100 dark:divide-secondary-800">
                <thead>
                    <tr class="bg-secondary-50 dark:bg-secondary-900/50">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider w-12">#</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.locations.name') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.locations.address') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.locations.coordinates') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.locations.description') }}</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-secondary-100 dark:divide-secondary-800">
                    @forelse($locations as $location)
                    <tr class="hover:bg-secondary-50 dark:hover:bg-secondary-800/30 transition-colors duration-100">
                        <td class="px-5 py-4 text-sm text-secondary-400 font-mono">{{ $location->id }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 w-8 h-8 bg-primary-100 dark:bg-primary-950/30 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold text-secondary-900 dark:text-white">{{ $location->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-sm text-secondary-600 dark:text-secondary-400 max-w-[200px] truncate" title="{{ $location->address }}">
                            {{ $location->address ?? '—' }}
                        </td>
                        <td class="px-5 py-4 text-sm text-secondary-600 dark:text-secondary-400 whitespace-nowrap">
                            @if($location->latitude && $location->longitude)
                                <span class="font-mono text-xs bg-secondary-100 dark:bg-secondary-800 text-secondary-700 dark:text-secondary-300 px-1.5 py-0.5 rounded">
                                    {{ number_format($location->latitude, 4) }}, {{ number_format($location->longitude, 4) }}
                                </span>
                            @else
                                <span class="text-secondary-300">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-sm text-secondary-500 dark:text-secondary-400 max-w-[250px] truncate" title="{{ $location->description }}">
                            {{ $location->description ?? '—' }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-1.5">
                                @if($status === 'trash')
                                    {{-- Restore --}}
                                    <form action="{{ route('locations.restore', $location->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            title="Pulihkan"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-green-50 hover:bg-green-100 dark:bg-green-950/20 hover:dark:bg-green-950/30 text-green-700 dark:text-green-400 text-xs font-medium rounded-md transition-colors duration-150">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89" />
                                            </svg>
                                            Pulihkan
                                        </button>
                                    </form>
                                    {{-- Hapus Permanen --}}
                                    <form action="{{ route('locations.force-delete', $location->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus lokasi \'{{ addslashes($location->name) }}\' secara permanen? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            title="Hapus Permanen"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-red-100 hover:bg-red-200 dark:bg-red-950/20 hover:dark:bg-red-950/30 text-red-700 dark:text-red-400 text-xs font-medium rounded-md transition-colors duration-150">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus Permanen
                                        </button>
                                    </form>
                                @else
                                    {{-- Detail --}}
                                    <a href="{{ route('locations.show', $location) }}"
                                        title="Lihat Detail"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-secondary-100 hover:bg-secondary-200 dark:bg-secondary-800 dark:hover:bg-secondary-700 text-secondary-700 dark:text-secondary-300 text-xs font-medium rounded-md transition-colors duration-150">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Detail
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ route('locations.edit', $location) }}"
                                        title="Edit"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-primary-50 hover:bg-primary-100 dark:bg-primary-950/20 hover:dark:bg-primary-950/30 text-primary-700 dark:text-primary-400 text-xs font-medium rounded-md transition-colors duration-150">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>
                                    {{-- Hapus --}}
                                    <form action="{{ route('locations.destroy', $location) }}" method="POST" class="inline"
                                        onsubmit="return confirm('{{ __('app.locations.confirm_delete', ['name' => addslashes($location->name)]) }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            title="Hapus"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-red-50 hover:bg-red-100 dark:bg-red-950/10 hover:dark:bg-red-950/20 text-red-600 dark:text-red-400 text-xs font-medium rounded-md transition-colors duration-150">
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
                        <td colspan="5" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 bg-secondary-100 dark:bg-secondary-800 rounded-full flex items-center justify-center">
                                    <svg class="w-7 h-7 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    </svg>
                                </div>
                                @if($search)
                                    <p class="text-sm font-medium text-secondary-700 dark:text-secondary-300">Tidak ada hasil untuk "{{ $search }}"</p>
                                    <p class="text-xs text-secondary-400">{{ __('app.common.no_data') }}</p>
                                    <a href="{{ route('locations.index', ['status' => $status]) }}" class="mt-1 text-xs text-primary-600 dark:text-primary-400 hover:underline">{{ __('app.common.reset') }}</a>
                                @else
                                    <p class="text-sm font-medium text-secondary-700 dark:text-secondary-300">{{ $status === 'trash' ? 'Tempat sampah kosong.' : __('app.locations.empty') }}</p>
                                    <p class="text-xs text-secondary-400">{{ $status === 'trash' ? 'Lokasi yang Anda hapus akan muncul di sini.' : __('app.locations.empty') }}</p>
                                    @if($status !== 'trash')
                                    <a href="{{ route('locations.create') }}"
                                        class="mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary-600 hover:bg-primary-700 text-white text-xs font-medium rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        {{ __('app.locations.add') }}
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

        {{-- Pagination --}}
        @if($locations->hasPages())
        <div class="px-5 py-4 bg-secondary-50 dark:bg-secondary-900/50 border-t border-secondary-100 dark:border-secondary-800">
            {{ $locations->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
