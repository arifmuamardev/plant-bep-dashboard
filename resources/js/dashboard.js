// Dashboard JavaScript
let temperatureChart, humidityChart, lightChart, motionChart;

function sensorTimestamp(reading) {
    return reading.display_logged_at || reading.logged_at;
}

function hasValue(value) {
    return value !== null && value !== undefined;
}

function chartValue(value) {
    return hasValue(value) ? value : null;
}

function chartTimeLabel(reading) {
    const date = new Date(sensorTimestamp(reading));
    return date.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        timeZone: window.dashboardTimezone || 'Asia/Tokyo'
    });
}

function formatSensorDateTime(reading) {
    const date = new Date(sensorTimestamp(reading));
    return date.toLocaleString('id-ID', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        timeZone: window.dashboardTimezone || 'Asia/Tokyo'
    }).replace(',', '');
}

function formatReadingValue(value, decimals = 1) {
    return hasValue(value) ? Number(value).toLocaleString('id-ID', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    }) : 'N/A';
}

function motionBadge(reading) {
    if (reading.pir_status) {
        return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Terdeteksi</span>';
    }

    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-secondary-100 text-secondary-800">Tidak</span>';
}


// Initialize charts when page loads
document.addEventListener('DOMContentLoaded', function() {
    initializeCharts();
    startAutoRefresh();
    setupTimeframeFilter();
    setupRefreshRateControl();
});

function setupTimeframeFilter() {
    const timeframeSelect = document.getElementById('timeframe-select');
    if (timeframeSelect) {
        timeframeSelect.addEventListener('change', async function() {
            const hours = this.value;
            try {
                const response = await fetch(`/api/dashboard/chart-data?hours=${hours}&limit=100`);
                if (response.ok) {
                    const resData = await response.json();
                    if (resData.success) {
                        updateCharts(resData.data);
                    }
                }
            } catch (error) {
                console.error('Error updating charts on timeframe change:', error);
            }
        });
    }
}

// Initialize all charts
function initializeCharts() {
    const chartData = window.chartData || [];
    
    if (chartData.length === 0) {
        console.warn('No chart data available');
        return;
    }

    // Prepare data
    const labels = chartData.map(chartTimeLabel);

    const temperatures = chartData.map(d => chartValue(d.temperature));
    const humidities = chartData.map(d => chartValue(d.humidity));
    const lights = chartData.map(d => chartValue(d.light_lux));
    const motions = chartData.map(d => d.pir_status ? 1 : 0);

    // Common chart options
    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    };

    // Temperature Chart
    const tempCtx = document.getElementById('temperatureChart');
    if (tempCtx) {
        temperatureChart = new Chart(tempCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Suhu (°C)',
                    data: temperatures,
                    borderColor: 'rgb(239, 68, 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                ...commonOptions,
                plugins: {
                    ...commonOptions.plugins,
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Suhu: ' + (hasValue(context.parsed.y) ? context.parsed.y.toFixed(1) : 'N/A') + '°C';
                            }
                        }
                    }
                }
            }
        });
    }

    // Humidity Chart
    const humCtx = document.getElementById('humidityChart');
    if (humCtx) {
        humidityChart = new Chart(humCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Kelembaban (%)',
                    data: humidities,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                ...commonOptions,
                plugins: {
                    ...commonOptions.plugins,
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Kelembaban: ' + (hasValue(context.parsed.y) ? context.parsed.y.toFixed(1) : 'N/A') + '%';
                            }
                        }
                    }
                }
            }
        });
    }

    // Light Chart
    const lightCtx = document.getElementById('lightChart');
    if (lightCtx) {
        lightChart = new Chart(lightCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Cahaya (Lux)',
                    data: lights,
                    borderColor: 'rgb(234, 179, 8)',
                    backgroundColor: 'rgba(234, 179, 8, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                ...commonOptions,
                plugins: {
                    ...commonOptions.plugins,
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Cahaya: ' + (hasValue(context.parsed.y) ? context.parsed.y.toFixed(0) : 'N/A') + ' Lux';
                            }
                        }
                    }
                }
            }
        });
    }

    // Motion Chart (Bar Chart)
    const motionCtx = document.getElementById('motionChart');
    if (motionCtx) {
        motionChart = new Chart(motionCtx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Deteksi Gerakan',
                    data: motions,
                    backgroundColor: motions.map(m => m === 1 ? 'rgba(239, 68, 68, 0.8)' : 'rgba(156, 163, 175, 0.3)'),
                    borderColor: motions.map(m => m === 1 ? 'rgb(239, 68, 68)' : 'rgb(156, 163, 175)'),
                    borderWidth: 1
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 1,
                        ticks: {
                            stepSize: 1,
                            callback: function(value) {
                                return value === 1 ? 'Terdeteksi' : 'Tidak';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    ...commonOptions.plugins,
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y === 1 ? 'Gerakan Terdeteksi' : 'Tidak Ada Gerakan';
                            }
                        }
                    }
                }
            }
        });
    }
}

// Update statistics cards
function updateStatistics(stats) {
    if (!stats) return;

    const avgTemp = document.getElementById('avg-temperature');
    const avgHum = document.getElementById('avg-humidity');
    const avgLight = document.getElementById('avg-light');
    const totalReadings = document.getElementById('total-readings');

    if (avgTemp) {
        avgTemp.textContent = hasValue(stats.avg_temperature) ? Number(stats.avg_temperature).toFixed(1) + '°C' : '--°C';
    }
    if (avgHum) {
        avgHum.textContent = hasValue(stats.avg_humidity) ? Number(stats.avg_humidity).toFixed(1) + '%' : '--%';
    }
    if (avgLight) {
        avgLight.textContent = hasValue(stats.avg_light) ? Math.round(Number(stats.avg_light)) + ' Lux' : '-- Lux';
    }
    if (totalReadings) {
        totalReadings.textContent = hasValue(stats.total_readings) ? Number(stats.total_readings).toLocaleString('id-ID') : '--';
    }
}

// Update latest sensor table with new data
function updateLatestTable(readings) {
    const tableBody = document.getElementById('sensor-table-body');
    const tableCount = document.getElementById('sensor-table-count');

    if (!tableBody || !Array.isArray(readings)) return;

    if (readings.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="5" class="px-6 py-4 text-center text-sm text-secondary-500">Tidak ada data tersedia</td></tr>';
        if (tableCount) tableCount.textContent = '0';
        return;
    }

    const visibleReadings = readings.slice(0, 10);
    tableBody.innerHTML = visibleReadings.map(reading => `
        <tr class="hover:bg-secondary-50 transition">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-secondary-900">${formatSensorDateTime(reading)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-secondary-900">${formatReadingValue(reading.temperature, 1)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-secondary-900">${formatReadingValue(reading.humidity, 1)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-secondary-900">${formatReadingValue(reading.light_lux, 0)}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">${motionBadge(reading)}</td>
        </tr>
    `).join('');

    if (tableCount) {
        tableCount.textContent = readings.length.toLocaleString('id-ID');
    }
}

// Update charts with new data
function updateCharts(chartData) {
    if (!chartData || chartData.length === 0) return;

    const labels = chartData.map(chartTimeLabel);

    const temperatures = chartData.map(d => chartValue(d.temperature));
    const humidities = chartData.map(d => chartValue(d.humidity));
    const lights = chartData.map(d => chartValue(d.light_lux));
    const motions = chartData.map(d => d.pir_status ? 1 : 0);

    // Update Temperature Chart
    if (temperatureChart) {
        temperatureChart.data.labels = labels;
        temperatureChart.data.datasets[0].data = temperatures;
        temperatureChart.update('none'); // 'none' for no animation
    }

    // Update Humidity Chart
    if (humidityChart) {
        humidityChart.data.labels = labels;
        humidityChart.data.datasets[0].data = humidities;
        humidityChart.update('none');
    }

    // Update Light Chart
    if (lightChart) {
        lightChart.data.labels = labels;
        lightChart.data.datasets[0].data = lights;
        lightChart.update('none');
    }

    // Update Motion Chart
    if (motionChart) {
        motionChart.data.labels = labels;
        motionChart.data.datasets[0].data = motions;
        motionChart.data.datasets[0].backgroundColor = motions.map(m => 
            m === 1 ? 'rgba(239, 68, 68, 0.8)' : 'rgba(156, 163, 175, 0.3)'
        );
        motionChart.data.datasets[0].borderColor = motions.map(m => 
            m === 1 ? 'rgb(239, 68, 68)' : 'rgb(156, 163, 175)'
        );
        motionChart.update('none');
    }
}

let refreshIntervalId;

// Auto-refresh data at configured intervals
function startAutoRefresh(rate = 30000) {
    if (refreshIntervalId) {
        clearInterval(refreshIntervalId);
    }

    if (rate === 0) {
        return; // Paused
    }

    refreshIntervalId = setInterval(async () => {
        try {
            // Fetch latest stats
            const statsResponse = await fetch('/api/dashboard/stats');
            if (statsResponse.ok) {
                const statsData = await statsResponse.json();
                if (statsData.success) {
                    updateStatistics(statsData.data);
                }
            }

            // Fetch latest sensor table data
            const latestResponse = await fetch('/api/dashboard/latest?limit=100');
            if (latestResponse.ok) {
                const latestDataResponse = await latestResponse.json();
                if (latestDataResponse.success) {
                    updateLatestTable(latestDataResponse.data);
                }
            }

            // Fetch latest chart data
            const timeframeSelect = document.getElementById('timeframe-select');
            const hours = timeframeSelect ? timeframeSelect.value : 24;
            const chartResponse = await fetch(`/api/dashboard/chart-data?hours=${hours}&limit=100`);
            if (chartResponse.ok) {
                const chartDataResponse = await chartResponse.json();
                if (chartDataResponse.success) {
                    updateCharts(chartDataResponse.data);
                }
            }

            // Update last update time
            const lastUpdate = document.getElementById('last-update');
            if (lastUpdate) {
                const now = new Date();
                lastUpdate.textContent = now.toLocaleTimeString('id-ID');
            }

        } catch (error) {
            console.error('Error refreshing data:', error);
        }
    }, rate);
}

function setupRefreshRateControl() {
    const refreshSelect = document.getElementById('refresh-rate-select');
    if (refreshSelect) {
        refreshSelect.addEventListener('change', function() {
            const rate = parseInt(this.value, 10);
            startAutoRefresh(rate);
        });
    }
}

// Format number with Indonesian locale
function formatNumber(num, decimals = 0) {
    if (num === null || num === undefined) return 'N/A';
    return num.toLocaleString('id-ID', { 
        minimumFractionDigits: decimals, 
        maximumFractionDigits: decimals 
    });
}
