@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ __('app.alerts.title') }}</h1>
            <p class="mt-1 text-sm text-secondary-500 dark:text-secondary-400">{{ __('app.alerts.subtitle') }}</p>
        </div>
        <div class="flex items-center gap-3">
            @if($unreadCount > 0)
            <form action="{{ route('alerts.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ __('app.alerts.mark_all_read') }}
                </button>
            </form>
            @endif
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

    {{-- Toolbar & Filters --}}
    <div class="flex items-center justify-between border-b border-secondary-200 dark:border-secondary-800 pb-4">
        <div class="flex items-center gap-2">
            <a href="{{ route('alerts.index') }}" 
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $filter !== 'unread' ? 'bg-secondary-800 text-white dark:bg-secondary-200 dark:text-secondary-900' : 'bg-secondary-100 text-secondary-650 hover:bg-secondary-200 dark:bg-secondary-800 dark:text-secondary-400 dark:hover:bg-secondary-750' }}">
                {{ __('app.alerts.all_alerts') }}
            </a>
            <a href="{{ route('alerts.index', ['filter' => 'unread']) }}" 
                class="relative px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $filter === 'unread' ? 'bg-secondary-800 text-white dark:bg-secondary-200 dark:text-secondary-900' : 'bg-secondary-100 text-secondary-650 hover:bg-secondary-200 dark:bg-secondary-800 dark:text-secondary-400 dark:hover:bg-secondary-750' }}">
                {{ __('app.alerts.unread') }}
                @if($unreadCount > 0)
                <span class="absolute -top-1 -right-1.5 px-1.5 py-0.5 text-[10px] font-bold bg-red-500 text-white rounded-full leading-none">{{ $unreadCount }}</span>
                @endif
            </a>
        </div>
        <p class="text-xs text-secondary-400 dark:text-secondary-500">{{ trans_choice('app.alerts.alerts_count', $alerts->total()) }}</p>
    </div>

    {{-- Alerts List --}}
    <div class="space-y-4">
        @forelse($alerts as $alert)
        <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 transition duration-150 {{ !$alert->is_read ? 'border-l-4 border-l-red-500 dark:border-l-red-500/80 bg-red-50/20 dark:bg-red-950/5' : '' }}">
            
            {{-- Alert Info --}}
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 {{ !$alert->is_read ? 'bg-red-100 dark:bg-red-950/50 text-red-650 dark:text-red-400' : 'bg-secondary-100 dark:bg-secondary-800 text-secondary-500 dark:text-secondary-400' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-secondary-900 dark:text-white flex items-center gap-2">
                        {{ $alert->rule ? $alert->rule->name : __('app.alerts.rule_deleted') }}
                        @if(!$alert->is_read)
                        <span class="inline-block w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                        @endif
                    </h3>
                    <p class="text-sm text-secondary-700 dark:text-secondary-300 mt-1">{{ $alert->localized_message }}</p>
                    <div class="flex items-center gap-3 text-xs text-secondary-400 dark:text-secondary-500 mt-2">
                        <span class="font-mono">{{ $alert->created_at->format('d/m/Y H:i:s') }}</span>
                        @if($alert->sensorLog)
                        <span>•</span>
                        <a href="{{ route('dashboard') }}" class="hover:underline text-primary-600 dark:text-primary-400">{{ __('app.plants.history') }}</a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-2 border-t border-secondary-100 dark:border-secondary-800 pt-3 md:pt-0 md:border-0">
                @if(!$alert->is_read)
                <form action="{{ route('alerts.mark-read', $alert) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-secondary-100 hover:bg-secondary-200 text-secondary-700 dark:bg-secondary-800 dark:hover:bg-secondary-750 dark:text-secondary-300 text-xs font-semibold rounded-lg transition">
                        {{ __('app.alerts.mark_read') }}
                    </button>
                </form>
                @endif
                <form action="{{ route('alerts.destroy', $alert) }}" method="POST"
                    onsubmit="return confirm('{{ __('app.alerts.delete_confirm') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center justify-center p-2 text-red-650 hover:bg-red-50 dark:hover:bg-red-950/20 rounded-lg transition"
                        title="{{ __('app.common.delete') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
            </div>

        </div>
        @empty
        <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm p-12 text-center">
            <div class="w-14 h-14 bg-secondary-100 dark:bg-secondary-850 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-sm font-semibold text-secondary-900 dark:text-white">{{ __('app.alerts.no_alerts') }}</h3>
            <p class="text-xs text-secondary-400 dark:text-secondary-500 mt-1">{{ __('app.alerts.no_alerts_desc') }}</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($alerts->hasPages())
    <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 p-4 shadow-sm">
        {{ $alerts->links() }}
    </div>
    @endif

</div>
@endsection
