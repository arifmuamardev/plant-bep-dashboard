<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} - Dashboard IoT Sensor</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-secondary-50 dark:bg-secondary-950 font-sans antialiased text-secondary-900 dark:text-secondary-100 transition-colors duration-200">
    <div class="min-h-screen" x-data="{ mobileMenu: false }">
        <!-- Navbar -->
        @include('components.navbar')

        <div class="border-b border-secondary-200 dark:border-secondary-800 bg-white dark:bg-secondary-900 px-4 py-2 lg:hidden">
            <button id="mobile-menu-toggle" type="button" @click="mobileMenu = !mobileMenu" :aria-expanded="mobileMenu.toString()" aria-controls="app-sidebar" class="text-sm font-medium px-3 py-2 rounded-lg border border-secondary-200 dark:border-secondary-700">Menu</button>
        </div>
        <div class="flex flex-col lg:flex-row">
            <!-- Sidebar -->
            <div id="app-sidebar" class="hidden lg:block lg:w-64 lg:shrink-0" :class="{ 'hidden': !mobileMenu }">
                @include('components.sidebar')
            </div>

            <!-- Main Content -->
            <main class="min-w-0 w-full flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @if(config('services.gemini.enabled', false) && filled(config('services.gemini.key')))
        @include('components.copilot-drawer')
    @endif

    @stack('scripts')
</body>
</html>
