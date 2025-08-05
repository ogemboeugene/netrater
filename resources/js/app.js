import './bootstrap';
import Alpine from 'alpinejs';

// Make Alpine available globally
window.Alpine = Alpine;

// NetRator specific JavaScript functionality
window.NetRator = {
    // Dark mode management
    darkMode: {
        init() {
            // Check for saved dark mode preference or default to system preference
            const saved = localStorage.getItem('darkMode');
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            this.enabled = saved !== null ? saved === 'true' : systemPrefersDark;
            this.apply();
            
            // Listen for system preference changes
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                if (localStorage.getItem('darkMode') === null) {
                    this.enabled = e.matches;
                    this.apply();
                }
            });
        },
        
        toggle() {
            this.enabled = !this.enabled;
            localStorage.setItem('darkMode', this.enabled);
            this.apply();
            
            // Trigger custom event for components that need to respond
            window.dispatchEvent(new CustomEvent('darkModeToggled', { 
                detail: { enabled: this.enabled } 
            }));
            
            return this.enabled;
        },
        
        apply() {
            if (this.enabled) {
                document.documentElement.classList.add('dark');
                document.body.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
                document.body.classList.remove('dark');
            }
        },
        
        enabled: false
    },

    // Format bytes to human readable format
    formatBytes(bytes, decimals = 2) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    },

    // Format duration to human readable format
    formatDuration(seconds) {
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const secs = seconds % 60;
        
        if (hours > 0) {
            return `${hours}h ${minutes}m ${secs}s`;
        } else if (minutes > 0) {
            return `${minutes}m ${secs}s`;
        } else {
            return `${secs}s`;
        }
    },

    // Format currency
    formatCurrency(amount, currency = 'USD') {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: currency
        }).format(amount);
    },

    // Real-time session timer
    startSessionTimer(elementId, startTime) {
        const element = document.getElementById(elementId);
        if (!element) return;

        const updateTimer = () => {
            const now = new Date().getTime();
            const start = new Date(startTime).getTime();
            const elapsed = Math.floor((now - start) / 1000);
            element.textContent = this.formatDuration(elapsed);
        };

        updateTimer();
        return setInterval(updateTimer, 1000);
    },

    // Data usage progress bar
    updateDataProgress(elementId, used, total) {
        const element = document.getElementById(elementId);
        if (!element) return;

        const percentage = Math.min((used / total) * 100, 100);
        const progressBar = element.querySelector('.data-progress-bar');
        
        if (progressBar) {
            progressBar.style.width = `${percentage}%`;
            
            // Update color based on usage
            progressBar.classList.remove('low', 'medium', 'high');
            if (percentage < 50) {
                progressBar.classList.add('low');
            } else if (percentage < 80) {
                progressBar.classList.add('medium');
            } else {
                progressBar.classList.add('high');
            }
        }
    },

    // Auto-refresh functionality
    startAutoRefresh(callback, interval = 30000) {
        return setInterval(callback, interval);
    },

    // Show notification with dark mode support
    showNotification(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        const isDark = document.documentElement.classList.contains('dark');
        
        notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 max-w-md ${this.getNotificationClass(type, isDark)}`;
        notification.innerHTML = `
            <div class="flex items-center">
                <span class="mr-3">${this.getNotificationIcon(type)}</span>
                <span class="flex-1">${message}</span>
                <button class="ml-4 text-xl opacity-70 hover:opacity-100" onclick="this.parentElement.parentElement.remove()">&times;</button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
            notification.style.opacity = '1';
        }, 10);
        
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.transform = 'translateX(100%)';
                notification.style.opacity = '0';
                setTimeout(() => notification.remove(), 300);
            }
        }, duration);
    },

    getNotificationClass(type, isDark = false) {
        const baseClasses = 'transform translate-x-full opacity-0 transition-all duration-300';
        const darkSuffix = isDark ? '-dark' : '';
        
        const classes = {
            'success': `bg-green-500 text-white ${baseClasses}`,
            'error': `bg-red-500 text-white ${baseClasses}`,
            'warning': `bg-yellow-500 text-black ${baseClasses}`,
            'info': `bg-blue-500 text-white ${baseClasses}`
        };
        return classes[type] || classes.info;
    },

    getNotificationIcon(type) {
        const icons = {
            'success': '✓',
            'error': '✗',
            'warning': '⚠',
            'info': 'ℹ'
        };
        return icons[type] || icons.info;
    },

    // Enhanced AJAX helper with dark mode awareness
    async apiRequest(url, options = {}) {
        const defaultOptions = {
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }
        };

        const mergedOptions = { ...defaultOptions, ...options };
        if (mergedOptions.headers) {
            mergedOptions.headers = { ...defaultOptions.headers, ...options.headers };
        }

        try {
            const response = await fetch(url, mergedOptions);
            
            if (!response.ok) {
                const errorData = await response.json().catch(() => ({}));
                throw new Error(errorData.message || `HTTP ${response.status}: ${response.statusText}`);
            }
            
            return await response.json();
        } catch (error) {
            this.showNotification(error.message, 'error');
            throw error;
        }
    },

    // Form helpers
    serializeForm(form) {
        const formData = new FormData(form);
        const data = {};
        
        for (let [key, value] of formData.entries()) {
            if (data[key]) {
                if (Array.isArray(data[key])) {
                    data[key].push(value);
                } else {
                    data[key] = [data[key], value];
                }
            } else {
                data[key] = value;
            }
        }
        
        return data;
    },

    // Loading states
    setLoading(element, loading = true) {
        if (typeof element === 'string') {
            element = document.getElementById(element);
        }
        
        if (!element) return;
        
        if (loading) {
            element.classList.add('opacity-50', 'pointer-events-none');
            element.setAttribute('data-loading', 'true');
        } else {
            element.classList.remove('opacity-50', 'pointer-events-none');
            element.removeAttribute('data-loading');
        }
    }
};

// Alpine.js components with dark mode support
Alpine.data('wifiSession', () => ({
    session: null,
    timer: null,
    dataProgress: 0,
    darkMode: false,

    init() {
        this.darkMode = document.documentElement.classList.contains('dark');
        this.loadSession();
        this.startTimer();
        this.startDataMonitoring();
        
        // Listen for dark mode changes
        window.addEventListener('darkModeToggled', (e) => {
            this.darkMode = e.detail.enabled;
        });
    },

    async loadSession() {
        try {
            const response = await NetRator.apiRequest('/api/sessions/current');
            this.session = response.data;
        } catch (error) {
            console.error('Failed to load session:', error);
        }
    },

    startTimer() {
        if (this.session?.created_at) {
            this.timer = NetRator.startSessionTimer('session-timer', this.session.created_at);
        }
    },

    startDataMonitoring() {
        if (this.session) {
            const updateProgress = () => {
                if (this.session.package?.data_limit) {
                    this.dataProgress = (this.session.data_used / this.session.package.data_limit) * 100;
                }
            };

            updateProgress();
            NetRator.startAutoRefresh(async () => {
                await this.loadSession();
                updateProgress();
            });
        }
    },

    disconnect() {
        if (confirm('Are you sure you want to disconnect from WiFi?')) {
            NetRator.apiRequest('/api/portal/logout', { method: 'POST' })
                .then(() => {
                    window.location.reload();
                })
                .catch(error => {
                    console.error('Disconnect failed:', error);
                });
        }
    }
}));

Alpine.data('packageSelector', () => ({
    selectedPackage: null,
    packages: [],
    loading: false,

    init() {
        this.loadPackages();
    },

    async loadPackages() {
        this.loading = true;
        try {
            const response = await NetRator.apiRequest('/api/packages');
            this.packages = response.data;
        } catch (error) {
            console.error('Failed to load packages:', error);
        } finally {
            this.loading = false;
        }
    },

    selectPackage(pkg) {
        this.selectedPackage = pkg;
    },

    proceedToPayment() {
        if (this.selectedPackage) {
            window.location.href = `/portal/payment/${this.selectedPackage.id}`;
        }
    }
}));

Alpine.data('dashboard', () => ({
    stats: {},
    sessions: [],
    payments: [],
    loading: false,

    init() {
        this.loadDashboardData();
        NetRator.startAutoRefresh(() => this.loadDashboardData(), 60000);
    },

    async loadDashboardData() {
        this.loading = true;
        try {
            const response = await NetRator.apiRequest('/api/dashboard/stats');
            this.stats = response.data.stats;
            this.sessions = response.data.recent_sessions;
        } catch (error) {
            console.error('Failed to load dashboard data:', error);
        } finally {
            this.loading = false;
        }
    }
}));

// Global dark mode toggle function
window.toggleDarkMode = function() {
    return NetRator.darkMode.toggle();
};

// Initialize dark mode immediately
document.addEventListener('DOMContentLoaded', function() {
    NetRator.darkMode.init();
});

// Initialize Alpine only if not already initialized
if (!window.Alpine._x_dataStack) {
    Alpine.start();
}
