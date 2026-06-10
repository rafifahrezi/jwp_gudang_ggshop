{{-- resources/views/pages/laporan.blade.php --}}
@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="space-y-5" x-data="laporanData()">
        {{-- Header --}}
        <div>
            <h2 class="text-slate-800" style="font-size: 20px; font-weight: 700;">Laporan</h2>
            <p class="text-slate-500" style="font-size: 13px;">Generate dan unduh laporan inventori</p>
        </div>

        {{-- Filter Card --}}
        <div class="rounded-2xl p-5"
            style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
            <h3 class="text-slate-700 mb-4" style="font-size: 14px; font-weight: 600;">Filter Laporan</h3>
            <div class="flex flex-wrap items-end gap-4">
                {{-- Dari Tanggal --}}
                <div>
                    <label class="block text-slate-600 mb-1.5" style="font-size: 12px; font-weight: 500;">Dari Tanggal</label>
                    <input type="date" x-model="dateFrom"
                        class="px-4 py-2.5 rounded-xl outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                        @focus="$el.style.border = '1px solid #0EA5E9'"
                        @blur="$el.style.border = '1px solid #E2E8F0'" />
                </div>

                {{-- Sampai Tanggal --}}
                <div>
                    <label class="block text-slate-600 mb-1.5" style="font-size: 12px; font-weight: 500;">Sampai Tanggal</label>
                    <input type="date" x-model="dateTo"
                        class="px-4 py-2.5 rounded-xl outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                        @focus="$el.style.border = '1px solid #0EA5E9'"
                        @blur="$el.style.border = '1px solid #E2E8F0'" />
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-slate-600 mb-1.5" style="font-size: 12px; font-weight: 500;">Kategori</label>
                    <select x-model="category"
                        class="px-4 py-2.5 rounded-xl outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">
                        <option value="Semua">Semua</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Aksesoris">Aksesoris</option>
                        <option value="Alat Kantor">Alat Kantor</option>
                        <option value="ATK">ATK</option>
                    </select>
                </div>

                {{-- Generate Button --}}
                <button @click="generateReport()"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-white transition-all hover:opacity-90"
                    style="background: linear-gradient(135deg, #0EA5E9, #0284C7); font-size: 13px; font-weight: 600; box-shadow: 0 4px 12px rgba(14,165,233,0.3);">
                    <svg class="w-[15px] h-[15px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    Generate Laporan
                </button>

                {{-- Export Buttons --}}
                <div class="flex items-center gap-2 ml-auto">
                    <button @click="exportPDF()"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl transition-all hover:bg-red-50"
                        style="border: 1px solid #FECACA; color: #DC2626; font-size: 13px; font-weight: 500;">
                        <svg class="w-[15px] h-[15px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                            </path>
                        </svg>
                        PDF
                    </button>
                    <button @click="exportExcel()"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl transition-all hover:bg-green-50"
                        style="border: 1px solid #BBF7D0; color: #059669; font-size: 13px; font-weight: 500;">
                        <svg class="w-[15px] h-[15px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Excel
                    </button>
                </div>
            </div>
        </div>

        {{-- Content (Shown when generated) --}}
        <template x-if="generated">
            {{-- Stats Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <template x-for="(stat, index) in stats" :key="index">
                    <div class="rounded-2xl p-4"
                        style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                                :style="`background: ${stat.bg};`">
                                <svg class="w-[17px] h-[17px]" :style="`color: ${stat.color};`" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path x-show="stat.icon === 'chart'" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                    </path>
                                    <path x-show="stat.icon === 'up'" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    <path x-show="stat.icon === 'trending'" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    <path x-show="stat.icon === 'package'" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m0 0v10l8 4"></path>
                                </svg>
                            </div>
                            <span class="text-slate-500" style="font-size: 12px;" x-text="stat.label"></span>
                        </div>
                        <p class="text-slate-900" style="font-size: 24px; font-weight: 700;" x-text="stat.value"></p>
                    </div>
                </template>
            </div>

            {{-- Charts Section --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                {{-- Bar Chart --}}
                <div class="lg:col-span-2 rounded-2xl p-5"
                    style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
                    <h3 class="text-slate-800 mb-1" style="font-size: 15px; font-weight: 600;">Pergerakan Barang per Bulan</h3>
                    <p class="text-slate-400 mb-4" style="font-size: 12px;">Januari – Juni 2024</p>
                    <div style="width: 100%; height: 220px;">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>

                {{-- Pie Chart --}}
                <div class="rounded-2xl p-5"
                    style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
                    <h3 class="text-slate-800 mb-1" style="font-size: 15px; font-weight: 600;">Distribusi Kategori</h3>
                    <p class="text-slate-400 mb-2" style="font-size: 12px;">Berdasarkan jumlah barang</p>
                    <div style="width: 100%; height: 180px;">
                        <canvas id="pieChart"></canvas>
                    </div>
                    <div class="space-y-2 mt-4">
                        <template x-for="(cat, index) in categoryData" :key="index">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-2.5 h-2.5 rounded-full" :style="`background: ${cat.color};`"></div>
                                    <span class="text-slate-600" style="font-size: 11px;" x-text="cat.name"></span>
                                </div>
                                <span class="font-semibold text-slate-800" style="font-size: 11px;"
                                    x-text="cat.value + '%'"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Report Table --}}
            <div class="rounded-2xl"
                style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
                <div class="flex items-center justify-between px-5 py-4 border-b" style="border-color: #F1F5F9;">
                    <div>
                        <h3 class="text-slate-800" style="font-size: 15px; font-weight: 600;">Preview Laporan</h3>
                        <p class="text-slate-400" style="font-size: 12px;">Periode: <span x-text="formatDate(dateFrom)"></span> – <span x-text="formatDate(dateTo)"></span></p>
                    </div>
                    <button @click="downloadReport()"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-lg transition-all hover:bg-sky-50"
                        style="border: 1px solid #BAE6FD; color: #0EA5E9; font-size: 12px;">
                        <svg class="w-[13px] h-[13px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4">
                            </path>
                        </svg>
                        Unduh
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr style="background: #F8FAFC;">
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    No</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Nama Barang</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Kategori</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Stok Awal</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Masuk</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Keluar</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Stok Akhir</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Selisih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(row, index) in reportRows" :key="index">
                                <tr class="border-t hover:bg-slate-50/50 transition-colors" style="border-color: #F8FAFC;">
                                    <td class="px-5 py-4 text-slate-400" style="font-size: 13px;" x-text="row.no"></td>
                                    <td class="px-5 py-4" style="font-size: 13px; color: #1E293B; font-weight: 500;"
                                        x-text="row.barang"></td>
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 rounded-lg"
                                            style="background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 500;"
                                            x-text="row.kategori"></span>
                                    </td>
                                    <td class="px-5 py-4 text-slate-600" style="font-size: 13px; font-weight: 500;"
                                        x-text="row.stokAwal"></td>
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 rounded-lg"
                                            style="background: rgba(16,185,129,0.1); color: #059669; font-size: 12px; font-weight: 700;">
                                            +<span x-text="row.masuk"></span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 rounded-lg"
                                            style="background: rgba(249,115,22,0.1); color: #EA580C; font-size: 12px; font-weight: 700;">
                                            -<span x-text="row.keluar"></span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-slate-800" style="font-size: 13px; font-weight: 700;"
                                        x-text="row.stokAkhir"></td>
                                    <td class="px-5 py-4">
                                        <span :style="`font-size: 12px; font-weight: 700; color: ${getSelisihColor(row.stokAkhir - row.stokAwal)};`">
                                            <span x-text="getSelisihText(row.stokAkhir - row.stokAwal)"></span>
                                        </span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>
    </div>

    {{-- Chart.js Library --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

    {{-- Alpine.js Script --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        function laporanData() {
            return {
                dateFrom: "2024-01-01",
                dateTo: "2024-06-04",
                category: "Semua",
                generated: false,
                barChart: null,
                pieChart: null,

                monthlyData: [
                    { bulan: "Jan", masuk: 320, keluar: 250 },
                    { bulan: "Feb", masuk: 280, keluar: 200 },
                    { bulan: "Mar", masuk: 450, keluar: 380 },
                    { bulan: "Apr", masuk: 390, keluar: 290 },
                    { bulan: "Mei", masuk: 520, keluar: 410 },
                    { bulan: "Jun", masuk: 480, keluar: 350 },
                ],

                categoryData: [
                    { name: "Elektronik", value: 35, color: "#0EA5E9" },
                    { name: "Aksesoris", value: 28, color: "#10B981" },
                    { name: "Alat Kantor", value: 20, color: "#8B5CF6" },
                    { name: "ATK", value: 17, color: "#F59E0B" },
                ],

                reportRows: [
                    { no: 1, barang: "Laptop Dell XPS 15", kategori: "Elektronik", masuk: 30, keluar: 27, stokAwal: 15, stokAkhir: 18 },
                    { no: 2, barang: "Mouse Logitech MX", kategori: "Aksesoris", masuk: 100, keluar: 75, stokAwal: 20, stokAkhir: 45 },
                    { no: 3, barang: "Keyboard Mechanical", kategori: "Aksesoris", masuk: 60, keluar: 40, stokAwal: 8, stokAkhir: 28 },
                    { no: 4, barang: "Monitor Samsung 27\"", kategori: "Elektronik", masuk: 25, keluar: 18, stokAwal: 5, stokAkhir: 12 },
                    { no: 5, barang: "Kertas HVS A4 80gr", kategori: "ATK", masuk: 200, keluar: 215, stokAwal: 20, stokAkhir: 5 },
                ],

                stats: [
                    { label: "Total Transaksi", value: "1,842", icon: "chart", color: "#0EA5E9", bg: "rgba(14,165,233,0.1)" },
                    { label: "Total Masuk", value: "2,440", icon: "up", color: "#10B981", bg: "rgba(16,185,129,0.1)" },
                    { label: "Total Keluar", value: "1,880", icon: "trending", color: "#F59E0B", bg: "rgba(245,158,11,0.1)" },
                    { label: "Item Aktif", value: "248", icon: "package", color: "#8B5CF6", bg: "rgba(139,92,246,0.1)" },
                ],

                /**
                 * Generate report
                 */
                generateReport() {
                    this.generated = true;
                    this.$nextTick(() => {
                        this.initCharts();
                    });
                },

                /**
                 * Initialize charts
                 */
                initCharts() {
                    // Bar Chart
                    const barCtx = document.getElementById('barChart');
                    if (barCtx && !this.barChart) {
                        this.barChart = new Chart(barCtx, {
                            type: 'bar',
                            data: {
                                labels: this.monthlyData.map(d => d.bulan),
                                datasets: [
                                    {
                                        label: 'Barang Masuk',
                                        data: this.monthlyData.map(d => d.masuk),
                                        backgroundColor: '#0EA5E9',
                                        borderRadius: 4,
                                        barGap: 4,
                                    },
                                    {
                                        label: 'Barang Keluar',
                                        data: this.monthlyData.map(d => d.keluar),
                                        backgroundColor: '#10B981',
                                        borderRadius: 4,
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: true,
                                        position: 'bottom',
                                        labels: {
                                            font: { size: 12 },
                                            padding: 12,
                                            usePointStyle: true,
                                        }
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        grid: { color: '#F1F5F9' },
                                        ticks: { font: { size: 11 }, color: '#94A3B8' }
                                    },
                                    x: {
                                        grid: { display: false },
                                        ticks: { font: { size: 11 }, color: '#94A3B8' }
                                    }
                                }
                            }
                        });
                    }

                    // Pie Chart
                    const pieCtx = document.getElementById('pieChart');
                    if (pieCtx && !this.pieChart) {
                        this.pieChart = new Chart(pieCtx, {
                            type: 'doughnut',
                            data: {
                                labels: this.categoryData.map(d => d.name),
                                datasets: [{
                                    data: this.categoryData.map(d => d.value),
                                    backgroundColor: this.categoryData.map(d => d.color),
                                    borderColor: 'white',
                                    borderWidth: 2,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: false,
                                    }
                                }
                            }
                        });
                    }
                },

                /**
                 * Format date
                 */
                formatDate(date) {
                    const options = { year: 'numeric', month: 'long', day: 'numeric' };
                    return new Date(date).toLocaleDateString('id-ID', options);
                },

                /**
                 * Get selisih color
                 */
                getSelisihColor(selisih) {
                    return selisih >= 0 ? '#059669' : '#DC2626';
                },

                /**
                 * Get selisih text
                 */
                getSelisihText(selisih) {
                    return selisih >= 0 ? '+' + selisih : selisih;
                },

                /**
                 * Export PDF
                 */
                exportPDF() {
                    alert('Export PDF: ' + this.formatDate(this.dateFrom) + ' - ' + this.formatDate(this.dateTo));
                    console.log('Exporting PDF...');
                },

                /**
                 * Export Excel
                 */
                exportExcel() {
                    alert('Export Excel: ' + this.formatDate(this.dateFrom) + ' - ' + this.formatDate(this.dateTo));
                    console.log('Exporting Excel...');
                },

                /**
                 * Download report
                 */
                downloadReport() {
                    alert('Download Report: ' + this.formatDate(this.dateFrom) + ' - ' + this.formatDate(this.dateTo));
                    console.log('Downloading report...');
                }
            }
        }
    </script>
@endsection