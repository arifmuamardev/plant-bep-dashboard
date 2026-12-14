@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ __('app.alert_rules.title') }}</h1>
            <p class="mt-1 text-sm text-secondary-500 dark:text-secondary-400">{{ __('app.alert_rules.subtitle') }}</p>
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
    <div class="flex items-center gap-3 bg-primary-50 border border-primary-200 text-primary-800 px-4 py-3 rounded-lg dark:bg-primary-950/20 dark:border-primary-900 dark:text-primary-400">
        <svg class="w-5 h-5 flex-shrink-0 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Rules List --}}
        <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm overflow-hidden lg:col-span-2">
            <div class="px-5 py-4 border-b border-secondary-100 dark:border-secondary-800">
                <h2 class="text-lg font-bold text-secondary-900 dark:text-white">{{ __('app.alert_rules.active_rules') }}</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-secondary-100 dark:divide-secondary-800">
                    <thead>
                        <tr class="bg-secondary-50 dark:bg-secondary-900/50">
                            <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.alert_rules.rule_name') }}</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.alert_rules.trigger_condition') }}</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.common.status') }}</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-secondary-500 dark:text-secondary-400 uppercase tracking-wider">{{ __('app.common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-secondary-100 dark:divide-secondary-800">
                        @forelse($rules as $rule)
                        <tr class="hover:bg-secondary-50 dark:hover:bg-secondary-800/50 transition">
                            <td class="px-5 py-4 text-sm font-semibold text-secondary-900 dark:text-white">
                                {{ $rule->name }}
                            </td>
                            <td class="px-5 py-4 text-sm text-secondary-600 dark:text-secondary-300">
                                <span class="font-medium">
                                    @switch($rule->sensor_type)
                                        @case('temperature') {{ __('app.alert_rules.sensor_temp') }} @break
                                        @case('humidity') {{ __('app.alert_rules.sensor_humidity') }} @break
                                        @case('light_lux') {{ __('app.alert_rules.sensor_light') }} @break
                                        @default {{ $rule->sensor_type }}
                                    @endswitch
                                </span>
                                <span class="font-mono text-primary-600 dark:text-primary-400 font-bold px-1.5 py-0.5 bg-secondary-100 dark:bg-secondary-800 rounded">
                                    {{ $rule->operator }} {{ $rule->threshold }}
                                    @switch($rule->sensor_type)
                                        @case('temperature') °C @break
                                        @case('humidity') % @break
                                        @case('light_lux') Lux @break
                                    @endswitch
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <form action="{{ route('management.alert-rules.toggle', $rule->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $rule->is_active ? 'bg-green-100 text-green-800 dark:bg-green-950/50 dark:text-green-400' : 'bg-secondary-100 text-secondary-800 dark:bg-secondary-800 dark:text-secondary-400' }}">
                                        {{ $rule->is_active ? __('app.common.active') : __('app.common.inactive') }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('management.alert-rules.edit', $rule) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-primary-50 dark:bg-primary-950/20 hover:bg-primary-100 text-primary-700 dark:text-primary-400 text-xs font-medium rounded-md transition">
                                        {{ __('app.common.edit') }}
                                    </a>
                                    <form action="{{ route('management.alert-rules.destroy', $rule) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus aturan peringatan \'{{ addslashes($rule->name) }}\'?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-red-50 dark:bg-red-950/20 hover:bg-red-100 text-red-600 dark:text-red-400 text-xs font-medium rounded-md transition">
                                            {{ __('app.common.delete') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-sm text-secondary-500 dark:text-secondary-400">
                                {{ __('app.alert_rules.empty') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Add Rule Form --}}
        <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm p-6">
            <h2 class="text-lg font-bold text-secondary-900 dark:text-white mb-4">{{ __('app.alert_rules.add_new_rule') }}</h2>
            
            <form action="{{ route('management.alert-rules.store') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label for="name" class="text-xs font-semibold text-secondary-700 dark:text-secondary-300 block mb-1">{{ __('app.alert_rules.rule_name') }}</label>
                    <input type="text" name="name" id="name" required placeholder="{{ __('app.alert_rules.name_placeholder') }}"
                        class="w-full text-sm border border-secondary-300 dark:border-secondary-700 rounded-lg p-2 bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-2 focus:ring-primary-500">
                    @error('name')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sensor_type" class="text-xs font-semibold text-secondary-700 dark:text-secondary-300 block mb-1">{{ __('app.alert_rules.sensor_type') }}</label>
                    <select name="sensor_type" id="sensor_type" required
                        class="w-full text-sm border border-secondary-300 dark:border-secondary-700 rounded-lg p-2 bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-2 focus:ring-primary-500">
                        <option value="temperature">{{ __('app.alert_rules.sensor_type_temp') }}</option>
                        <option value="humidity">{{ __('app.alert_rules.sensor_type_humidity') }}</option>
                        <option value="light_lux">{{ __('app.alert_rules.sensor_type_light') }}</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="operator" class="text-xs font-semibold text-secondary-700 dark:text-secondary-300 block mb-1">{{ __('app.alert_rules.operator') }}</label>
                        <select name="operator" id="operator" required
                            class="w-full text-sm border border-secondary-300 dark:border-secondary-700 rounded-lg p-2 bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-2 focus:ring-primary-500">
                            <option value=">">{{ __('app.alert_rules.op_gt') }}</option>
                            <option value="<">{{ __('app.alert_rules.op_lt') }}</option>
                            <option value=">=">{{ __('app.alert_rules.op_gte') }}</option>
                            <option value="<=">{{ __('app.alert_rules.op_lte') }}</option>
                        </select>
                    </div>

                    <div>
                        <label for="threshold" class="text-xs font-semibold text-secondary-700 dark:text-secondary-300 block mb-1">{{ __('app.alert_rules.threshold') }}</label>
                        <input type="number" name="threshold" id="threshold" required step="0.1" placeholder="Contoh: 35"
                            class="w-full text-sm border border-secondary-300 dark:border-secondary-700 rounded-lg p-2 bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-2 focus:ring-primary-500">
                        @error('threshold')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked
                        class="rounded border-secondary-300 dark:border-secondary-700 text-primary-600 focus:ring-primary-500 h-4 w-4 bg-secondary-50 dark:bg-secondary-800">
                    <label for="is_active" class="text-xs font-semibold text-secondary-700 dark:text-secondary-300">{{ __('app.alert_rules.activate_rule') }}</label>
                </div>

                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    {{ __('app.alert_rules.save_rule') }}
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
