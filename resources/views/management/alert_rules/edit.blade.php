@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    {{-- Page Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('management.alert-rules.index') }}" 
            class="inline-flex items-center justify-center p-2 rounded-lg text-secondary-500 hover:text-secondary-900 dark:hover:text-white bg-white dark:bg-secondary-900 border border-secondary-200 dark:border-secondary-800 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ __('app.alert_rules.edit_title') }}</h1>
            <p class="mt-1 text-sm text-secondary-500 dark:text-secondary-400">{{ __('app.alert_rules.edit_subtitle') }}</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm p-6">
        <form action="{{ route('management.alert-rules.update', $alertRule) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label for="name" class="text-xs font-semibold text-secondary-700 dark:text-secondary-300 block mb-1">{{ __('app.alert_rules.rule_name') }}</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $alertRule->name) }}"
                    class="w-full text-sm border border-secondary-300 dark:border-secondary-700 rounded-lg p-2 bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-2 focus:ring-primary-500">
                @error('name')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="sensor_type" class="text-xs font-semibold text-secondary-700 dark:text-secondary-300 block mb-1">{{ __('app.alert_rules.sensor_type') }}</label>
                <select name="sensor_type" id="sensor_type" required
                    class="w-full text-sm border border-secondary-300 dark:border-secondary-700 rounded-lg p-2 bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-2 focus:ring-primary-500">
                    <option value="temperature" {{ old('sensor_type', $alertRule->sensor_type) == 'temperature' ? 'selected' : '' }}>{{ __('app.alert_rules.sensor_type_temp') }}</option>
                    <option value="humidity" {{ old('sensor_type', $alertRule->sensor_type) == 'humidity' ? 'selected' : '' }}>{{ __('app.alert_rules.sensor_type_humidity') }}</option>
                    <option value="light_lux" {{ old('sensor_type', $alertRule->sensor_type) == 'light_lux' ? 'selected' : '' }}>{{ __('app.alert_rules.sensor_type_light') }}</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="operator" class="text-xs font-semibold text-secondary-700 dark:text-secondary-300 block mb-1">{{ __('app.alert_rules.operator') }}</label>
                    <select name="operator" id="operator" required
                        class="w-full text-sm border border-secondary-300 dark:border-secondary-700 rounded-lg p-2 bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-2 focus:ring-primary-500">
                        <option value=">" {{ old('operator', $alertRule->operator) == '>' ? 'selected' : '' }}>{{ __('app.alert_rules.op_gt') }}</option>
                        <option value="<" {{ old('operator', $alertRule->operator) == '<' ? 'selected' : '' }}>{{ __('app.alert_rules.op_lt') }}</option>
                        <option value=">=" {{ old('operator', $alertRule->operator) == '>=' ? 'selected' : '' }}>{{ __('app.alert_rules.op_gte') }}</option>
                        <option value="<=" {{ old('operator', $alertRule->operator) == '<=' ? 'selected' : '' }}>{{ __('app.alert_rules.op_lte') }}</option>
                    </select>
                </div>

                <div>
                    <label for="threshold" class="text-xs font-semibold text-secondary-700 dark:text-secondary-300 block mb-1">{{ __('app.alert_rules.threshold') }}</label>
                    <input type="number" name="threshold" id="threshold" required step="0.1" value="{{ old('threshold', $alertRule->threshold) }}"
                        class="w-full text-sm border border-secondary-300 dark:border-secondary-700 rounded-lg p-2 bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-2 focus:ring-primary-500">
                    @error('threshold')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $alertRule->is_active) ? 'checked' : '' }}
                    class="rounded border-secondary-300 dark:border-secondary-700 text-primary-600 focus:ring-primary-500 h-4 w-4 bg-secondary-50 dark:bg-secondary-800">
                <label for="is_active" class="text-xs font-semibold text-secondary-700 dark:text-secondary-300">{{ __('app.alert_rules.rule_active') }}</label>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-secondary-100 dark:border-secondary-800 pt-4">
                <a href="{{ route('management.alert-rules.index') }}"
                    class="inline-flex items-center justify-center px-4 py-2 border border-secondary-300 dark:border-secondary-700 text-secondary-700 dark:text-secondary-300 bg-white dark:bg-secondary-800 hover:bg-secondary-50 dark:hover:bg-secondary-750 text-sm font-semibold rounded-lg transition">
                    {{ __('app.common.cancel') }}
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    {{ __('app.common.save_changes') }}
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
