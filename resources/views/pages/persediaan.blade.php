{{-- resources/views/pages/persediaan.blade.php --}}
@extends('layouts.app')

@section('title', 'Persediaan Barang')

@section('content')
    <div class="space-y-6" x-data="persediaanData()" x-init="init()">

        {{-- Header --}}
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-slate-800 text-[22px] font-bold">
                    Persediaan Barang
                </h2>

                <p class="text-slate-500 text-sm">
                    Monitoring stok dan data persediaan barang secara realtime
                </p>
            </div>
        </div>

        {{-- Filters Card --}}
        <div class="rounded-2xl p-5"
            style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
            <div class="flex flex-wrap items-center gap-3">
                {{-- Search --}}
                <div class="relative flex-1 min-w-48">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-[15px] h-[15px] text-slate-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" placeholder="Cari kode atau nama barang..." x-model="search"
                        @input.debounce.500ms="fetchBarangs()"
                        class="w-full pl-9 pr-4 py-2.5 rounded-xl outline-none transition-all"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                        @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                </div>

                {{-- Category Filter --}}
                <div class="relative min-w-[220px]">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-[15px] h-[15px] text-slate-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                        </path>
                    </svg>
                    <select x-model="selectedCategory" @change="fetchBarangs()"
                        class="w-full pl-9 pr-10 py-2.5 rounded-xl outline-none transition-all appearance-none"
                        style="
            background:
                #F8FAFC
                url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%2364748B%22 stroke-width=%222%22><path d=%22M6 9l6 6 6-6%22/></svg>')
                no-repeat right 10px center;
            background-size: 18px;
            border: 1px solid #E2E8F0;
            font-size: 13px;
            color: #1E293B;
        "
                        @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'">
                        <option value="">
                            Semua Kategori
                        </option>
                        <template x-for="category in categories" :key="category.id">
                            <option :value="category.id" x-text="`${category.nama} (${category.jumlah})`">
                            </option>
                        </template>
                    </select>
                </div>
            </div>

            {{-- Stats Row --}}
            <div class="flex items-center gap-4 mt-4 pt-4 border-t" style="border-color: #F1F5F9;">
                <span class="text-slate-500 text-[12px]">
                    Total:
                    <span class="font-semibold text-slate-800" x-text="`${barangs.length} barang`">
                    </span>
                </span>
                <span class="text-slate-300">|</span>
                <template x-for="item in stockStats" :key="item.label">
                    <div class="flex items-center gap-4">
                        <span class="text-slate-500 text-[12px]">
                            <span x-text="item.label"></span>:
                            <span class="font-semibold" :style="`color:${item.color}`" x-text="item.total">
                            </span>
                        </span>
                        <span class="text-slate-300">|</span>
                    </div>
                </template>
            </div>
        </div>

        {{-- Table --}}
        <div class="rounded-3xl overflow-hidden bg-white border border-slate-200">

            {{-- Header --}}
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-slate-800 font-semibold text-[15px]">
                    Data Persediaan Barang
                </h3>

                <p class="text-slate-400 text-xs">
                    Menampilkan seluruh data stok barang
                </p>
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr style="background: #F8FAFC;">

                            <th class="px-4 py-3 text-left text-[11px] text-slate-400">
                                Kode
                            </th>

                            <th class="px-4 py-3 text-left text-[11px] text-slate-400">
                                Barang
                            </th>

                            <th class="px-4 py-3 text-left text-[11px] text-slate-400">
                                Kategori
                            </th>

                            <th class="px-4 py-3 text-left text-[11px] text-slate-400">
                                Brand
                            </th>

                            <th class="px-4 py-3 text-left text-[11px] text-slate-400">
                                Stock
                            </th>

                            <th class="px-4 py-3 text-left text-[11px] text-slate-400">
                                Harga
                            </th>

                            <th class="px-4 py-3 text-left text-[11px] text-slate-400">
                                Status
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        <template x-for="barang in paginatedBarangs" :key="barang.id">
                            <tr class="border-t border-slate-100 hover:bg-slate-50 transition-all">
                                <td class="px-4 py-4 text-[12px] font-semibold text-sky-600" x-text="barang.code">
                                </td>
                                <td class="px-4 py-4">
                                    <div>
                                        <h4 class="text-slate-800 text-sm font-semibold" x-text="barang.name">
                                        </h4>
                                        <p class="text-slate-400 text-xs" x-text="barang.supplier_name || '-'">
                                        </p>
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-sm text-slate-600" x-text="barang.category_name">
                                </td>

                                <td class="px-4 py-4 text-sm text-slate-600" x-text="barang.brand || '-'">
                                </td>

                                <td class="px-4 py-4">
                                    <span class="px-3 py-1 rounded-xl text-xs font-bold"
                                        :style="`
                                                                                                                                                                           background:${getStatusColor(barang.stock_label).bg};
                                                                                                                        color:${getStatusColor(barang.stock_label).color};
                                                                                                                        `">

                                        <span x-text="barang.stock"></span> pcs
                                    </span>
                                </td>

                                <td class="px-4 py-4 text-sm font-semibold text-slate-700"
                                    x-text="'Rp ' + formatPrice(barang.price)">
                                </td>

                                <td class="px-4 py-4">
                                    <span class="px-3 py-1 rounded-xl text-xs font-semibold"
                                        :style="`
                                                                                                                                                                                                                                                                                                                                                                                                                                                                    background:${getStatusColor(barang.stock_label).bg};
                                                                                                                                                                                                                                                                                                                                                                                                                                                                    color:${getStatusColor(barang.stock_label).color};
                                                                                                                                                                                                                                                                                                                                                                                                                                                                `"
                                        x-text="barang.stock_label">
                                    </span>
                                </td>
                            </tr>
                        </template>

                    </tbody>
                </table>

                {{-- Empty --}}
                <template x-if="barangs.length === 0">
                    <div class="py-10 text-center">
                        <p class="text-slate-400 text-sm">
                            Data barang tidak ditemukan
                        </p>
                    </div>
                </template>
            </div>

            {{-- Pagination --}}
            <template x-if="barangs.length > 0">
                <div class="flex items-center justify-between px-5 py-4 border-t border-slate-100">
                    <p class="text-xs text-slate-400">
                        Halaman
                        <span x-text="page"></span>
                        dari
                        <span x-text="totalPages"></span>
                    </p>
                    <div class="flex items-center gap-2">
                        <button @click="page = Math.max(1, page - 1)" :disabled="page === 1"
                            class="w-8 h-8 rounded-xl border border-slate-200 flex items-center justify-center">
                            ‹
                        </button>
                        <button @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages"
                            class="w-8 h-8 rounded-xl border border-slate-200 flex items-center justify-center">

                            ›
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- AlpineJS --}}
    <script>
        function persediaanData() {
            return {
                categories: [],
                barangs: [],
                selectedCategory: '',
                stockStatus: '',
                search: '',
                page: 1,
                perPage: 8,
                status: {
                    total_barang: 0,
                    total_stock: 0,
                    low_stock: 0,
                    out_of_stock: 0,
                    total_nilai_persediaan: 0,
                },

                init() {
                    this.fetchCategories();
                    this.fetchBarangs();
                    this.fetchStatus();
                },

                /**
                 * Fetch categories
                 */
                async fetchCategories() {

                    try {

                        const response = await fetch('/api/categories');

                        this.categories = await response.json();

                    } catch (error) {

                        console.error(error);
                    }
                },

                /**
                 * Fetch barangs
                 */
                async fetchBarangs() {
                    try {
                        const params = new URLSearchParams();
                        if (this.selectedCategory) {
                            params.append('category_id', this.selectedCategory);
                        }
                        if (this.search) {
                            params.append('search', this.search);
                        }
                        if (this.stockStatus) {
                            params.append('stock_status', this.stockStatus);
                        }
                        const response = await fetch(
                            `/api/barangs?${params.toString()}`
                        );
                        this.barangs = await response.json();
                        this.page = 1;
                    } catch (error) {
                        console.error(error);
                    }
                },

                /**
                 * Fetch status
                 */
                async fetchStatus() {
                    try {
                        const response = await fetch('/api/persediaan/status');
                        const result = await response.json();
                        if (result.success) {
                            this.status = result.data;
                        }
                    } catch (error) {
                        console.error(error);
                    }
                },

                /**
                 * Get status color
                 */
                getStatusColor(status) {
                    const colors = {
                        'Tersedia': {
                            bg: 'rgba(16,185,129,0.12)',
                            color: '#059669'
                        },
                        'Menipis': {
                            bg: 'rgba(245,158,11,0.12)',
                            color: '#D97706'
                        },
                        'Habis': {
                            bg: 'rgba(239,68,68,0.12)',
                            color: '#DC2626'
                        }
                    };
                    return colors[status] || {
                        bg: 'rgba(148,163,184,0.12)',
                        color: '#64748B'
                    };
                },
                get stockStats() {
                    return [{
                            label: 'Tersedia',
                            total: this.getStatusCount('Tersedia'),
                            color: '#059669'
                        },
                        {
                            label: 'Menipis',
                            total: this.getStatusCount('Menipis'),
                            color: '#D97706'
                        },
                        {
                            label: 'Habis',
                            total: this.getStatusCount('Habis'),
                            color: '#DC2626'
                        }
                    ];
                },
                /**
                 * Count status
                 */
                getStatusCount(status) {
                    return this.barangs.filter(
                        barang => barang.stock_label === status
                    ).length;
                },

                /**
                 * Refresh all data
                 */
                refreshAll() {
                    this.fetchCategories();
                    this.fetchBarangs();
                    this.fetchStatus();
                },

                /**
                 * Pagination
                 */
                get paginatedBarangs() {
                    const start = (this.page - 1) * this.perPage;
                    const end = start + this.perPage;
                    return this.barangs.slice(start, end);
                },

                get totalPages() {
                    return Math.ceil(this.barangs.length / this.perPage);
                },


                /**
                 * Format price
                 */
                formatPrice(value) {
                    return new Intl.NumberFormat('id-ID')
                        .format(value || 0);
                }
            }
        }
    </script>
@endsection
