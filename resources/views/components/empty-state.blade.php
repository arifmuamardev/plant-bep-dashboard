<div class="flex flex-col items-center justify-center p-12">
    <svg class="h-16 w-16 text-secondary-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
    </svg>
    <h3 class="text-lg font-medium text-secondary-900 mb-2">{{ $title ?? 'Tidak Ada Data' }}</h3>
    <p class="text-sm text-secondary-600 text-center max-w-md">
        {{ $message ?? 'Belum ada data sensor yang tersedia saat ini.' }}
    </p>
</div>
