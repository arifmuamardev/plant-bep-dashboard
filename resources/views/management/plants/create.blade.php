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
        <div>
            <h1 class="text-2xl font-bold text-secondary-900">Tambah Tanaman Baru</h1>
            <p class="mt-0.5 text-sm text-secondary-500">Isi data tanaman yang akan dipasang sensor</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="max-w-2xl">
        <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-secondary-100 bg-secondary-50">
                <h2 class="text-sm font-semibold text-secondary-700 flex items-center gap-2">
                    <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Informasi Tanaman
                </h2>
            </div>

            <form action="{{ route('plants.store') }}" method="POST" class="p-6 space-y-5">
                @csrf

                {{-- Species --}}
                <div>
                    <label for="species" class="block text-sm font-medium text-secondary-700 mb-1.5">
                        Spesies <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="species" id="species" value="{{ old('species') }}"
                        placeholder="Contoh: Tomat Cherry, Cabai Rawit..."
                        class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors
                            {{ $errors->has('species') ? 'border-red-400 bg-red-50' : 'border-secondary-300 bg-white' }}"
                        required>
                    @error('species')
                    <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Age & Condition --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="age" class="block text-sm font-medium text-secondary-700 mb-1.5">
                            Umur <span class="text-secondary-400 font-normal">(tahun)</span>
                        </label>
                        <input type="number" name="age" id="age" value="{{ old('age') }}" min="0"
                            placeholder="0"
                            class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors
                                {{ $errors->has('age') ? 'border-red-400 bg-red-50' : 'border-secondary-300 bg-white' }}">
                        @error('age')
                        <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    <div>
                        <label for="condition" class="block text-sm font-medium text-secondary-700 mb-1.5">
                            Kondisi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="condition" id="condition" 
                            class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors
                                {{ $errors->has('age') ? 'border-red-400 bg-red-50' : 'border-secondary-300 bg-white' }}">
                        @error('condition')
                        <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>
                </div>

                {{-- Electrode Position --}}
                <div>
                    <label for="electrode_position" class="block text-sm font-medium text-secondary-700 mb-1.5">
                        Posisi Elektroda
                    </label>
                    <input type="text" name="electrode_position" id="electrode_position" value="{{ old('electrode_position') }}"
                        placeholder="Contoh: Batang utama, 30cm dari tanah"
                        class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors
                            {{ $errors->has('electrode_position') ? 'border-red-400 bg-red-50' : 'border-secondary-300 bg-white' }}">
                    @error('electrode_position')
                    <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Physical Location --}}
                <div>
                    <label for="location_id" class="block text-sm font-medium text-secondary-700 mb-1.5">
                        Lokasi Fisik
                    </label>
                    <select name="location_id" id="location_id"
                        class="w-full px-3.5 py-2.5 text-sm border border-secondary-300 bg-white rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors
                            {{ $errors->has('location_id') ? 'border-red-400 bg-red-50' : 'border-secondary-300' }}">
                        <option value="">Pilih lokasi fisik...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('location_id')
                    <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Position --}}
                <div>
                    <label for="position" class="block text-sm font-medium text-secondary-700 mb-1.5">
                        Lokasi
                    </label>
                    <input type="text" name="position" id="position" value="{{ old('position') }}"
                        placeholder="Contoh: Greenhouse A, Baris 3"
                        class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors
                            {{ $errors->has('position') ? 'border-red-400 bg-red-50' : 'border-secondary-300 bg-white' }}">
                    @error('position')
                    <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3 pt-2 border-t border-secondary-100">
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Tanaman
                    </button>
                    <a href="{{ route('plants.index') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-secondary-300 hover:bg-secondary-50 text-secondary-700 text-sm font-medium rounded-lg transition-colors duration-150">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection