<?php $__env->startSection('title', 'KPI Reporting Dashboard'); ?>
<?php $__env->startSection('page-title', 'KPI Reporting Dashboard'); ?>

<?php $__env->startPush('head-scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div x-data="reportingDashboard()" x-init="init()">
    <div class="max-w-7xl mx-auto space-y-6">
        
        <!-- Header & Filters -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Performance Overview</h2>
                    <p class="text-sm text-gray-500">Track KPIs and team performance</p>
                </div>
                
                <div class="flex flex-wrap items-center gap-3">
                    <!-- Date Range -->
                    <select x-model="dateRange" @change="updateDates()" class="form-input py-2">
                        <option value="7">Last 7 Days</option>
                        <option value="30">Last 30 Days</option>
                        <option value="90">Last 3 Months</option>
                        <option value="custom">Custom Range</option>
                    </select>
                    
                    <template x-if="dateRange === 'custom'">
                        <div class="flex items-center gap-2">
                            <input type="date" x-model="startDate" class="form-input py-2">
                            <span class="text-gray-500">to</span>
                            <input type="date" x-model="endDate" class="form-input py-2">
                            <button @click="fetchData()" class="btn-primary py-2">Apply</button>
                        </div>
                    </template>
                    
                    <!-- Export Buttons -->
                    <button @click="window.print()" class="btn-secondary py-2">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Print / PDF
                    </button>
                </div>
            </div>
        </div>

        <!-- Loading State -->
        <div x-show="loading" class="flex items-center justify-center py-12">
            <div class="text-center">
                <svg class="animate-spin h-12 w-12 text-blue-600 mx-auto" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="mt-4 text-gray-600">Loading dashboard data...</p>
            </div>
        </div>

        <!-- Error State -->
        <div x-show="error" class="bg-red-50 border border-red-200 rounded-xl p-6" x-cloak>
            <div class="flex items-start">
                <svg class="w-6 h-6 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h3 class="text-lg font-semibold text-red-900">Error Loading Data</h3>
                    <p class="text-red-700 mt-1" x-text="error"></p>
                    <button @click="fetchData()" class="mt-3 btn-primary">Retry</button>
                </div>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div x-show="!loading && !error">
            
            <!-- Health Indicators -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">🏥 Indikator Kesehatan</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Repeat Ticket Rate -->
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600">Tingkat Tiket Berulang</p>
                        <p class="text-2xl font-bold mt-1" :class="health.repeatRate <= 5 ? 'text-green-600' : 'text-red-600'">
                            <span x-text="health.repeatRate"></span>%
                        </p>
                        <p class="text-xs text-gray-500 mt-1">Target: &lt;5%</p>
                    </div>
                    
                    <!-- Volume Trend -->
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600">Tren Volume</p>
                        <p class="text-2xl font-bold mt-1" :class="health.volumeTrend === 'down' ? 'text-green-600' : (health.volumeTrend === 'up' ? 'text-red-600' : 'text-gray-600')">
                            <span x-text="health.volumeChange > 0 ? '+' : ''"></span><span x-text="health.volumeChange"></span>%
                        </p>
                        <p class="text-xs text-gray-500 mt-1">vs periode sebelumnya</p>
                    </div>
                    
                    <!-- Total Resolved -->
                    <div class="p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-600">Tiket Terselesaikan</p>
                        <p class="text-2xl font-bold text-blue-600 mt-1">
                            <span x-text="health.resolved"></span>
                        </p>
                        <p class="text-xs text-gray-500 mt-1">dalam periode ini</p>
                    </div>
                </div>
            </div>

            <!-- Charts Row 1 -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Ticket Trend -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tren Tiket</h3>
                    <div class="relative" style="height: 300px;">
                        <div x-show="trendData.labels.length === 0" class="flex items-center justify-center h-full text-gray-500">
                            Tidak ada data untuk periode ini
                        </div>
                        <canvas id="trendChart" style="display: block; width: 100% !important; height: 100% !important;"></canvas>
                    </div>
                </div>

                <!-- Status Distribution -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Distribusi Status</h3>
                    <div class="relative" style="height: 300px;">
                        <div x-show="Object.keys(statusData).length === 0" class="flex items-center justify-center h-full text-gray-500">
                            Tidak ada data untuk periode ini
                        </div>
                        <canvas id="statusChart" style="display: block; width: 100% !important; height: 100% !important;"></canvas>
                    </div>
                </div>
            </div>

            <!-- Charts Row 2 -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Top Products -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Produk Teratas</h3>
                    <div class="relative" style="height: 300px;">
                        <div x-show="productData.length === 0" class="flex items-center justify-center h-full text-gray-500">
                            Tidak ada data untuk periode ini
                        </div>
                        <canvas id="productChart" style="display: block; width: 100% !important; height: 100% !important;"></canvas>
                    </div>
                </div>

                <!-- Top Categories -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori Teratas</h3>
                    <div class="relative" style="height: 300px;">
                        <div x-show="categoryData.length === 0" class="flex items-center justify-center h-full text-gray-500">
                            Tidak ada data untuk periode ini
                        </div>
                        <canvas id="categoryChart" style="display: block; width: 100% !important; height: 100% !important;"></canvas>
                    </div>
                </div>
            </div>

            <!-- Agent Performance Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900">Papan Peringkat Agen</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peringkat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Agen</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tiket</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Resolved</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tingkat Resolusi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rata-rata Waktu</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Skor KPI</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <template x-for="(agent, index) in agents" :key="agent.id">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full text-sm font-bold"
                                              :class="index === 0 ? 'bg-yellow-100 text-yellow-800' : (index === 1 ? 'bg-gray-100 text-gray-800' : (index === 2 ? 'bg-orange-100 text-orange-800' : 'bg-gray-50 text-gray-500'))">
                                            <span x-text="index + 1"></span>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs font-bold"
                                                 x-text="getInitials(agent.name)">
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900" x-text="agent.name"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="agent.tickets"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="agent.resolved"></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full"
                                              :class="agent.resolution_rate >= 85 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                              x-text="agent.resolution_rate + '%'">
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="formatTime(agent.avg_time)"></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <div class="w-16 bg-gray-200 rounded-full h-2">
                                                <div class="h-2 rounded-full"
                                                     :class="agent.score >= 80 ? 'bg-green-500' : (agent.score >= 60 ? 'bg-yellow-500' : 'bg-red-500')"
                                                     :style="'width: ' + agent.score + '%'">
                                                </div>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900" x-text="agent.score"></span>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="agents.length === 0">
                                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                    Tidak ada data agen untuk periode ini.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Insights Section -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">💡 Wawasan & Rekomendasi</h3>
                <div class="space-y-3">
                    <template x-for="insight in insights" :key="insight.title">
                        <div class="p-4 rounded-lg" :class="insight.type === 'warning' ? 'bg-yellow-50 border border-yellow-200' : 'bg-green-50 border border-green-200'">
                            <div class="flex items-start">
                                <span class="text-2xl mr-3" x-text="insight.icon"></span>
                                <div>
                                    <h4 class="font-semibold" :class="insight.type === 'warning' ? 'text-yellow-900' : 'text-green-900'" x-text="insight.title"></h4>
                                    <p class="text-sm mt-1" :class="insight.type === 'warning' ? 'text-yellow-700' : 'text-green-700'" x-text="insight.message"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                    <div x-show="insights.length === 0" class="text-center py-8 text-gray-500">
                        Tidak ada wawasan untuk periode ini.
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php $__env->startPush('alpine-components'); ?>
<script>
function reportingDashboard() {
    return {
        dateRange: '30',
        startDate: '',
        endDate: '',
        loading: true,
        error: null,
        kpis: {},
        health: {
            repeatRate: 0,
            volumeChange: 0,
            volumeTrend: 'stable',
            resolved: 0
        },
        agents: [],
        insights: [],
        trendData: { labels: [], data: [] },
        statusData: {},
        productData: [],
        categoryData: [],
        trendChart: null,
        statusChart: null,
        productChart: null,
        categoryChart: null,

        init() {
            console.log('Reporting Dashboard initialized');
            console.log('Chart.js loaded:', typeof Chart !== 'undefined');
            
            if (typeof Chart === 'undefined') {
                console.error('Chart.js is not loaded! Check CDN connection.');
                this.error = 'Chart.js tidak dapat dimuat. Periksa koneksi internet.';
                this.loading = false;
                return;
            }
            
            this.updateDates();
        },

        updateDates() {
            const end = new Date();
            let start = new Date();
            
            if (this.dateRange === 'custom') {
                return;
            }
            
            start.setDate(end.getDate() - parseInt(this.dateRange));
            
            this.startDate = start.toISOString().split('T')[0];
            this.endDate = end.toISOString().split('T')[0];
            
            this.fetchData();
        },

        async fetchData() {
            this.loading = true;
            this.error = null;

            const params = `?start_date=${this.startDate}&end_date=${this.endDate}`;

            try {
                // Fetch all data in parallel
                const [kpiRes, agentsRes, trendsRes, statusRes, issuesRes, repeatRes, volumeRes, insightsRes] = await Promise.all([
                    fetch(`/api/reporting/kpi${params}`),
                    fetch(`/api/reporting/agents${params}`),
                    fetch(`/api/reporting/trends${params}`),
                    fetch(`/api/reporting/status${params}`),
                    fetch(`/api/reporting/issues${params}`),
                    fetch(`/api/reporting/repeat-analysis${params}`),
                    fetch(`/api/reporting/volume-trend${params}`),
                    fetch(`/api/reporting/insights${params}`)
                ]);

                // Check for errors
                if (!kpiRes.ok) throw new Error('Failed to load KPI data');

                // Parse responses
                this.kpis = await kpiRes.json();
                this.agents = await agentsRes.json();
                this.trendData = await trendsRes.json();
                this.statusData = await statusRes.json();

                const issues = await issuesRes.json();
                this.productData = issues.products || [];
                this.categoryData = issues.categories || [];

                const repeat = await repeatRes.json();
                this.health.repeatRate = repeat.repeat_rate || 0;

                const volume = await volumeRes.json();
                this.health.volumeChange = volume.change_percent || 0;
                this.health.volumeTrend = volume.trend || 'stable';

                this.insights = await insightsRes.json();

                // Calculate resolved count from KPIs
                if (this.kpis.resolution_rate && this.kpis.total_tickets) {
                    this.health.resolved = Math.round((this.kpis.resolution_rate.value / 100) * this.kpis.total_tickets.value);
                }

                // Render charts after data is loaded
                this.$nextTick(() => {
                    setTimeout(() => {
                        this.renderCharts();
                    }, 300);
                });

            } catch (err) {
                this.error = err.message || 'Gagal memuat data dashboard. Silakan coba lagi.';
            } finally {
                this.loading = false;
            }
        },

        renderCharts() {
            // Use setTimeout to ensure DOM is fully rendered
            setTimeout(() => {
                this.renderTrendChart();
                this.renderStatusChart();
                this.renderProductChart();
                this.renderCategoryChart();
            }, 300);
        },

        renderTrendChart() {
            const canvas = document.getElementById('trendChart');
            if (!canvas) return;

            if (!this.trendData.labels || this.trendData.labels.length === 0) return;

            const ctx = canvas.getContext('2d');
            if (this.trendChart) {
                this.trendChart.destroy();
            }

            try {
                this.trendChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: this.trendData.labels,
                        datasets: [{
                            label: 'Tiket Dibuat',
                            data: this.trendData.data,
                            borderColor: '#3B82F6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 3,
                            pointHoverRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            duration: 500
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: true
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1 },
                                grid: {
                                    display: true
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    maxRotation: 45,
                                    minRotation: 45
                                }
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error rendering trend chart:', error);
            }
        },

        renderStatusChart() {
            const canvas = document.getElementById('statusChart');
            if (!canvas) return;

            if (!this.statusData || Object.keys(this.statusData).length === 0) return;

            const ctx = canvas.getContext('2d');
            if (this.statusChart) {
                this.statusChart.destroy();
            }

            const labels = Object.keys(this.statusData).map(k => k.replace('_', ' ').toUpperCase());
            const values = Object.values(this.statusData);
            const colors = ['#EF4444', '#F59E0B', '#3B82F6', '#10B981', '#6B7280'];

            try {
                this.statusChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            backgroundColor: colors,
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            duration: 500
                        },
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: {
                                    padding: 15,
                                    font: {
                                        size: 11
                                    }
                                }
                            },
                            tooltip: {
                                enabled: true
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error rendering status chart:', error);
            }
        },

        renderProductChart() {
            const canvas = document.getElementById('productChart');
            if (!canvas) return;

            if (!this.productData || this.productData.length === 0) return;

            const ctx = canvas.getContext('2d');
            if (this.productChart) {
                this.productChart.destroy();
            }

            try {
                this.productChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: this.productData.map(p => p.product),
                        datasets: [{
                            label: 'Tiket',
                            data: this.productData.map(p => p.count),
                            backgroundColor: '#3B82F6',
                            borderRadius: 4,
                            barThickness: 20
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            duration: 500
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: true
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { stepSize: 1 },
                                grid: {
                                    display: true
                                }
                            },
                            y: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error rendering product chart:', error);
            }
        },

        renderCategoryChart() {
            const canvas = document.getElementById('categoryChart');
            if (!canvas) return;

            if (!this.categoryData || this.categoryData.length === 0) return;

            const ctx = canvas.getContext('2d');
            if (this.categoryChart) {
                this.categoryChart.destroy();
            }

            try {
                this.categoryChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: this.categoryData.map(c => c.category),
                        datasets: [{
                            label: 'Tiket',
                            data: this.categoryData.map(c => c.count),
                            backgroundColor: '#10B981',
                            borderRadius: 4,
                            barThickness: 20
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: {
                            duration: 500
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: true
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { stepSize: 1 },
                                grid: {
                                    display: true
                                }
                            },
                            y: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Error rendering category chart:', error);
            }
        },

        getKpiStatus(kpi) {
            if (kpi.target === null || kpi.target === undefined) return '-';
            
            const value = parseFloat(kpi.value);
            const target = parseFloat(kpi.target);
            const lowerIsBetter = kpi.lower_is_better;
            
            if (lowerIsBetter) {
                return value <= target ? '✅ Pass' : '❌ Fail';
            } else {
                return value >= target ? '✅ Pass' : '❌ Fail';
            }
        },

        getKpiStatusClass(kpi) {
            if (kpi.target === null || kpi.target === undefined) return 'bg-gray-100 text-gray-800';
            
            const value = parseFloat(kpi.value);
            const target = parseFloat(kpi.target);
            const lowerIsBetter = kpi.lower_is_better;
            
            if (lowerIsBetter) {
                return value <= target ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
            } else {
                return value >= target ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
            }
        },

        getTrendClass(kpi) {
            if (kpi.previous === 0 || kpi.previous === null || kpi.previous === undefined) return 'text-gray-500';
            
            const value = parseFloat(kpi.value);
            const previous = parseFloat(kpi.previous);
            const lowerIsBetter = kpi.lower_is_better;
            
            if (lowerIsBetter) {
                return value < previous ? 'text-green-600' : (value > previous ? 'text-red-600' : 'text-gray-500');
            } else {
                return value > previous ? 'text-green-600' : (value < previous ? 'text-red-600' : 'text-gray-500');
            }
        },

        getInitials(name) {
            if (!name) return '?';
            const parts = name.split(' ');
            if (parts.length === 1) return parts[0].charAt(0).toUpperCase();
            return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
        },

        formatTime(days) {
            if (!days || days === 0) return '-';
            if (days < 1) {
                const hours = Math.round(days * 24);
                return hours + ' jam';
            }
            return Math.round(days * 10) / 10 + ' hari';
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AARON ETHES\itsov2\resources\views/reporting/index.blade.php ENDPATH**/ ?>