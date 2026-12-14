<nav class="bg-white dark:bg-secondary-900 shadow-sm border-b border-secondary-200 dark:border-secondary-800 transition-colors duration-200">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-2 py-2 sm:h-16 sm:flex-nowrap sm:py-0">
            <!-- Logo & Title -->
            <div class="flex items-center">
                <div class="flex-shrink-0 flex items-center">
                    <svg class="h-8 w-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="ml-2 text-base sm:text-xl font-semibold text-secondary-900 dark:text-white">Dashboard IoT</span>
                </div>
            </div>

            <!-- Right Side -->
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">

                <!-- Dark Mode Toggler -->
                <button onclick="toggleDarkMode()"
                    class="inline-flex items-center justify-center p-2 rounded-lg text-secondary-500 hover:text-secondary-900 dark:hover:text-white bg-secondary-50 hover:bg-secondary-100 dark:bg-secondary-800 dark:hover:bg-secondary-700 border border-secondary-200 dark:border-secondary-700 transition-colors"
                    title="Toggle Dark Mode">
                    <!-- Moon Icon (visible in light mode) -->
                    <svg class="w-5 h-5 dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <!-- Sun Icon (visible in dark mode) -->
                    <svg class="w-5 h-5 hidden dark:block text-yellow-450" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.364l-.707-.707M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </button>

                <!-- Notification Bell -->
                @php
                    $unreadAlertsCount = \App\Models\Alert::unread()->count();
                    $recentUnreadAlerts = \App\Models\Alert::unread()->latest()->take(5)->get();
                @endphp
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button @click="open = !open"
                        class="relative inline-flex items-center justify-center p-2 rounded-lg text-secondary-500 hover:text-secondary-900 dark:hover:text-white bg-secondary-50 hover:bg-secondary-100 dark:bg-secondary-800 dark:hover:bg-secondary-700 border border-secondary-200 dark:border-secondary-700 transition-colors"
                        title="Peringatan (Alerts)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if($unreadAlertsCount > 0)
                        <span id="nav-alert-badge" class="absolute top-1.5 right-1.5 flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                        </span>
                        @endif
                    </button>

                    <!-- Dropdown Panel -->
                    <div x-show="open"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-80 bg-white dark:bg-secondary-850 rounded-xl shadow-lg border border-secondary-200 dark:border-secondary-700 py-2 z-50 overflow-hidden"
                        style="display: none;">
                        <div class="px-4 py-2 border-b border-secondary-100 dark:border-secondary-750 flex items-center justify-between">
                            <span class="text-xs font-bold text-secondary-900 dark:text-white uppercase tracking-wider">{{ __('app.alerts.recent_title') }}</span>
                            @if($unreadAlertsCount > 0)
                            <span class="text-[10px] font-bold bg-red-100 text-red-800 dark:bg-red-950/50 dark:text-red-400 px-2 py-0.5 rounded-full">{{ $unreadAlertsCount }} {{ __('app.alerts.new_badge') }}</span>
                            @endif
                        </div>
                        
                        <div class="max-h-64 overflow-y-auto divide-y divide-secondary-50 dark:divide-secondary-800" id="nav-alerts-list">
                             @forelse($recentUnreadAlerts as $alert)
                             <div class="px-4 py-3 hover:bg-secondary-50 dark:hover:bg-secondary-800/40 transition">
                                 <p class="text-xs text-secondary-800 dark:text-secondary-200 font-medium line-clamp-2">{{ $alert->localized_message }}</p>
                                 <span class="text-[10px] text-secondary-400 dark:text-secondary-500 mt-1 block font-mono">{{ $alert->created_at->diffForHumans() }}</span>
                             </div>
                             @empty
                             <div class="px-4 py-6 text-center text-xs text-secondary-400 dark:text-secondary-500">
                                 {{ __('app.alerts.no_new_alerts') }}
                             </div>
                             @endforelse
                        </div>
 
                         <a href="{{ route('alerts.index') }}" class="block text-center text-xs font-semibold text-primary-600 dark:text-primary-400 bg-secondary-50 dark:bg-secondary-900 hover:bg-secondary-100 dark:hover:bg-secondary-800 py-2 border-t border-secondary-100 dark:border-secondary-750">
                             {{ __('app.alerts.view_all') }}
                         </a>
                    </div>
                </div>

                <!-- Language Switcher -->
                @php
                    $currentLocale = app()->getLocale();
                    $flags = ['id' => '🇮🇩', 'en' => '🇬🇧', 'ja' => '🇯🇵'];
                    $labels = ['id' => 'ID', 'en' => 'EN', 'ja' => 'JA'];
                @endphp
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button @click="open = !open"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-secondary-700 dark:text-secondary-300 bg-secondary-50 dark:bg-secondary-800 hover:bg-secondary-100 dark:hover:bg-secondary-700 border border-secondary-200 dark:border-secondary-700 rounded-lg transition-colors">
                        <span>{{ $flags[$currentLocale] ?? '🌐' }}</span>
                        <span class="hidden sm:inline">{{ $labels[$currentLocale] ?? strtoupper($currentLocale) }}</span>
                        <svg class="w-3.5 h-3.5 text-secondary-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="open"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-40 bg-white dark:bg-secondary-800 rounded-xl shadow-lg border border-secondary-200 dark:border-secondary-700 py-1 z-50"
                        style="display: none;">
                        <p class="px-3 py-1.5 text-xs font-semibold text-secondary-400 dark:text-secondary-500 uppercase tracking-wider">
                            {{ __('app.nav.language') }}
                        </p>
                        @foreach(['id' => ['flag' => '🇮🇩', 'label' => 'Indonesia'], 'en' => ['flag' => '🇬🇧', 'label' => 'English'], 'ja' => ['flag' => '🇯🇵', 'label' => '日本語']] as $locale => $info)
                        <a href="{{ route('language.switch', $locale) }}"
                            class="flex items-center gap-2.5 px-3 py-2 text-sm transition-colors
                                {{ $currentLocale === $locale
                                    ? 'bg-primary-50 dark:bg-primary-950/50 text-primary-700 dark:text-primary-400 font-semibold'
                                    : 'text-secondary-700 dark:text-secondary-300 hover:bg-secondary-50 dark:hover:bg-secondary-700' }}">
                            <span class="text-base">{{ $info['flag'] }}</span>
                            <span>{{ $info['label'] }}</span>
                            @if($currentLocale === $locale)
                            <svg class="w-3.5 h-3.5 text-primary-500 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            @endif
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- User Info -->
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-medium text-secondary-900 dark:text-white">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-secondary-500 dark:text-secondary-400">
                        @if(auth()->user()->hasRole('admin'))
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-primary-100 dark:bg-primary-900/50 text-primary-800 dark:text-primary-300">
                                Admin
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-secondary-100 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-300">
                                User
                            </span>
                        @endif
                    </p>
                </div>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-secondary-700 dark:text-secondary-300 bg-white dark:bg-secondary-800 hover:bg-secondary-50 dark:hover:bg-secondary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="ml-2 hidden sm:inline">{{ __('app.nav.logout') }}</span>
                    </button>
                </form>

            </div>
        </div>
    </div>
</nav>
