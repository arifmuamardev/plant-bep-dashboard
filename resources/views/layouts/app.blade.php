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
    <div class="min-h-screen">
        <!-- Navbar -->
        @include('components.navbar')

        <div class="flex">
            <!-- Sidebar -->
            @include('components.sidebar')

            <!-- Main Content -->
            <main class="flex-1 p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @include('components.copilot-drawer')

    @stack('scripts')
</body>
</html>
