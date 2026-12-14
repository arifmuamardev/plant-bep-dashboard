@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('experiments.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 bg-white border border-secondary-200 rounded-lg text-secondary-500 hover:text-secondary-700 hover:bg-secondary-50 shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-secondary-900">Buat Eksperimen Baru</h1>
            <p class="mt-0.5 text-sm text-secondary-500">Atur parameter eksperimen sensor IoT</p>
        </div>
    </div>

    <div class="max-w-3xl">
        <form action="{{ route('experiments.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Basic Info --}}
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-secondary-100 bg-secondary-50">
                    <h2 class="text-sm font-semibold text-secondary-700 flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Informasi Dasar
                    </h2>
                </div>
                <div class="p-6 space-y-5">

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-secondary-700 mb-1.5">
                            Nama Eksperimen <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            placeholder="Contoh: Uji Respons Suhu Tomat #1"
                            class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors
                                {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-secondary-300' }}"
                            required>
                        @error('name')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Plants Configurator --}}
                    <div class="col-span-1 md:col-span-2 bg-secondary-50/50 rounded-xl p-5 border border-secondary-200">
                        <div class="flex items-center justify-between border-b border-secondary-200 pb-3 mb-4 flex-wrap gap-2">
                            <div>
                                <h3 class="text-sm font-semibold text-secondary-800">Konfigurasi Tanaman & Channel</h3>
                                <p class="text-[11px] text-secondary-400 mt-0.5">Pilih tanaman yang terhubung dan tentukan channel sensor (Maks 8 tanaman)</p>
                            </div>
                            <button type="button" id="btn-add-plant" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold rounded-lg shadow-sm transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Tambah Tanaman
                            </button>
                        </div>

                        {{-- Plant List Container --}}
                        <div id="plants-config-container" class="space-y-3">
                            {{-- Rows will be dynamically appended here --}}
                        </div>

                        {{-- Validation Warnings --}}
                        <div id="plants-error-warning" class="hidden mt-3 p-3 bg-red-50 border border-red-200 rounded-lg flex items-center gap-2 text-xs text-red-700">
                            <svg class="w-4 h-4 flex-shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span id="plants-error-text"></span>
                        </div>
                        @error('plants')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Location --}}
                    <div>
                        <label for="location_id" class="block text-sm font-medium text-secondary-700 mb-1.5">
                            Lokasi Eksperimen <span class="text-red-500">*</span>
                        </label>
                        <select name="location_id" id="location_id"
                            class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white border-secondary-300 transition-colors {{ $errors->has('location_id') ? 'border-red-400' : '' }}"
                            required>
                            <option value="">Pilih lokasi...</option>
                            @foreach($locations as $loc)
                            <option value="{{ $loc->id }}"
                                {{ old('location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('location_id')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label for="notes" class="block text-sm font-medium text-secondary-700 mb-1.5">
                            Catatan <span class="text-secondary-400 font-normal">(opsional)</span>
                        </label>
                        <textarea name="notes" id="notes" rows="3"
                            placeholder="Deskripsi singkat tujuan eksperimen..."
                            class="w-full px-3.5 py-2.5 text-sm border border-secondary-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors resize-none">{{ old('notes') }}</textarea>
                    </div>

                </div>
            </div>

            {{-- Stimuli --}}
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-secondary-100 bg-secondary-50">
                    <h2 class="text-sm font-semibold text-secondary-700 flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        Stimulus <span class="text-red-500">*</span>
                        <span class="ml-auto text-xs font-normal text-secondary-400">Pilih minimal 1</span>
                    </h2>
                </div>
                <div class="p-6">
                    @error('stimuli')
                        <p class="mb-3 text-xs text-red-500 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                            {{ $message }}
                        </p>
                    @enderror
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                        @php
                            $stimulusIcons = [
                                'panas'      => ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'color' => 'red'],
                                'cahaya'     => ['icon' => 'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z', 'color' => 'yellow'],
                                'kelembapan' => ['icon' => 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z', 'color' => 'blue'],
                                'angin'      => ['icon' => 'M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z', 'color' => 'cyan'],
                                'movement'   => ['icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6', 'color' => 'purple'],
                            ];
                            $colorMap = [
                                'red'    => ['bg' => 'bg-red-50',    'border' => 'border-red-300',    'text' => 'text-red-700',    'icon' => 'text-red-500',    'checked' => 'bg-red-500'],
                                'yellow' => ['bg' => 'bg-yellow-50', 'border' => 'border-yellow-300', 'text' => 'text-yellow-700', 'icon' => 'text-yellow-500', 'checked' => 'bg-yellow-500'],
                                'blue'   => ['bg' => 'bg-blue-50',   'border' => 'border-blue-300',   'text' => 'text-blue-700',   'icon' => 'text-blue-500',   'checked' => 'bg-blue-500'],
                                'cyan'   => ['bg' => 'bg-cyan-50',   'border' => 'border-cyan-300',   'text' => 'text-cyan-700',   'icon' => 'text-cyan-500',   'checked' => 'bg-cyan-500'],
                                'purple' => ['bg' => 'bg-purple-50', 'border' => 'border-purple-300', 'text' => 'text-purple-700', 'icon' => 'text-purple-500', 'checked' => 'bg-purple-500'],
                            ];
                        @endphp
                        @foreach($stimuli as $key => $label)
                        @php
                            $meta  = $stimulusIcons[$key];
                            $c     = $colorMap[$meta['color']];
                            $checked = in_array($key, old('stimuli', []));
                        @endphp
                        <label class="stimulus-card relative cursor-pointer select-none">
                            <input type="checkbox" name="stimuli[]" value="{{ $key }}"
                                class="sr-only stimulus-checkbox" {{ $checked ? 'checked' : '' }}>
                            <div class="stimulus-box flex flex-col items-center gap-2 p-4 rounded-xl border-2 transition-all duration-150
                                {{ $checked ? $c['bg'].' '.$c['border'] : 'border-secondary-200 bg-white hover:border-secondary-300' }}">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center
                                    {{ $checked ? $c['bg'] : 'bg-secondary-100' }}">
                                    <svg class="w-5 h-5 {{ $checked ? $c['icon'] : 'text-secondary-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $meta['icon'] }}" />
                                    </svg>
                                </div>
                                <span class="text-xs font-semibold {{ $checked ? $c['text'] : 'text-secondary-600' }}">{{ $label }}</span>
                                <div class="absolute top-2 right-2 w-4 h-4 rounded-full border-2 flex items-center justify-center transition-all
                                    {{ $checked ? $c['checked'].' border-transparent' : 'border-secondary-300 bg-white' }}">
                                    @if($checked)
                                    <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                    @endif
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Time Window --}}
            <div class="bg-white rounded-xl border border-secondary-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-secondary-100 bg-secondary-50">
                    <h2 class="text-sm font-semibold text-secondary-700 flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Rentang Waktu
                    </h2>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- Start --}}
                    <div>
                        <label for="start_time" class="block text-sm font-medium text-secondary-700 mb-1.5">
                            Waktu Mulai <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" name="start_time" id="start_time"
                            value="{{ old('start_time') }}"
                            step="1"
                            class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors
                                {{ $errors->has('start_time') ? 'border-red-400 bg-red-50' : 'border-secondary-300' }}"
                            required>
                        @error('start_time')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- End --}}
                    <div>
                        <label for="end_time" class="block text-sm font-medium text-secondary-700 mb-1.5">
                            Waktu Selesai <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" name="end_time" id="end_time"
                            value="{{ old('end_time') }}"
                            step="1"
                            class="w-full px-3.5 py-2.5 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors
                                {{ $errors->has('end_time') ? 'border-red-400 bg-red-50' : 'border-secondary-300' }}"
                            required>
                        @error('end_time')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Duration preview --}}
                    <div class="sm:col-span-2">
                        <div id="duration-preview" class="hidden items-center gap-2 px-4 py-2.5 bg-primary-50 border border-primary-200 rounded-lg text-sm text-primary-700">
                            <svg class="w-4 h-4 text-primary-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Durasi: <span id="duration-text" class="font-semibold"></span>
                        </div>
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
                    Simpan Eksperimen
                </button>
                <a href="{{ route('experiments.index') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-secondary-300 hover:bg-secondary-50 text-secondary-700 text-sm font-medium rounded-lg transition-colors">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection

@push('scripts')
{{-- Select2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<style>
    .select2-container--default .select2-selection--single {
        height: 42px;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        padding: 0 0.875rem;
        font-size: 0.875rem;
        background-color: #fff;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #374151;
        line-height: normal;
        padding: 0;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px;
        right: 10px;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #059669;
        box-shadow: 0 0 0 2px rgba(5,150,105,0.2);
        outline: none;
    }
    .select2-dropdown {
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        font-size: 0.875rem;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #059669;
    }
    .select2-search--dropdown .select2-search__field {
        border: 1px solid #d1d5db;
        border-radius: 0.375rem;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }
</style>
<script>
$(document).ready(function () {
    // Select2 and Multi-Plant Logic
    const allPlants = @json($plants);
    let rowIndex = 0;

    function addPlantRow(selectedPlantId = '', selectedChannel = '') {
        const container = $('#plants-config-container');
        const currentRowsCount = container.children().length;
        if (currentRowsCount >= 8) {
            alert('Maksimal 8 tanaman dapat ditambahkan.');
            return;
        }

        if (!selectedChannel) {
            const usedChannels = [];
            $('.channel-select').each(function() {
                if ($(this).val()) usedChannels.push(parseInt($(this).val()));
            });
            for (let i = 1; i <= 8; i++) {
                if (!usedChannels.includes(i)) {
                    selectedChannel = i;
                    break;
                }
            }
        }

        const rowId = `plant-row-${rowIndex}`;
        
        let plantOptions = '<option value="">Pilih tanaman...</option>';
        allPlants.forEach(plant => {
            const isSel = selectedPlantId == plant.id ? 'selected' : '';
            plantOptions += `<option value="${plant.id}" ${isSel} data-condition="${plant.condition}" data-position="${plant.position}">${plant.species}</option>`;
        });

        let channelOptions = '';
        for (let ch = 1; ch <= 8; ch++) {
            const isSel = selectedChannel == ch ? 'selected' : '';
            channelOptions += `<option value="${ch}" ${isSel}>Channel ${ch}</option>`;
        }

        const rowHtml = `
            <div id="${rowId}" class="plant-row flex flex-col sm:flex-row items-stretch sm:items-center gap-3 p-3.5 bg-white rounded-xl border border-secondary-200 shadow-sm transition-all">
                <div class="flex-1">
                    <label class="block text-[10px] font-bold text-secondary-400 uppercase tracking-wider mb-1">Pilih Tanaman</label>
                    <select name="plants[${rowIndex}][plant_id]" class="plant-row-select w-full" required>
                        ${plantOptions}
                    </select>
                </div>
                <div class="w-full sm:w-44">
                    <label class="block text-[10px] font-bold text-secondary-400 uppercase tracking-wider mb-1">Target Channel</label>
                    <select name="plants[${rowIndex}][channel]" class="channel-select w-full px-3 py-2 text-sm border border-secondary-300 bg-white rounded-lg focus:outline-none focus:ring-1 focus:ring-primary-500" required>
                        ${channelOptions}
                    </select>
                </div>
                <button type="button" class="btn-remove-row self-end sm:self-center p-2 text-secondary-400 hover:text-red-500 rounded-lg hover:bg-secondary-100 mt-5 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
        `;

        container.append(rowHtml);

        // Initialize Select2 on the appended selector
        $(`#${rowId} .plant-row-select`).select2({
            placeholder: 'Cari tanaman...',
            width: '100%',
            templateResult: function(data) {
                if (!data.id) return data.text;
                var $el = $(data.element);
                var condition = $el.data('condition') || '';
                var position  = $el.data('position') || '';
                return $('<span><strong>' + data.text + '</strong>' +
                    (condition ? ' <span style="color:#6b7280;font-size:0.75rem;">— ' + condition + '</span>' : '') +
                    (position  ? '<br><span style="color:#9ca3af;font-size:0.75rem;">📍 ' + position + '</span>' : '') +
                    '</span>');
            }
        });

        rowIndex++;
        validateAssignments();
    }

    function validateAssignments() {
        const usedPlants = [];
        const usedChannels = [];
        let hasDuplicatePlant = false;
        let hasDuplicateChannel = false;

        $('.plant-row-select').each(function() {
            const val = $(this).val();
            if (val) {
                if (usedPlants.includes(val)) hasDuplicatePlant = true;
                usedPlants.push(val);
            }
        });

        $('.channel-select').each(function() {
            const val = $(this).val();
            if (val) {
                if (usedChannels.includes(val)) hasDuplicateChannel = true;
                usedChannels.push(val);
            }
        });

        const warning = $('#plants-error-warning');
        const text = $('#plants-error-text');

        if (hasDuplicatePlant) {
            text.text('Peringatan: Tanaman yang sama dipilih lebih dari sekali!');
            warning.removeClass('hidden');
            return false;
        } else if (hasDuplicateChannel) {
            text.text('Peringatan: Channel sensor yang sama dipilih lebih dari sekali!');
            warning.removeClass('hidden');
            return false;
        } else {
            warning.addClass('hidden');
            return true;
        }
    }

    $(document).on('change', '.plant-row-select, .channel-select', validateAssignments);

    $('#btn-add-plant').on('click', function() {
        addPlantRow();
    });

    $(document).on('click', '.btn-remove-row', function() {
        const rows = $('.plant-row');
        if (rows.length <= 1) {
            alert('Minimal harus ada 1 tanaman dalam eksperimen.');
            return;
        }
        $(this).closest('.plant-row').remove();
        validateAssignments();
    });

    // Populate dynamic rows on load
    @if(old('plants'))
        @foreach(old('plants') as $item)
            addPlantRow({{ $item['plant_id'] ?? '""' }}, {{ $item['channel'] ?? '""' }});
        @endforeach
    @else
        addPlantRow();
    @endif

    // Stimulus card toggle
    $(document).on('change', '.stimulus-checkbox', function () {
        var card  = $(this).closest('.stimulus-card');
        var box   = card.find('.stimulus-box');
        var dot   = card.find('.absolute');
        var icon  = card.find('svg.w-5');
        var label = card.find('span.text-xs');
        var iconWrap = card.find('.w-9');

        var colorClasses = {
            panas:      { bg:'bg-red-50',    border:'border-red-300',    text:'text-red-700',    icon:'text-red-500',    dot:'bg-red-500'    },
            cahaya:     { bg:'bg-yellow-50', border:'border-yellow-300', text:'text-yellow-700', icon:'text-yellow-500', dot:'bg-yellow-500' },
            kelembapan: { bg:'bg-blue-50',   border:'border-blue-300',   text:'text-blue-700',   icon:'text-blue-500',   dot:'bg-blue-500'   },
            angin:      { bg:'bg-cyan-50',   border:'border-cyan-300',   text:'text-cyan-700',   icon:'text-cyan-500',   dot:'bg-cyan-500'   },
            movement:   { bg:'bg-purple-50', border:'border-purple-300', text:'text-purple-700', icon:'text-purple-500', dot:'bg-purple-500' },
        };
        var key = $(this).val();
        var c   = colorClasses[key];

        if ($(this).is(':checked')) {
            box.removeClass('border-secondary-200 bg-white hover:border-secondary-300')
               .addClass(c.bg + ' ' + c.border);
            iconWrap.removeClass('bg-secondary-100').addClass(c.bg);
            icon.removeClass('text-secondary-400').addClass(c.icon);
            label.removeClass('text-secondary-600').addClass(c.text);
            dot.removeClass('border-secondary-300 bg-white')
               .addClass(c.dot + ' border-transparent')
               .html('<svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>');
        } else {
            box.removeClass(c.bg + ' ' + c.border)
               .addClass('border-secondary-200 bg-white hover:border-secondary-300');
            iconWrap.removeClass(c.bg).addClass('bg-secondary-100');
            icon.removeClass(c.icon).addClass('text-secondary-400');
            label.removeClass(c.text).addClass('text-secondary-600');
            dot.removeClass(c.dot + ' border-transparent')
               .addClass('border-secondary-300 bg-white').html('');
        }
    });

    // Duration preview
    function updateDuration() {
        var start = document.getElementById('start_time').value;
        var end   = document.getElementById('end_time').value;
        var preview = document.getElementById('duration-preview');
        var text    = document.getElementById('duration-text');

        if (!start || !end) { preview.classList.add('hidden'); return; }

        var diff = (new Date(end) - new Date(start)) / 1000;
        if (diff <= 0) { preview.classList.add('hidden'); return; }

        var days  = Math.floor(diff / 86400); diff %= 86400;
        var hours = Math.floor(diff / 3600);  diff %= 3600;
        var mins  = Math.floor(diff / 60);
        var secs  = diff % 60;

        var parts = [];
        if (days)  parts.push(days  + ' hari');
        if (hours) parts.push(hours + ' jam');
        if (mins)  parts.push(mins  + ' menit');
        if (secs)  parts.push(secs  + ' detik');

        text.textContent = parts.join(' ');
        preview.classList.remove('hidden');
        preview.classList.add('flex');
    }

    $('#start_time, #end_time').on('change', updateDuration);
});
</script>
@endpush
