@extends('layouts.guest')

@section('content')
<div class="max-w-md w-full space-y-8 text-center">
    <!-- Icon -->
    <div class="flex justify-center">
        <svg class="h-24 w-24 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
    </div>

    <!-- Title -->
    <div>
        <h1 class="text-6xl font-bold text-secondary-900">500</h1>
        <h2 class="mt-4 text-2xl font-semibold text-secondary-900">Server Error</h2>
        <p class="mt-2 text-secondary-600">
            Maaf, terjadi kesalahan pada server. Silakan coba lagi nanti.
        </p>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <button onclick="window.location.reload()" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 transition">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            Coba Lagi
        </button>
        @auth
        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-6 py-3 border border-secondary-300 text-base font-medium rounded-md text-secondary-700 bg-white hover:bg-secondary-50 transition">
            Kembali ke Dashboard
        </a>
        @endauth
    </div>
</div>
@endsection
