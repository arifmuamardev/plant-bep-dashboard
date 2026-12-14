@extends('layouts.app')

@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <div>
        <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ __('app.library.title') }}</h1>
        <p class="mt-1 text-sm text-secondary-500 dark:text-secondary-400">
            {{ __('app.library.subtitle') }}
        </p>
    </div>

    @if(empty($files))
    {{-- Empty State --}}
    <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 p-12 text-center shadow-sm">
        <svg class="mx-auto h-12 w-12 text-secondary-400 dark:text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
        <h3 class="mt-4 text-sm font-semibold text-secondary-900 dark:text-white">{{ __('app.library.empty_title') }}</h3>
        <p class="mt-1 text-sm text-secondary-500 dark:text-secondary-400">{{ __('app.library.empty_desc') }}</p>
    </div>
    @else
    {{-- Protocols Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($files as $file)
        <div class="bg-white dark:bg-secondary-900 rounded-xl border border-secondary-200 dark:border-secondary-800 shadow-sm hover:shadow-md transition duration-200 overflow-hidden flex flex-col justify-between">
            <div class="p-6 space-y-4">
                {{-- Card Header --}}
                <div class="flex items-start justify-between gap-4">
                    <div class="w-10 h-10 rounded-lg bg-primary-50 dark:bg-primary-950/30 flex items-center justify-center text-primary-600 dark:text-primary-400 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-secondary-100 dark:bg-secondary-800 text-secondary-600 dark:text-secondary-400">
                        {{ $file['size'] }}
                    </span>
                </div>

                {{-- Title & Desc --}}
                <div class="space-y-1">
                    <h3 class="text-base font-bold text-secondary-900 dark:text-white line-clamp-1">
                        {{ $file['display_name'] }}
                    </h3>
                    <p class="text-xs text-secondary-400 dark:text-secondary-500 font-mono">
                        {{ $file['filename'] }}
                    </p>
                    <p class="text-sm text-secondary-600 dark:text-secondary-400 mt-2 line-clamp-3">
                        {{ $file['description'] }}
                    </p>
                </div>
            </div>

            {{-- Card Action Footer --}}
            <div class="px-6 py-4 bg-secondary-50 dark:bg-secondary-900/50 border-t border-secondary-100 dark:border-secondary-800/80">
                <a href="{{ route('library.show', $file['slug']) }}" 
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors duration-150">
                    <span>{{ __('app.library.read_protocol') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
