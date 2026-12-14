@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900">{{ $status === 'trash' ? 'Sampah Tanaman' : __('app.plants.title') }}</h1>
            <p class="mt-1 text-sm text-secondary-500">{{ $status === 'trash' ? 'Daftar tanaman yang telah dihapus' : __('app.plants.subtitle') }}</p>
        </div>
        @if($status !== 'trash')
        <a href="{{ route('plants.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors duration-150">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            {{ __('app.plants.add') }}
        </a>
        @endif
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

    {{-- Stats Card --}}
    @if($status !== 'trash')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-secondary-200 shadow-sm px-5 py-4 flex items-center gap-4">
            <div class="flex-shrink-0 w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-secondary-500 font-medium uppercase tracking-wide">{{ __('app.plants.total') }}</p>
                <p class="text-2xl font-bold text-secondary-900">{{ $totalPlants }}</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Table Card --}}
    <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">

        {{-- Table Toolbar --}}
        <div class="px-5 py-4 border-b border-secondary-100 flex flex-col sm:flex-row sm:items-center gap-3">
            <form method="GET" action="{{ route('plants.index') }}" class="flex-1 flex items-center gap-2">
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
                        placeholder="{{ __('app.plants.search_placeholder') }}"
                        class="w-full pl-9 pr-4 py-2 text-sm border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-secondary-50 placeholder-secondary-400">
                </div>
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Cari
                </button>
                @if($search)
                <a href="{{ route('plants.index', ['status' => $status]) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-secondary-100 hover:bg-secondary-200 text-secondary-700 text-sm font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Reset
                </a>
                @endif
            </form>
            <div class="flex items-center gap-3">
                @if($status === 'trash')
                <a href="{{ route('plants.index') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-secondary-100 hover:bg-secondary-200 text-secondary-700 text-sm font-medium rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Daftar Tanaman
                </a>
                @else
                <a href="{{ route('plants.index', ['status' => 'trash']) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-yellow-50 hover:bg-yellow-100 text-yellow-800 text-sm font-medium rounded-lg border border-yellow-200 transition-colors duration-150">
                    <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Sampah
                </a>
                @endif
                <p class="text-xs text-secondary-400 whitespace-nowrap">
                    {{ $plants->total() }} {{ __('app.common.data') }} {{ __('app.common.showing') }}
                </p>
            </div>
        </div>

        {{-- Search Result Info --}}
        @if($search)
        <div class="px-5 py-2 bg-primary-50 border-b border-primary-100 text-sm text-primary-700">
            {{ __('app.common.showing') }}: <span class="font-semibold">"{{ $search }}"</span>
        </div>
        @endif

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-secondary-100">
                <thead>
                    <tr class="bg-secondary-50">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider w-12">#</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">{{ __('app.plants.species') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">{{ __('app.plants.age') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">{{ __('app.plants.condition') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">{{ __('app.plants.electrode_position') }}</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 uppercase tracking-wider">{{ __('app.plants.position') }}</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-secondary-500 uppercase tracking-wider">{{ __('app.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-secondary-100">
                    @forelse($plants as $plant)
                    <tr class="hover:bg-secondary-50 transition-colors duration-100">
                        <td class="px-5 py-4 text-sm text-secondary-400 font-mono">{{ $plant->id }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold text-secondary-900">{{ $plant->species }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-sm text-secondary-600">
                            @if($plant->age)
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $plant->age }} {{ __('app.plants.age_unit') }}
                                </span>
                            @else
                                <span class="text-secondary-300">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $plant->getConditionBadgeClass() }}">
                                {{ $plant->getConditionLabel() }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-sm text-secondary-600 max-w-[180px] truncate" title="{{ $plant->electrode_position }}">
                            {{ $plant->electrode_position ?? '—' }}
                        </td>
                        <td class="px-5 py-4 text-sm text-secondary-600">
                            @if($plant->location)
                                <span class="inline-flex items-center gap-1 font-semibold text-primary-700 dark:text-primary-400" title="{{ $plant->location->name }}">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $plant->location->name }}
                                </span>
                                @if($plant->position)
                                    <span class="block text-xs text-secondary-400 font-normal mt-0.5">{{ $plant->position }}</span>
                                @endif
                            @elseif($plant->position)
                                <span class="inline-flex items-center gap-1 text-secondary-500">
                                    {{ $plant->position }}
                                </span>
                            @else
                                <span class="text-secondary-300">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-1.5">
                                @if($status === 'trash')
                                    {{-- Restore --}}
                                    <form action="{{ route('plants.restore', $plant->id) }}" method="POST" class="inline">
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
                                    <form action="{{ route('plants.force-delete', $plant->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus tanaman \'{{ addslashes($plant->species) }}\' secara permanen? Tindakan ini tidak dapat dibatalkan.')">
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
                                    {{-- Detail --}}
                                    <a href="{{ route('plants.show', $plant) }}"
                                        title="Lihat Detail"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-secondary-100 hover:bg-secondary-200 text-secondary-700 text-xs font-medium rounded-md transition-colors duration-150">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Detail
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ route('plants.edit', $plant) }}"
                                        title="Edit"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-primary-50 hover:bg-primary-100 text-primary-700 text-xs font-medium rounded-md transition-colors duration-150">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </a>
                                    {{-- Hapus --}}
                                    <form action="{{ route('plants.destroy', $plant) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus tanaman \'{{ addslashes($plant->species) }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            title="Hapus"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-medium rounded-md transition-colors duration-150">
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
                        <td colspan="7" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 bg-secondary-100 rounded-full flex items-center justify-center">
                                    <svg class="w-7 h-7 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                    </svg>
                                </div>
                                @if($search)
                                    <p class="text-sm font-medium text-secondary-700">Tidak ada hasil untuk "{{ $search }}"</p>
                                    <p class="text-xs text-secondary-400">{{ __('app.common.no_data') }}</p>
                                    <a href="{{ route('plants.index', ['status' => $status]) }}" class="mt-1 text-xs text-primary-600 hover:underline">{{ __('app.common.reset') }}</a>
                                @else
                                    <p class="text-sm font-medium text-secondary-700">{{ $status === 'trash' ? 'Tempat sampah kosong.' : __('app.plants.empty') }}</p>
                                    <p class="text-xs text-secondary-400">{{ $status === 'trash' ? 'Tanaman yang Anda hapus akan muncul di sini.' : __('app.plants.empty') }}</p>
                                    @if($status !== 'trash')
                                    <a href="{{ route('plants.create') }}"
                                        class="mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary-600 hover:bg-primary-700 text-white text-xs font-medium rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        {{ __('app.plants.add') }}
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
        @if($plants->hasPages())
        <div class="px-5 py-4 bg-secondary-50 border-t border-secondary-100">
            {{ $plants->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
