@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div x-data="laporanData()" x-init="init()" class="space-y-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-slate-800 text-2xl font-bold">
                    Laporan Inventori
                </h1>

                <p class="text-slate-500 text-sm mt-1">
                    Analisis transaksi barang masuk & keluar
                </p>
            </div>
        </div>

        {{-- Filter --}}
        <div class="rounded-2xl p-5"
            style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
            <h3 class="text-slate-700 mb-4" style="font-size: 14px; font-weight: 600;">Filter Laporan</h3>
            <div class="flex flex-wrap items-end gap-4">
                {{-- Dari Tanggal --}}
                <div>
                    <label class="block text-slate-600 mb-1.5" style="font-size: 12px; font-weight: 500;">Dari
                        Tanggal</label>
                    <input type="date" x-model="dateFrom" class="px-4 py-2.5 rounded-xl outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                        @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                </div>

                {{-- Sampai Tanggal --}}
                <div>
                    <label class="block text-slate-600 mb-1.5" style="font-size: 12px; font-weight: 500;">Sampai
                        Tanggal</label>
                    <input type="date" x-model="dateTo" class="px-4 py-2.5 rounded-xl outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                        @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-slate-600 mb-1.5" style="font-size: 12px; font-weight: 500;">Kategori</label>
                    <select x-model="category" class="px-4 py-2.5 rounded-xl outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                        @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'">
                        <option value="all">Semua</option>
                        <template x-for="cat in categories" :key="cat.id">
                            <option :value="cat.id" x-text="cat.name"></option>
                        </template>
                    </select>
                </div>

                {{-- Generate Button --}}
                <button @click="generateReport()" :disabled="isLoading"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-white transition-all hover:opacity-90"
                    style="background: linear-gradient(135deg, #0EA5E9, #0284C7); font-size: 13px; font-weight: 600; box-shadow: 0 4px 12px rgba(14,165,233,0.3);"
                    >
                    <svg class="w-[15px] h-[15px] transition-transform"
                        :style="`transform: ${isLoading ? 'rotate(360deg)' : 'rotate(0deg)'}`" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                    <span x-text="isLoading ? 'Loading...' : 'Generate Laporan'"></span>
                </button>

                {{-- Export Buttons --}}
                <div class="flex items-center gap-2 ml-auto">
                    {{-- Export Dropdown (Optional) --}}
                    <div class="relative group">
                        <button class="flex items-center gap-2 px-3 py-2.5 rounded-xl transition-all hover:bg-slate-100"
                            style="border: 1px solid #E2E8F0; color: #64748B; font-size: 13px; font-weight: 500;"
                            :disabled="!generated || isExporting"
                            :style="(!generated || isExporting) ? 'opacity: 0.5; cursor: not-allowed;' : ''"
                            title="Opsi Export Lainnya">
                            <svg class="w-[15px] h-[15px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                </path>
                            </svg>
                        </button>

                        {{-- Dropdown Menu --}}
                        <div
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-10">
                            <button @click="exportCSV()" :disabled="!generated || isExporting"
                                class="w-full text-left px-4 py-2.5 hover:bg-slate-50 transition-all flex items-center gap-2 border-b border-slate-100"
                                style="color: #64748B; font-size: 13px;">
                                <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                Export CSV
                            </button>
                            <button @click="printReport()" :disabled="!generated"
                                class="w-full text-left px-4 py-2.5 hover:bg-slate-50 transition-all flex items-center gap-2"
                                style="color: #64748B; font-size: 13px;">
                                <svg class="w-[14px] h-[14px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                    </path>
                                </svg>
                                Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Result --}}
        <template x-if="generated">
            <div class="space-y-6">

                {{-- Stats --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <template x-for="stat in stats" :key="stat.title">
                        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
                            <p class="text-sm text-slate-500 mb-2" x-text="stat.title"></p>
                            <h2 class="text-3xl font-bold text-slate-800" x-text="stat.value"></h2>
                        </div>
                    </template>
                </div>

                {{-- Charts Section --}}
                <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
                    <div class="mb-5">
                        <h3 class="text-lg font-semibold text-slate-800">
                            Grafik Transaksi
                        </h3>
                        <p class="text-sm text-slate-500">
                            Barang masuk dan keluar berdasarkan tanggal
                        </p>
                    </div>
                    <canvas id="laporanChart" height="100"></canvas>
                </div>

                {{-- Table --}}
                <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">

                    <div class="px-5 py-4 border-b border-slate-100">
                        <h3 class="text-slate-800 font-semibold">
                            Detail Laporan
                        </h3>
                    </div>

                    <div class="overflow-x-auto">

                        <table class="w-full">

                            <thead>
                                <tr style="background: #F8FAFC;">
                                    <th class="px-5 py-3 text-left text-[11px] text-slate-400 font-semibold uppercase">
                                        No
                                    </th>

                                    <th class="px-5 py-3 text-left text-[11px] text-slate-400 font-semibold uppercase">
                                        Nama Barang
                                    </th>

                                    <th class="px-5 py-3 text-left text-[11px] text-slate-400 font-semibold uppercase">
                                        Kategori
                                    </th>

                                    <th class="px-5 py-3 text-left text-[11px] text-slate-400 font-semibold uppercase">
                                        Stok Awal
                                    </th>

                                    <th class="px-5 py-3 text-left text-[11px] text-slate-400 font-semibold uppercase">
                                        Masuk
                                    </th>

                                    <th class="px-5 py-3 text-left text-[11px] text-slate-400 font-semibold uppercase">
                                        Keluar
                                    </th>

                                    <th class="px-5 py-3 text-left text-[11px] text-slate-400 font-semibold uppercase">
                                        Stok Akhir
                                    </th>

                                    <th class="px-5 py-3 text-left text-[11px] text-slate-400 font-semibold uppercase">
                                        Selisih
                                    </th>
                                </tr>
                            </thead>

                            <tbody>

                                <template x-for="(item,index) in reportRows">

                                    <tr class="border-t border-slate-100 hover:bg-slate-50 transition">

                                        <td class="px-5 py-4 text-sm text-slate-500" x-text="index + 1"></td>

                                        <td class="px-5 py-4 font-medium text-slate-800" x-text="item.nama_barang"></td>

                                        <td class="px-5 py-4 text-slate-600" x-text="item.kategori"></td>

                                        <td class="px-5 py-4" x-text="item.stok_awal"></td>

                                        <td class="px-5 py-4">
                                            <span
                                                class="px-3 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-sm font-semibold"
                                                x-text="'+' + item.masuk"></span>
                                        </td>

                                        <td class="px-5 py-4">
                                            <span
                                                class="px-3 py-1 rounded-lg bg-orange-50 text-orange-600 text-sm font-semibold"
                                                x-text="'-' + item.keluar"></span>
                                        </td>

                                        <td class="px-5 py-4 font-bold text-slate-800" x-text="item.stok_akhir"></td>

                                        <td class="px-5 py-4">
                                            <span class="font-semibold"
                                                :class="item.selisih >= 0 ? 'text-emerald-600' : 'text-red-500'"
                                                x-text="item.selisih"></span>
                                        </td>

                                    </tr>

                                </template>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </template>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    function laporanData() {
        return {
            // State
            dateFrom: '',
            dateTo: '',
            category: 'all',
            generated: false,
            isLoading: false,
            isExporting: false,

            // Data
            categories: [],
            stats: [],
            reportRows: [],
            chart: null,

            /**
             * Initialize
             */
            async init() {
                this.setDefaultDates()
                await this.fetchCategories()
            },

            /**
             * Set Default Dates (Today)
             */
            setDefaultDates() {
                const today = new Date().toISOString().split('T')[0]
                this.dateTo = today
                this.dateFrom = today
            },

            /**
             * Fetch Categories
             */
            async fetchCategories() {
                try {
                    const response = await fetch('/api/laporan/categories')
                    this.categories = await response.json()
                } catch (error) {
                    console.error('Error fetching categories:', error)
                }
            },

            /**
             * Generate Report
             */
            async generateReport() {
                this.isLoading = true

                try {
                    const query = new URLSearchParams({
                        date_from: this.dateFrom,
                        date_to: this.dateTo,
                        category: this.category
                    })

                    const response = await fetch(`/api/laporan/data?${query}`)
                    const result = await response.json()

                    if (!result.success) {
                        alert('Error: ' + result.message)
                        return
                    }

                    this.generated = true
                    this.reportRows = result.data.rows
                    this.stats = result.data.stats

                    this.$nextTick(() => {
                        this.renderChart(result.data.chart)
                    })
                } catch (error) {
                    console.error('Error:', error)
                    alert('Terjadi kesalahan saat generate laporan')
                } finally {
                    this.isLoading = false
                }
            },

            /**
             * Export PDF
             */
            async exportPDF() {
                await this.handleExport('/api/laporan/export-pdf', 'pdf')
            },

            /**
             * Export Excel
             */
            async exportExcel() {
                await this.handleExport('/api/laporan/export-excel', 'xlsx')
            },

            /**
             * Handle Export (PDF & Excel)
             */
            async handleExport(url, format) {
                this.isExporting = true

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.getCsrfToken()
                        },
                        body: JSON.stringify({
                            date_from: this.dateFrom,
                            date_to: this.dateTo,
                            category: this.category
                        })
                    })

                    if (!response.ok) {
                        alert(`Gagal export ${format.toUpperCase()}`)
                        return
                    }

                    const blob = await response.blob()
                    this.downloadFile(blob, `Laporan_${this.getFormattedDate()}.${format}`)
                } catch (error) {
                    console.error('Error:', error)
                    alert(`Terjadi kesalahan saat export ${format.toUpperCase()}`)
                } finally {
                    this.isExporting = false
                }
            },

            /**
             * Export CSV
             */
            async exportCSV() {
                try {
                    const headers = ['No', 'Nama Barang', 'Kategori', 'Stok Awal', 'Masuk', 'Keluar', 'Stok Akhir', 'Selisih']
                    const rows = this.reportRows.map((row, index) => [
                        index + 1,
                        row.nama_barang,
                        row.kategori,
                        row.stok_awal,
                        row.masuk,
                        row.keluar,
                        row.stok_akhir,
                        row.selisih
                    ])

                    const csv = [
                        headers.join(','),
                        ...rows.map(row => row.map(cell => `"${cell}"`).join(','))
                    ].join('\n')

                    const blob = new Blob([csv], { type: 'text/csv' })
                    this.downloadFile(blob, `Laporan_${this.getFormattedDate()}.csv`)
                } catch (error) {
                    console.error('Error:', error)
                    alert('Terjadi kesalahan saat export CSV')
                }
            },

            /**
             * Print Report
             */
            printReport() {
                try {
                    const printWindow = window.open('', '', 'height=600,width=800')
                    const html = this.getPrintHTML()
                    printWindow.document.write(html)
                    printWindow.document.close()
                    printWindow.print()
                } catch (error) {
                    console.error('Error:', error)
                    alert('Terjadi kesalahan saat print')
                }
            },

            /**
             * Render Chart
             */
            renderChart(chartData) {
                const ctx = document.getElementById('laporanChart')

                if (this.chart) {
                    this.chart.destroy()
                }

                this.chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartData.labels,
                        datasets: [
                            {
                                label: 'Barang Masuk',
                                data: chartData.masuk,
                                borderColor: '#0EA5E9',
                                backgroundColor: 'rgba(14,165,233,0.08)',
                                tension: 0.4,
                                fill: true
                            },
                            {
                                label: 'Barang Keluar',
                                data: chartData.keluar,
                                borderColor: '#F97316',
                                backgroundColor: 'rgba(249,115,22,0.08)',
                                tension: 0.4,
                                fill: true
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        }
                    }
                })
            },

            /**
             * Get Print HTML
             */
            getPrintHTML() {
                const rows = this.reportRows.map((row, index) => `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${row.nama_barang}</td>
                        <td>${row.kategori}</td>
                        <td>${row.stok_awal}</td>
                        <td>${row.masuk}</td>
                        <td>${row.keluar}</td>
                        <td>${row.stok_akhir}</td>
                        <td>${row.selisih}</td>
                    </tr>
                `).join('')

                return `
                    <html>
                        <head>
                            <title>Laporan Inventori</title>
                            <style>
                                body { font-family: Arial, sans-serif; margin: 20px; }
                                h1 { text-align: center; color: #0F172A; }
                                .info { margin: 20px 0; font-size: 14px; }
                                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                                th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                                th { background-color: #0EA5E9; color: white; font-weight: bold; }
                                tr:nth-child(even) { background-color: #f9f9f9; }
                                tr:hover { background-color: #f0f0f0; }
                            </style>
                        </head>
                        <body>
                            <h1>📊 Laporan Inventori</h1>
                            <div class="info">
                                <p><strong>Periode:</strong> ${this.dateFrom} - ${this.dateTo}</p>
                                <p><strong>Tanggal Cetak:</strong> ${new Date().toLocaleString('id-ID')}</p>
                            </div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Kategori</th>
                                        <th>Stok Awal</th>
                                        <th>Masuk</th>
                                        <th>Keluar</th>
                                        <th>Stok Akhir</th>
                                        <th>Selisih</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${rows}
                                </tbody>
                            </table>
                        </body>
                    </html>
                `
            },

            /**
             * Download File
             */
            downloadFile(blob, filename) {
                const url = window.URL.createObjectURL(blob)
                const a = document.createElement('a')
                a.href = url
                a.download = filename
                document.body.appendChild(a)
                a.click()
                window.URL.revokeObjectURL(url)
                a.remove()
            },

            /**
             * Get Formatted Date
             */
            getFormattedDate() {
                return new Date().toISOString().split('T')[0]
            },

            /**
             * Get CSRF Token
             */
            getCsrfToken() {
                return document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        }
    }
</script>
@endsection
