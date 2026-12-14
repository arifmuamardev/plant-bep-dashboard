@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-secondary-900 dark:text-white">{{ __('app.experiments.compare_title') }}</h1>
        <p class="mt-1 text-sm text-secondary-500 dark:text-secondary-400">{{ __('app.experiments.compare_subtitle') }}</p>
    </div>

    {{-- Main Container --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- Left: Experiment Selector Panel --}}
        <div class="lg:col-span-1 bg-white dark:bg-secondary-900 border border-secondary-200 dark:border-secondary-800 rounded-xl shadow-sm p-4 flex flex-col h-[calc(100vh-12rem)] min-h-[500px]">
            <div class="mb-4">
                <label for="exp-search" class="sr-only">{{ __('app.experiments.compare_search') }}</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-secondary-400 dark:text-secondary-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" id="exp-search" placeholder="{{ __('app.experiments.compare_search') }}"
                        class="w-full text-xs pl-9 pr-3 py-2 border border-secondary-300 dark:border-secondary-700 rounded-lg bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-1 focus:ring-primary-500">
                </div>
            </div>

            <div class="flex-1 overflow-y-auto space-y-2 pr-1" id="exp-list">
                @forelse($experiments as $exp)
                <label class="group flex items-start gap-3 p-3 bg-secondary-50 dark:bg-secondary-850 hover:bg-secondary-100 dark:hover:bg-secondary-800/80 rounded-lg border border-secondary-200/60 dark:border-secondary-800 cursor-pointer transition duration-150" data-name="{{ strtolower($exp->name) }}" data-species="{{ strtolower($exp->plants->pluck('species')->implode(' ')) }}">
                    <input type="checkbox" name="experiments[]" value="{{ $exp->id }}"
                        {{ in_array($exp->id, $selectedIds) ? 'checked' : '' }}
                        class="mt-0.5 rounded border-secondary-300 dark:border-secondary-700 text-primary-600 focus:ring-primary-500 h-4 w-4 bg-white dark:bg-secondary-800 flex-shrink-0">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-secondary-900 dark:text-white truncate group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">{{ $exp->name }}</p>
                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-primary-50 dark:bg-primary-950/30 text-primary-700 dark:text-primary-400 border border-primary-100 dark:border-primary-900/30">
                                {{ $exp->plants->pluck('species')->implode(', ') ?: __('app.experiments.not_labeled') }}
                            </span>
                            @if($exp->location)
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-secondary-100 dark:bg-secondary-800 text-secondary-600 dark:text-secondary-400">
                                {{ $exp->location->name }}
                            </span>
                            @endif
                        </div>
                        <p class="text-[10px] text-secondary-400 dark:text-secondary-500 mt-1.5 font-mono">
                            {{ \Carbon\Carbon::parse($exp->start_time)->format('d/m/y H:i') }} ({{ round(\Carbon\Carbon::parse($exp->end_time)->diffInMinutes(\Carbon\Carbon::parse($exp->start_time)) / 60, 1) }}h)
                        </p>
                    </div>
                </label>
                @empty
                <div class="text-center py-8 text-xs text-secondary-400 dark:text-secondary-500">
                    {{ __('app.experiments.empty') }}
                </div>
                @endforelse
            </div>
            
            <div class="mt-4 pt-3 border-t border-secondary-100 dark:border-secondary-800 text-center">
                <span class="text-[10px] font-semibold text-secondary-400 dark:text-secondary-500" id="selected-count">0 terpilih</span>
            </div>
        </div>

        {{-- Right: Multi-Experiment Comparison Pane --}}
        <div class="lg:col-span-3 flex flex-col space-y-4">
            
            {{-- Empty/Selection Needed State --}}
            <div id="empty-state" class="bg-white dark:bg-secondary-900 border border-secondary-200 dark:border-secondary-800 rounded-xl shadow-sm p-12 flex flex-col items-center justify-center text-center h-[400px]">
                <div class="w-16 h-16 bg-primary-50 dark:bg-primary-950/20 rounded-full flex items-center justify-center text-primary-500 mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-secondary-800 dark:text-white uppercase tracking-wider mb-2">{{ __('app.experiments.compare_title') }}</h3>
                <p class="text-xs text-secondary-500 dark:text-secondary-400 max-w-sm">{{ __('app.experiments.compare_select_hint') }}</p>
            </div>

            {{-- Main Chart Panel Card --}}
            <div id="chart-card" class="hidden bg-white dark:bg-secondary-900 border border-secondary-200 dark:border-secondary-800 rounded-xl shadow-sm p-6 space-y-6">
                
                {{-- Control Header --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-secondary-100 dark:border-secondary-800 pb-4">
                    
                    {{-- Metric Segmented Tabs --}}
                    <div class="flex bg-secondary-100 dark:bg-secondary-800 p-0.5 rounded-lg text-xs" id="metric-tabs">
                        <button class="px-3 py-1.5 rounded-md font-semibold text-secondary-700 dark:text-secondary-300 hover:text-secondary-900 dark:hover:text-white transition focus:outline-none bg-white dark:bg-secondary-900 shadow-sm text-primary-600 dark:text-primary-400" data-metric="temperature">
                            {{ __('app.sensor.temperature') }}
                        </button>
                        <button class="px-3 py-1.5 rounded-md font-semibold text-secondary-700 dark:text-secondary-300 hover:text-secondary-900 dark:hover:text-white transition focus:outline-none" data-metric="humidity">
                            {{ __('app.sensor.humidity') }}
                        </button>
                        <button class="px-3 py-1.5 rounded-md font-semibold text-secondary-700 dark:text-secondary-300 hover:text-secondary-900 dark:hover:text-white transition focus:outline-none" data-metric="light_lux">
                            {{ __('app.sensor.light') }}
                        </button>
                        <button class="px-3 py-1.5 rounded-md font-semibold text-secondary-700 dark:text-secondary-300 hover:text-secondary-900 dark:hover:text-white transition focus:outline-none" data-metric="biosignal">
                            Biosinyal (V)
                        </button>
                    </div>

                    {{-- Alignment Window Controls --}}
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="flex items-center gap-2">
                            <label for="window-select" class="text-xs font-semibold text-secondary-500 dark:text-secondary-400">{{ __('app.experiments.compare_window') }}:</label>
                            <select id="window-select" class="text-xs border border-secondary-300 dark:border-secondary-700 rounded-lg p-1.5 bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-1 focus:ring-primary-500">
                                <option value="shortest" selected>{{ __('app.experiments.compare_window_shortest') }}</option>
                                <option value="longest">{{ __('app.experiments.compare_window_longest') }}</option>
                                <option value="10m">10 {{ __('app.experiments.minutes') }}</option>
                                <option value="30m">30 {{ __('app.experiments.minutes') }}</option>
                                <option value="1h">{{ __('app.experiments.compare_window_1h') }}</option>
                                <option value="2h">2 {{ __('app.experiments.hours') }}</option>
                                <option value="6h">{{ __('app.experiments.compare_window_6h') }}</option>
                                <option value="12h">12 {{ __('app.experiments.hours') }}</option>
                                <option value="24h">{{ __('app.experiments.compare_window_24h') }}</option>
                                <option value="custom">{{ __('app.experiments.compare_window_custom') }}</option>
                            </select>
                        </div>

                        {{-- Custom Range Inputs (Hidden by default) --}}
                        <div id="custom-range-inputs" class="hidden flex items-center gap-2 border-l border-secondary-200 dark:border-secondary-800 pl-3">
                            <input type="number" id="custom-start" min="0" placeholder="0" value="0"
                                class="w-16 text-xs px-2 py-1.5 border border-secondary-300 dark:border-secondary-700 rounded-lg bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-1 focus:ring-primary-500">
                            <span class="text-xs text-secondary-400 dark:text-secondary-500">s/d</span>
                            <input type="number" id="custom-end" min="1" placeholder="60" value="60"
                                class="w-16 text-xs px-2 py-1.5 border border-secondary-300 dark:border-secondary-700 rounded-lg bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-1 focus:ring-primary-500">
                            <select id="custom-unit" class="text-xs border border-secondary-300 dark:border-secondary-700 rounded-lg p-1.5 bg-secondary-50 dark:bg-secondary-800 text-secondary-800 dark:text-secondary-200 focus:ring-1 focus:ring-primary-500">
                                <option value="m" selected>{{ __('app.experiments.minutes') }}</option>
                                <option value="h">{{ __('app.experiments.hours') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Chart Canvas --}}
                <div class="relative w-full h-[400px]">
                    <canvas id="compareChart"></canvas>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const expList = document.getElementById('exp-list');
        const expSearch = document.getElementById('exp-search');
        const checkboxes = expList.querySelectorAll('input[type="checkbox"]');
        const selectedCount = document.getElementById('selected-count');
        const emptyState = document.getElementById('empty-state');
        const chartCard = document.getElementById('chart-card');
        const windowSelect = document.getElementById('window-select');
        const metricTabs = document.getElementById('metric-tabs');
        const metricButtons = metricTabs.querySelectorAll('button');

        let currentChart = null;
        let fetchedData = null;
        let activeMetric = 'temperature';

        // 1. Search Filtering
        expSearch.addEventListener('input', function() {
            const query = expSearch.value.toLowerCase().trim();
            const items = expList.querySelectorAll('label');

            items.forEach(item => {
                const name = item.getAttribute('data-name');
                const species = item.getAttribute('data-species');
                
                if (name.includes(query) || species.includes(query)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // 2. Checkbox State & Toggle Action
        function getSelectedIds() {
            return Array.from(checkboxes)
                .filter(cb => cb.checked)
                .map(cb => parseInt(cb.value));
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                updateUIState();
            });
        });

        function updateUIState() {
            const ids = getSelectedIds();
            selectedCount.innerText = `${ids.length} terpilih`;

            if (ids.length < 2) {
                emptyState.style.display = 'flex';
                chartCard.style.display = 'none';
                if (currentChart) {
                    currentChart.destroy();
                    currentChart = null;
                }
                fetchedData = null;
            } else {
                emptyState.style.display = 'none';
                chartCard.style.display = 'block';
                fetchComparisonData(ids);
            }
        }

        // 3. Metric Selector Tabs
        metricButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                metricButtons.forEach(b => {
                    b.classList.remove('bg-white', 'dark:bg-secondary-900', 'shadow-sm', 'text-primary-600', 'dark:text-primary-400');
                });
                btn.classList.add('bg-white', 'dark:bg-secondary-900', 'shadow-sm', 'text-primary-600', 'dark:text-primary-400');
                
                activeMetric = btn.getAttribute('data-metric');
                if (fetchedData) {
                    renderChart();
                }
            });
        });

        // 4. Time Window Select & Custom Range Action
        windowSelect.addEventListener('change', function() {
            const customRangeInputs = document.getElementById('custom-range-inputs');
            if (windowSelect.value === 'custom') {
                customRangeInputs.classList.remove('hidden');
            } else {
                customRangeInputs.classList.add('hidden');
            }
            if (fetchedData) {
                renderChart();
            }
        });

        const customStart = document.getElementById('custom-start');
        const customEnd = document.getElementById('custom-end');
        const customUnit = document.getElementById('custom-unit');

        [customStart, customEnd].forEach(input => {
            input.addEventListener('input', function() {
                if (fetchedData) {
                    renderChart();
                }
            });
        });

        customUnit.addEventListener('change', function() {
            if (fetchedData) {
                renderChart();
            }
        });

        // 5. API fetcher
        function fetchComparisonData(ids) {
            const queryParams = ids.map(id => `ids[]=${id}`).join('&');
            
            fetch(`/api/experiments/compare-data?${queryParams}`)
                .then(res => res.json())
                .then(data => {
                    fetchedData = data.experiments;
                    renderChart();
                })
                .catch(err => {
                    console.error('Failed to fetch comparison details:', err);
                });
        }

        // Helper to format elapsed seconds beautifully (e.g. 02h 15m)
        function formatElapsed(sec) {
            const h = Math.floor(sec / 3600);
            const m = Math.floor((sec % 3600) / 60);
            const s = Math.floor(sec % 60);
            
            let parts = [];
            if (h > 0) parts.push(`${h}h`);
            if (m > 0 || h > 0) parts.push(`${m}m`);
            parts.push(`${s}s`);
            
            return parts.join(' ');
        }

        // 6. Chart.js Plot overlay logic
        function renderChart() {
            if (!fetchedData || fetchedData.length === 0) return;

            const windowType = windowSelect.value;
            let startSeconds = 0;
            let endSeconds = null;

            // Determine relative timeframe bounds
            if (windowType === 'shortest') {
                const durations = fetchedData.map(exp => exp.duration_seconds);
                endSeconds = Math.min(...durations);
            } else if (windowType === '10m') {
                endSeconds = 10 * 60;
            } else if (windowType === '30m') {
                endSeconds = 30 * 60;
            } else if (windowType === '1h') {
                endSeconds = 3600;
            } else if (windowType === '2h') {
                endSeconds = 7200;
            } else if (windowType === '6h') {
                endSeconds = 21600;
            } else if (windowType === '12h') {
                endSeconds = 43200;
            } else if (windowType === '24h') {
                endSeconds = 86400;
            } else if (windowType === 'custom') {
                const startVal = Math.max(0, parseFloat(customStart.value) || 0);
                const endVal = Math.max(startVal, parseFloat(customEnd.value) || 0);
                const unit = customUnit.value;
                const multiplier = unit === 'h' ? 3600 : 60;
                
                startSeconds = startVal * multiplier;
                endSeconds = endVal * multiplier;
            }

            const chartCtx = document.getElementById('compareChart');
            if (!chartCtx) return;

            if (currentChart) {
                currentChart.destroy();
            }

            // Colors array tailored to match a vibrant slate and emerald palette
            const expColors = [
                { border: 'rgb(59, 130, 246)', bg: 'rgba(59, 130, 246, 0.05)' },    // Blue
                { border: 'rgb(16, 185, 129)', bg: 'rgba(16, 185, 129, 0.05)' },   // Emerald
                { border: 'rgb(245, 158, 11)', bg: 'rgba(245, 158, 11, 0.05)' },   // Amber
                { border: 'rgb(139, 92, 246)', bg: 'rgba(139, 92, 246, 0.05)' },   // Purple
                { border: 'rgb(236, 72, 153)', bg: 'rgba(236, 72, 153, 0.05)' },   // Pink
                { border: 'rgb(20, 184, 166)', bg: 'rgba(20, 184, 166, 0.05)' },   // Teal
                { border: 'rgb(249, 115, 22)', bg: 'rgba(249, 115, 22, 0.05)' },   // Orange
                { border: 'rgb(107, 114, 128)', bg: 'rgba(107, 114, 128, 0.05)' }  // Gray
            ];

            // Build unique aligned X values (relative seconds) union across all selected lines
            const allRelativeSecondsSet = new Set();
            fetchedData.forEach(exp => {
                exp.logs.forEach(log => {
                    const sec = log.elapsed_seconds;
                    if (sec >= startSeconds && (endSeconds === null || sec <= endSeconds)) {
                        allRelativeSecondsSet.add(sec);
                    }
                });
            });

            // Convert to sorted array
            const relativeSecondsX = Array.from(allRelativeSecondsSet).sort((a, b) => a - b);

            // Construct Datasets mapping points to matching relative X index
            const datasets = fetchedData.map((exp, idx) => {
                const color = expColors[idx % expColors.length];
                
                // Map data coordinates
                const points = relativeSecondsX.map(sec => {
                    // Find closest matching log for this exact second offset
                    const closestLog = exp.logs.find(l => Math.abs(l.elapsed_seconds - sec) <= 15);
                    if (!closestLog) return null;

                    if (activeMetric === 'biosignal') {
                        // Average non-null biosignal channels
                        let sum = 0, cnt = 0;
                        for (let c = 1; c <= 8; c++) {
                            const val = closestLog[`ch${c}_val`];
                            if (val !== null && val !== undefined) {
                                sum += val;
                                cnt++;
                            }
                        }
                        return cnt > 0 ? (sum / cnt) : null;
                    }
                    return closestLog[activeMetric];
                });

                return {
                    label: `${exp.name} (${exp.plant_species})`,
                    data: points,
                    borderColor: color.border,
                    backgroundColor: color.bg,
                    tension: 0.25,
                    fill: false,
                    spanGaps: true,
                    borderWidth: 2,
                    pointRadius: 1,
                    pointHoverRadius: 4
                };
            });

            // Chart display labels (mapped elapsed timestamps)
            const displayLabels = relativeSecondsX.map(sec => formatElapsed(sec));

            // Metric label mapping
            const metricLabels = {
                temperature: 'Suhu (°C)',
                humidity: 'Kelembaban (%)',
                light_lux: 'Cahaya (Lux)',
                biosignal: 'Biosinyal (V)'
            };

            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.05)';
            const tickColor = isDark ? '#9ca3af' : '#4b5563';

            currentChart = new Chart(chartCtx, {
                type: 'line',
                data: {
                    labels: displayLabels,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                color: tickColor,
                                font: { size: 10, weight: '600' },
                                boxWidth: 12
                            }
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: isDark ? '#1f2937' : '#ffffff',
                            titleColor: isDark ? '#ffffff' : '#111827',
                            bodyColor: isDark ? '#9ca3af' : '#4b5563',
                            borderColor: isDark ? '#374151' : '#e5e7eb',
                            borderWidth: 1,
                            padding: 10,
                            titleFont: { size: 11, weight: 'bold' },
                            bodyFont: { size: 10 },
                            callbacks: {
                                title: function(context) {
                                    return `Rentang Waktu: ${context[0].label}`;
                                },
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += context.parsed.y.toFixed(2);
                                        if (activeMetric === 'temperature') label += '°C';
                                        else if (activeMetric === 'humidity') label += '%';
                                        else if (activeMetric === 'light_lux') label += ' Lux';
                                        else if (activeMetric === 'biosignal') label += ' V';
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: tickColor,
                                font: { size: 9 },
                                maxTicksLimit: 12
                            },
                            title: {
                                display: true,
                                text: '{{ __('app.experiments.compare_axis_relative') }}',
                                color: tickColor,
                                font: { size: 10, weight: 'bold' }
                            }
                        },
                        y: {
                            grid: { color: gridColor },
                            ticks: {
                                color: tickColor,
                                font: { size: 9 }
                            },
                            title: {
                                display: true,
                                text: metricLabels[activeMetric],
                                color: tickColor,
                                font: { size: 10, weight: 'bold' }
                            }
                        }
                    }
                }
            });
        }

        // Initialize checkboxes state from query string parameters immediately
        updateUIState();
    });
</script>
@endsection
