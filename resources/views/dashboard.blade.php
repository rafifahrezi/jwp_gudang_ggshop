    {{-- resources/views/pages/dashboard.blade.php --}}
    @extends('layouts.app')

    @section('title', 'Dashboard')

    @section('content')
        <div class="space-y-6" x-data="dashboardData()">
            {{-- Welcome Section --}}
            <div class="rounded-2xl p-6 flex items-center justify-between"
                style="background: linear-gradient(135deg, #0F172A 0%, #1E3A5F 100%); box-shadow: 0 4px 20px rgba(14,165,233,0.15);">
                <div>
                    <h1 class="text-white mb-1" style="font-size: 22px; font-weight: 700;">
                        Selamat Datang, {{ auth()->user()->name ?? 'Administrator' }}! 👋
                    </h1>
                    <p class="text-sky-300" style="font-size: 14px;">
                        <span x-text="currentDate"></span> · Sistem Manajemen Persediaan Barang
                    </p>
                </div>
            </div>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <template x-for="card in summaryCards" :key="card.id">
                    <div class="rounded-2xl p-5"
                        style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <p class="text-slate-500 mb-1" style="font-size: 12px;" x-text="card.title"></p>
                                <p class="text-slate-900" style="font-size: 26px; font-weight: 700; line-height: 1.2;"
                                    x-text="card.value"></p>
                            </div>
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                                :style="`background: ${card.bg};`">
                                <svg x-show="card.icon === 'package'" class="w-[20px] h-[20px]"
                                    :style="`color: ${card.iconColor};`" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9-4v4m0 0v4m0-4h4m-4 0H9">
                                    </path>
                                </svg>
                                <svg x-show="card.icon === 'package-plus'" class="w-[20px] h-[20px]"
                                    :style="`color: ${card.iconColor};`" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4">
                                    </path>
                                </svg>
                                <svg x-show="card.icon === 'package-minus'" class="w-[20px] h-[20px]"
                                    :style="`color: ${card.iconColor};`" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4">
                                    </path>
                                </svg>
                                <svg x-show="card.icon === 'alert'" class="w-[20px] h-[20px]"
                                    :style="`color: ${card.iconColor};`" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4v2m0 0a9 9 0 110-18 9 9 0 010 18z"></path>
                                </svg>
                            </div>
                        </div>
                        {{-- <div class="flex items-center gap-1.5">
                        <svg x-show="card.up" class="w-[14px] h-[14px]" style="color: #10B981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m0 0l4 4m10-4v12m0 0l4-4m0 0l-4-4"></path>
                        </svg>
                        <svg x-show="!card.up" class="w-[14px] h-[14px]" style="color: #EF4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                        <span :style="`font-size: 12px; color: ${card.changeColor}; font-weight: 600;`" x-text="card.change"></span>
                        <span class="text-slate-400" style="font-size: 11px;" x-text="card.changeLabel"></span>
                    </div> --}}
                    </div>
                </template>
            </div>

            {{-- Charts Row --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                {{-- Trend Chart --}}
                <div class="lg:col-span-2 rounded-2xl p-5"
                    style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-slate-800" style="font-size: 15px; font-weight: 600;">Tren Inventori Mingguan
                            </h3>
                            <p class="text-slate-400" style="font-size: 12px;">Barang masuk & keluar 7 hari terakhir</p>
                        </div>
                        <button class="text-slate-400 hover:text-slate-600;">
                            <svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z">
                                </path>
                            </svg>
                        </button>
                    </div>
                    <canvas id="trendChart" height="80"></canvas>
                </div>

                {{-- Low Stock Alerts --}}
                <div class="rounded-2xl p-5"
                    style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-[16px] h-[16px] text-amber-500" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4v2m0 0a9 9 0 110-18 9 9 0 010 18z"></path>
                        </svg>
                        <h3 class="text-slate-800" style="font-size: 15px; font-weight: 600;">Stok Menipis</h3>
                        <span class="ml-auto text-white rounded-full px-2 py-0.5"
                            style="background: #EF4444; font-size: 10px; font-weight: 700;"
                            x-text="lowStockItems.length"></span>
                    </div>

                    <div class="space-y-4">
                        <template x-for="item in lowStockItems" :key="item.nama">
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-slate-700 truncate flex-1 mr-2"
                                        style="font-size: 12px; font-weight: 500;" x-text="item.nama"></span>
                                    <span class="text-red-500 flex-shrink-0" style="font-size: 12px; font-weight: 700;">
                                        <span x-text="item.stok"></span> <span x-text="item.unit"></span>
                                    </span>
                                </div>
                                <div class="w-full rounded-full h-1.5" style="background: #F1F5F9;">
                                    <div class="h-1.5 rounded-full"
                                        :style="`width: ${item.pct}%; background: ${item.pct < 20 ? '#EF4444' : '#F59E0B'};`" />
                                </div>
                                <p class="text-slate-400 mt-1" style="font-size: 10px;">
                                    Min. stok: <span x-text="item.min"></span> <span x-text="item.unit"></span>
                                </p>
                            </div>
                        </template>
                    </div>

                    <a href="{{ route('pages.persediaan') }}"
                        class="w-full mt-4 py-2 rounded-xl text-sky-600 font-semibold transition-all hover:bg-sky-50 block text-center"
                        style="border: 1px solid #BAE6FD; font-size: 12px;">
                        Lihat Semua
                    </a>
                </div>
            </div>

            {{-- Recent Transactions Table --}}
            <div class="rounded-2xl"
                style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
                <div class="flex items-center justify-between px-6 py-4 border-b" style="border-color: #F1F5F9;">
                    <div>
                        <h3 class="text-slate-800" style="font-size: 15px; font-weight: 600;">Transaksi Terbaru</h3>
                        <p class="text-slate-400" style="font-size: 12px;">5 transaksi terakhir</p>
                    </div>
                    {{-- <a href="{{ route('pages.masuk') }}"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sky-600 transition-all hover:bg-sky-50"
                        style="border: 1px solid #BAE6FD; font-size: 12px;">
                        <svg class="w-[13px] h-[13px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                            </path>
                        </svg>
                        Lihat Semua
                    </a> --}}
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr style="background: #F8FAFC;">
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    ID Transaksi</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Nama Barang</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Kategori</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Tipe</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Qty</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Tanggal</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="trx in recentTransactions" :key="trx.id">
                                <tr class="border-t hover:bg-slate-50 transition-colors" style="border-color: #F8FAFC;">
                                    <td class="px-5 py-3.5" style="font-size: 12.5px; color: #0EA5E9; font-weight: 600;"
                                        x-text="trx.id"></td>
                                    <td class="px-5 py-3.5" style="font-size: 13px; color: #1E293B; font-weight: 500;"
                                        x-text="trx.barang"></td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2.5 py-1 rounded-lg"
                                            style="background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 500;"
                                            x-text="trx.kategori"></span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="flex items-center gap-1.5 w-fit px-2.5 py-1 rounded-lg"
                                            :style="`background: ${trx.tipe === 'masuk' ? 'rgba(16,185,129,0.1)' : 'rgba(249,115,22,0.1)'}; color: ${trx.tipe === 'masuk' ? '#059669' : '#EA580C'}; font-size: 11px; font-weight: 600;`">
                                            <svg x-show="trx.tipe === 'masuk'" class="w-[11px] h-[11px]" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v16m8-8H4"></path>
                                            </svg>
                                            <svg x-show="trx.tipe === 'keluar'" class="w-[11px] h-[11px]" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 12H4"></path>
                                            </svg>
                                            <span x-text="trx.tipe === 'masuk' ? 'Masuk' : 'Keluar'"></span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-slate-700" style="font-size: 13px; font-weight: 600;"
                                        x-text="trx.qty"></td>
                                    <td class="px-5 py-3.5 text-slate-500" style="font-size: 12px;" x-text="trx.tanggal">
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2.5 py-1 rounded-lg"
                                            :style="`background: ${trx.status === 'Selesai' ? 'rgba(16,185,129,0.1)' : 'rgba(245,158,11,0.1)'}; color: ${trx.status === 'Selesai' ? '#059669' : '#D97706'}; font-size: 11px; font-weight: 600;`"
                                            x-text="trx.status"></span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Alpine.js & Chart.js Script --}}
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            function dashboardData() {
                return {
                    currentDate: new Date().toLocaleDateString('id-ID', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    }),
                    loading: true,
                    chart: null,
                    chartData: null,
                    summaryCards: [],
                    lowStockItems: [],
                    recentTransactions: [],
                    async init() {
                        try {
                            await Promise.all([
                                this.fetchSummary(),
                                this.fetchLowStocks(),
                                this.fetchTransactions(),
                                this.fetchChart(),
                            ]);
                        } catch (error) {
                            console.error(error);
                        } finally {
                            this.loading = false;
                        }
                    },

                    async fetchData(url) {
                        const response = await fetch(url);
                        if (!response.ok) {
                            throw new Error('Failed fetching data');
                        }
                        return await response.json();
                    },

                    async fetchSummary() {
                        this.summaryCards = await this.fetchData('/api/dashboard/summary');
                    },

                    async fetchLowStocks() {
                        this.lowStockItems = await this.fetchData('/api/dashboard/low-stocks');
                    },

                    async fetchTransactions() {
                        this.recentTransactions = await this.fetchData('/api/dashboard/recent-transactions');
                    },

                    async fetchChart() {
                        this.chartData = await this.fetchData('/api/dashboard/chart-data');
                        this.$nextTick(() => {
                            this.initChart();
                        });
                    },

                    initChart() {
                        const ctx = document.getElementById('trendChart');
                        if (!ctx || !this.chartData) return;
                        if (this.chart) {
                            this.chart.destroy();
                        }
                        this.chart = new Chart(ctx, {
                            type: 'line',
                            data: {
                                labels: this.chartData.labels,
                                datasets: this.chartData.datasets.map(dataset => ({
                                    ...dataset,
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4,
                                    pointRadius: 4,
                                    pointHoverRadius: 5,
                                    pointBackgroundColor: dataset.borderColor,
                                    pointBorderColor: '#fff',
                                    pointBorderWidth: 2,
                                }))
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: true,
                                plugins: {
                                    legend: {
                                        display: true,
                                        position: 'bottom',
                                        labels: {
                                            usePointStyle: true,
                                            padding: 15,
                                            font: {
                                                size: 12,
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        grid: {
                                            color: 'rgba(0,0,0,0.05)',
                                            drawBorder: false,
                                        },
                                        ticks: {
                                            precision: 0,
                                            font: {
                                                size: 11,
                                            },
                                            color: '#94A3B8'
                                        }
                                    },
                                    x: {
                                        grid: {
                                            display: false,
                                            drawBorder: false,
                                        },
                                        ticks: {
                                            font: {
                                                size: 11,
                                            },
                                            color: '#94A3B8'
                                        }
                                    }
                                }
                            }
                        });
                    }
                }
            }
        </script>
    @endsection
