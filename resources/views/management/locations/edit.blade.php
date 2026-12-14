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
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ __('app.locations.edit_title') }}</h1>
            <p class="mt-0.5 text-sm text-secondary-500 dark:text-secondary-400">Edit data lokasi fisik</p>
        </div>
    </div>

    <div class="max-w-xl">
        <form action="{{ route('locations.update', $location) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm overflow-hidden transition-colors">
                <div class="px-6 py-4 border-b border-secondary-100 dark:border-secondary-800 bg-secondary-50 dark:bg-secondary-900/50">
                    <h2 class="text-sm font-semibold text-secondary-700 dark:text-secondary-300 flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Informasi Lokasi Fisik
                    </h2>
                </div>
                <div class="p-6 space-y-5">

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-secondary-700 dark:text-secondary-300 mb-1.5">
                            {{ __('app.locations.name') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $location->name) }}"
                            placeholder="Contoh: Ruang Eksperimen A, Rumah Kaca B"
                            class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-secondary-950 border-secondary-300 dark:border-secondary-800 text-secondary-900 dark:text-white transition-colors
                                {{ $errors->has('name') ? 'border-red-400 bg-red-50 dark:bg-red-950/10' : 'border-secondary-300' }}"
                            required>
                        @error('name')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div>
                        <label for="address" class="block text-sm font-medium text-secondary-700 dark:text-secondary-300 mb-1.5">
                            {{ __('app.locations.address') }}
                        </label>
                        <input type="text" name="address" id="address" value="{{ old('address', $location->address) }}"
                            placeholder="Alamat lengkap lokasi fisik..."
                            class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-secondary-950 border-secondary-300 dark:border-secondary-800 text-secondary-900 dark:text-white transition-colors">
                    </div>

                    {{-- Coordinates --}}
                    <div>
                        <label class="block text-sm font-medium text-secondary-700 dark:text-secondary-300 mb-1">
                            {{ __('app.locations.coordinates') }}
                        </label>
                        <p class="text-xs text-secondary-400 mb-2">{{ __('app.locations.coordinates_help') }}</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="latitude" class="sr-only">Latitude</label>
                                <input type="number" name="latitude" id="latitude" value="{{ old('latitude', $location->latitude) }}" step="0.00000001" min="-90" max="90"
                                    placeholder="Latitude (e.g. 36.5684)"
                                    class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-secondary-950 border-secondary-300 dark:border-secondary-800 text-secondary-900 dark:text-white transition-colors
                                        {{ $errors->has('latitude') ? 'border-red-400 bg-red-50 dark:bg-red-950/10' : '' }}">
                                @error('latitude')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="longitude" class="sr-only">Longitude</label>
                                <input type="number" name="longitude" id="longitude" value="{{ old('longitude', $location->longitude) }}" step="0.00000001" min="-180" max="180"
                                    placeholder="Longitude (e.g. 136.6865)"
                                    class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-secondary-950 border-secondary-300 dark:border-secondary-800 text-secondary-900 dark:text-white transition-colors
                                        {{ $errors->has('longitude') ? 'border-red-400 bg-red-50 dark:bg-red-950/10' : '' }}">
                                @error('longitude')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="block text-sm font-medium text-secondary-700 dark:text-secondary-300 mb-1.5">
                            {{ __('app.locations.description') }}
                        </label>
                        <textarea name="description" id="description" rows="3"
                            placeholder="Catatan tambahan mengenai kondisi fisik lokasi, iklim, dll..."
                            class="w-full px-3.5 py-2.5 text-sm border border-secondary-300 dark:border-secondary-800 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-secondary-950 text-secondary-900 dark:text-white transition-colors resize-none">{{ old('description', $location->description) }}</textarea>
                    </div>

                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ __('app.common.save') }}
                </button>
                <a href="{{ route('locations.index') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-white dark:bg-secondary-900 border border-secondary-300 dark:border-secondary-800 hover:bg-secondary-50 dark:hover:bg-secondary-800 text-secondary-700 dark:text-secondary-300 text-sm font-medium rounded-lg transition-colors">
                    {{ __('app.common.cancel') }}
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
