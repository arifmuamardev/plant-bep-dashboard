// Reverb Real-time Listener
// This file handles real-time updates from Laravel Reverb

// Request permission for HTML5 web notifications on load
document.addEventListener('DOMContentLoaded', () => {
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }
});

// Check if Reverb is available
if (typeof window.Echo !== 'undefined') {
    console.log('Reverb is available, setting up listeners...');

    // Listen to sensor-data channel
    window.Echo.private('sensor-data')
        .listen('.sensor.updated', (event) => {
            console.log('New sensor data received:', event);
            
            // Update statistics
            if (typeof updateStatistics === 'function') {
                // Fetch fresh stats
                fetch('/api/dashboard/stats')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            updateStatistics(data.data);
                        }
                    })
                    .catch(error => console.error('Error fetching stats:', error));
            }

            // Update charts
            if (typeof updateCharts === 'function') {
                // Fetch fresh chart data
                fetch('/api/dashboard/chart-data?hours=24&limit=100')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            updateCharts(data.data);
                        }
                    })
                    .catch(error => console.error('Error fetching chart data:', error));
            }

            // Show notification
            showNotification('Data sensor diperbarui!', 'bg-primary-500');
        })
        .listen('.alert.triggered', (event) => {
            console.log('New alert triggered:', event);
            
            // Trigger native desktop notification + web toast
            triggerDesktopNotification(event.message);

            // Dynamically show the warning badge on the navbar bell icon
            const navBadge = document.getElementById('nav-alert-badge');
            if (navBadge) {
                navBadge.style.display = 'flex';
            }

            // Prepend new alert to the navbar unread dropdown list
            const alertsList = document.getElementById('nav-alerts-list');
            if (alertsList) {
                const emptyMsg = alertsList.querySelector('.text-center');
                if (emptyMsg) {
                    alertsList.innerHTML = '';
                }
                const newAlertHtml = `
                    <div class="px-4 py-3 hover:bg-secondary-50 dark:hover:bg-secondary-800/40 transition">
                        <p class="text-xs text-secondary-800 dark:text-secondary-200 font-medium line-clamp-2">${String(event.message).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;")}</p>
                        <span class="text-[10px] text-secondary-400 dark:text-secondary-500 mt-1 block font-mono">Baru saja</span>
                    </div>
                `;
                alertsList.insertAdjacentHTML('afterbegin', newAlertHtml);
            }
        });

    console.log('Reverb listeners set up successfully');
} else {
    console.warn('Reverb (Echo) is not available. Real-time updates disabled.');
}

// Trigger native desktop notification if permitted, fallback to custom toast
function triggerDesktopNotification(message) {
    if ('Notification' in window && Notification.permission === 'granted') {
        try {
            new Notification('Peringatan IoT Sensor!', {
                body: message
            });
        } catch (e) {
            console.error('Desktop notification failed:', e);
        }
    }
    
    // Always show in-app toast notification in red
    showNotification(message, 'bg-red-500');
}

// Show notification helper
function showNotification(message, bgClass = 'bg-primary-500') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 ${bgClass} text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in max-w-sm`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    // Remove after 4 seconds
    setTimeout(() => {
        notification.classList.add('animate-fade-out');
        setTimeout(() => {
            if (notification.parentNode) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, 4000);
}

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fade-out {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-10px);
        }
    }
    
    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
    
    .animate-fade-out {
        animation: fade-out 0.3s ease-out;
    }
`;
document.head.appendChild(style);
