{{-- resources/views/pages/keluar.blade.php --}}
@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')
    <div class="space-y-5" x-data="barangKeluarData()">

        {{-- Header --}}
        <div>
            <h2 class="text-slate-800" style="font-size: 20px; font-weight: 700;">
                Barang Keluar
            </h2>

            <p class="text-slate-500" style="font-size: 13px;">
                Catat transaksi pengeluaran barang ke divisi atau penerima
            </p>
        </div>

        {{-- Main Grid --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

            {{-- LEFT : FORM --}}
            <div class="xl:col-span-4 rounded-3xl p-6 h-fit">
                <div class="rounded-2xl p-6"
                    style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">

                    {{-- Form Header --}}
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                            style="background: rgba(249,115,22,0.1);">
                            <svg class="w-[16px] h-[16px]" style="color: #F97316;" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a5 5 0 00-10 0v2M5 9h14l-1 10H6L5 9z">
                                </path>
                            </svg>
                        </div>

                        <h3 class="text-slate-800" style="font-size: 15px; font-weight: 600;">
                            Form Barang Keluar
                        </h3>
                    </div>

                    {{-- Success Alert --}}
                    <template x-if="saved">
                        <div class="flex items-center gap-2 px-4 py-3 rounded-xl mb-4"
                            style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3);">
                            <div class="w-2 h-2 rounded-full" style="background: #10B981;"></div>

                            <span class="text-green-700" style="font-size: 13px; font-weight: 500;">
                                Data berhasil disimpan!
                            </span>
                        </div>
                    </template>

                    {{-- Error Alert --}}
                    <template x-if="error">
                        <div class="flex items-center gap-2 px-4 py-3 rounded-xl mb-4"
                            style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3);">
                            <div class="w-2 h-2 rounded-full" style="background: #EF4444;"></div>

                            <span class="text-red-700" style="font-size: 13px; font-weight: 500;" x-text="error">
                            </span>
                        </div>
                    </template>

                    {{-- Form --}}
                    <div class="space-y-4">

                        {{-- Tanggal Keluar --}}
                        <div>
                            <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">
                                Tanggal Keluar
                                <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-[15px] h-[15px] text-slate-400"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>

                                <input type="date" x-model="form.tanggal_keluar"
                                    class="w-full pl-9 pr-4 py-2.5 rounded-xl outline-none transition-all"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #F97316'"
                                    @blur="$el.style.border = '1px solid #E2E8F0'">
                            </div>

                            <template x-if="errors.tanggal_keluar">
                                <p class="text-red-500 text-xs mt-1" x-text="errors.tanggal_keluar[0]">
                                </p>
                            </template>
                        </div>

                        {{-- Pilih Barang dengan Dropdown Detail --}}
                        <div>
                            <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Pilih
                                Barang
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select x-model="form.item_id" @change="selectBarang()"
                                    class="w-full px-4 py-2.5 rounded-xl outline-none transition-all appearance-none"
                                    style="background: #F8FAFC url('data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%2364748B%22 stroke-width=%222%22><path d=%22M6 9l6 6 6-6%22/></svg>') no-repeat right 8px center; background-size: 20px; padding-right: 32px; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'"
                                    @blur="$el.style.border = '1px solid #E2E8F0'">
                                    <option value="">-- Pilih Barang --</option>
                                    <template x-for="barang in barangs" :key="barang.id">
                                        <option :value="barang.id"
                                            x-text="`${barang.code} • ${barang.name} • Stock: ${barang.stock}`">
                                        </option>
                                    </template>
                                </select>
                            </div>
                            <template x-if="errors.item_id">
                                <p class="text-red-500 text-xs mt-1" x-text="errors.item_id[0]"></p>
                            </template>
                        </div>

                        {{-- Detail Barang yang Dipilih --}}
                        <template x-if="selectedBarang">
                            <div class="p-4 rounded-2xl"
                                style="background: rgba(14,165,233,0.05);
               borzder: 1px solid rgba(14,165,233,0.15);">

                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h4 class="text-slate-800 font-semibold" style="font-size: 14px;"
                                            x-text="selectedBarang.name">
                                        </h4>

                                        <p class="text-slate-500" style="font-size: 11px;"
                                            x-text="'Kode: ' + selectedBarang.code">
                                        </p>
                                    </div>

                                    <span class="px-2.5 py-1 rounded-lg text-white text-xs font-bold"
                                        :style="`background: ${getStockColor(
                                                                                                                                                                                    selectedBarang.stock,
                                                                                                                                                                                    selectedBarang.minimum_stock
                                                                                                                                                                                )}`"
                                        x-text="selectedBarang.stock + ' pcs'">
                                    </span>
                                </div>

                                <div class="space-y-2">
                                    <div class="flex justify-between">
                                        <span class="text-slate-500 text-xs">Kategori</span>
                                        <span class="text-slate-700 text-xs font-medium"
                                            x-text="selectedBarang.category_name">
                                        </span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span class="text-slate-500 text-xs">Harga</span>
                                        <span class="text-slate-700 text-xs font-semibold"
                                            x-text="'Rp ' + formatPrice(selectedBarang.price)">
                                        </span>
                                    </div>

                                    <template x-if="selectedBarang.brand">
                                        <div class="flex justify-between">
                                            <span class="text-slate-500 text-xs">Brand</span>
                                            <span class="text-slate-700 text-xs" x-text="selectedBarang.brand">
                                            </span>
                                        </div>
                                    </template>

                                    <div class="flex justify-between">
                                        <span class="text-slate-500 text-xs">Minimum Stock</span>
                                        <span class="text-slate-700 text-xs"
                                            x-text="selectedBarang.minimum_stock + ' pcs'">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{-- Qty --}}
                        <div>
                            <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">
                                Jumlah (Qty)
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="number" x-model.number="form.quantity" min="1"
                                placeholder="Masukkan jumlah barang"
                                class="w-full px-4 py-2.5 rounded-xl outline-none transition-all"
                                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                @focus="$el.style.border = '1px solid #F97316'"
                                @blur="$el.style.border = '1px solid #E2E8F0'">

                            <template x-if="errors.quantity">
                                <p class="text-red-500 text-xs mt-1" x-text="errors.quantity[0]">
                                </p>
                            </template>
                        </div>

                        {{-- Penerima --}}
                        <div>
                            <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">
                                Tujuan / Penerima
                                <span class="text-red-500">*</span>
                            </label>

                            <input type="text" x-model="form.penerima" placeholder="Masukkan nama penerima / divisi"
                                class="w-full px-4 py-2.5 rounded-xl outline-none transition-all"
                                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                @focus="$el.style.border = '1px solid #F97316'"
                                @blur="$el.style.border = '1px solid #E2E8F0'">

                            <template x-if="errors.penerima">
                                <p class="text-red-500 text-xs mt-1" x-text="errors.penerima[0]">
                                </p>
                            </template>
                        </div>

                        {{-- Total Nilai --}}
                        <template x-if="selectedBarang && form.quantity">
                            <div class="p-3 rounded-xl"
                                style="background: rgba(249,115,22,0.05);
                                       border: 1px solid rgba(249,115,22,0.2);">

                                <div class="flex items-center justify-between">
                                    <span class="text-slate-600 font-semibold" style="font-size: 13px;">
                                        Total Nilai:
                                    </span>

                                    <span class="text-slate-800 font-bold" style="font-size: 14px; color: #F97316;"
                                        x-text="'Rp ' + formatPrice(selectedBarang.price * form.quantity)">
                                    </span>
                                </div>
                            </div>
                        </template>

                        {{-- Note --}}
                        <div>
                            <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">
                                Catatan (Opsional)
                            </label>

                            <textarea x-model="form.note" rows="3" placeholder="Catatan pengeluaran barang..."
                                class="w-full px-4 py-2.5 rounded-xl outline-none transition-all resize-none"
                                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                @focus="$el.style.border = '1px solid #F97316'" @blur="$el.style.border = '1px solid #E2E8F0'"></textarea>
                        </div>

                        {{-- Submit Button --}}
                        <button type="button" @click="handleSave()" :disabled="isLoading || !form.item_id"
                            class="w-full flex items-center justify-center gap-2 py-3 rounded-xl text-white font-semibold transition-all duration-200"
                            :style="(isLoading || !form.item_id) ?
                            'background:#CBD5E1; cursor:not-allowed;' :
                            'background: linear-gradient(135deg, #F97316, #EA580C); box-shadow: 0 4px 12px rgba(249,115,22,0.25);'">

                            {{-- Loading Spinner --}}
                            <template x-if="isLoading">
                                <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4">
                                    </circle>

                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                    </path>
                                </svg>
                            </template>

                            {{-- Icon Default --}}
                            <template x-if="!isLoading">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7">
                                    </path>
                                </svg>
                            </template>

                            {{-- Text --}}
                            <span
                                x-text="isLoading
            ? 'Menyimpan Data...'
            : 'Simpan Barang Keluar'">
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- RIGHT : TABLE --}}
            <div class="xl:col-span-8 rounded-3xl overflow-hidden min-h-[620px]"
                style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">

                {{-- Table Header --}}
                <div class="px-5 py-4 border-b" style="border-color: #F1F5F9;">
                    <h3 class="text-slate-800" style="font-size: 15px; font-weight: 600;">
                        Riwayat Barang Keluar
                    </h3>

                    <p class="text-slate-400" style="font-size: 12px;">
                        Data transaksi pengeluaran barang
                    </p>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full">

                        <thead>
                            <tr style="background: #F8FAFC;">
                                <th class="px-4 py-3 text-left"
                                    style="font-size: 10px; color: #94A3B8; font-weight: 600;">
                                    ID
                                </th>

                                <th class="px-4 py-3 text-left"
                                    style="font-size: 10px; color: #94A3B8; font-weight: 600;">
                                    Barang
                                </th>

                                <th class="px-4 py-3 text-left"
                                    style="font-size: 10px; color: #94A3B8; font-weight: 600;">
                                    Qty
                                </th>

                                <th class="px-4 py-3 text-left"
                                    style="font-size: 10px; color: #94A3B8; font-weight: 600;">
                                    Tanggal
                                </th>

                                <th class="px-4 py-3 text-left"
                                    style="font-size: 10px; color: #94A3B8; font-weight: 600;">
                                    Penerima
                                </th>

                                <th class="px-4 py-3 text-left"
                                    style="font-size: 10px; color: #94A3B8; font-weight: 600;">
                                    Operator
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <template x-for="(row, index) in paginatedHistory" :key="index">

                                <tr class="border-t hover:bg-slate-50/50 transition-colors"
                                    style="border-color: #F8FAFC;">

                                    <td class="px-4 py-3.5" style="font-size: 12px; color: #F97316; font-weight: 600;"
                                        x-text="row.id">
                                    </td>

                                    <td class="px-4 py-3.5" style="font-size: 12px; color: #1E293B; font-weight: 500;">
                                        <span class="block truncate" x-text="row.barang">
                                        </span>
                                    </td>

                                    <td class="px-4 py-3.5">
                                        <span class="px-2.5 py-1 rounded-lg"
                                            style="background: rgba(249,115,22,0.1); color: #EA580C; font-size: 12px; font-weight: 700;">
                                            -<span x-text="row.qty"></span>
                                        </span>
                                    </td>

                                    <td class="px-4 py-3.5 text-slate-500" style="font-size: 11px;" x-text="row.tanggal">
                                    </td>

                                    <td class="px-4 py-3.5 text-slate-600" style="font-size: 11px; font-weight: 500;"
                                        x-text="row.penerima">
                                    </td>

                                    <td class="px-4 py-3.5 text-slate-600" style="font-size: 11px; font-weight: 500;"
                                        x-text="row.operator">
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>

                    {{-- Empty State --}}
                    <template x-if="historyData.length === 0">
                        <div class="px-5 py-8 text-center">
                            <p class="text-slate-400" style="font-size: 13px;">
                                Belum ada data barang keluar
                            </p>
                        </div>
                    </template>
                </div>

                {{-- Pagination --}}
                <template x-if="historyData.length > 0">
                    <div class="flex items-center justify-between px-5 py-3 border-t" style="border-color: #F1F5F9;">

                        <p class="text-slate-400" style="font-size: 11px;">
                            <span x-text="page"></span>
                            dari
                            <span x-text="totalPages"></span>
                            halaman
                        </p>

                        <div class="flex items-center gap-1">

                            <button @click="page = Math.max(1, page - 1)" :disabled="page === 1"
                                class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-slate-100 transition-colors"
                                style="border: 1px solid #E2E8F0;"
                                :style="page === 1 ?
                                    'opacity: 0.5; cursor: not-allowed;' :
                                    ''">

                                <svg class="w-[13px] h-[13px] text-slate-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7">
                                    </path>
                                </svg>
                            </button>

                            <button @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages"
                                class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-slate-100 transition-colors"
                                style="border: 1px solid #E2E8F0;"
                                :style="page === totalPages ?
                                    'opacity: 0.5; cursor: not-allowed;' :
                                    ''">

                                <svg class="w-[13px] h-[13px] text-slate-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- AlpineJS --}}
    <script>
        function barangKeluarData() {
            return {
                form: {
                    tanggal_keluar: "",
                    item_id: "",
                    quantity: 1,
                    penerima: "",
                    note: ""
                },
                selectedBarang: null,
                saved: false,
                error: "",
                isLoading: false,
                errors: {},
                page: 1,
                perPage: 5,

                barangs: @json($barangs ?? []),
                historyData: @json($barangKeluarHistory ?? []),

                getCsrfToken() {
                    return document.querySelector('meta[name="csrf-token"]')
                        ?.getAttribute('content') || '';
                },

                init() {
                    if (this.form.item_id) {
                        this.selectBarang();
                    }
                },

                selectBarang() {
                    if (!this.form.item_id) {
                        this.selectedBarang = null;
                        return;
                    }

                    this.selectedBarang = this.barangs.find(
                        barang => barang.id == this.form.item_id
                    );
                },

                formatPrice(price) {
                    return new Intl.NumberFormat('id-ID').format(price);
                },

                getStockColor(stock, minimumStock) {
                    if (stock <= 0) return '#EF4444';
                    if (stock <= minimumStock) return '#F59E0B';
                    return '#10B981';
                },

                get paginatedHistory() {
                    const start = (this.page - 1) * this.perPage;
                    const end = start + this.perPage;
                    return this.historyData.slice(start, end);
                },

                get totalPages() {
                    return Math.ceil(this.historyData.length / this.perPage);
                },

                async handleSave() {
                    this.error = "";
                    this.errors = {};
                    if (
                        !this.form.tanggal_keluar ||
                        !this.form.item_id ||
                        !this.form.quantity ||
                        !this.form.penerima
                    ) {
                        this.error = "Mohon isi semua field yang wajib!";
                        return;
                    }
                    this.isLoading = true;
                    try {
                        const response = await fetch('/api/barang-keluar', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                            },
                            body: JSON.stringify(this.form),
                        });
                        const data = await response.json();
                        if (!response.ok) {
                            if (response.status === 422 && data.errors) {
                                this.errors = data.errors;
                                const firstError = Object.values(data.errors)[0][0];
                                this.error = firstError;
                            } else {
                                this.error = data.message ||
                                    'Gagal menyimpan barang keluar';
                            }
                            return;
                        }
                        this.saved = true;
                        setTimeout(() => {
                            window.location.reload();
                        }, 1200);
                        this.form = {
                            tanggal_keluar: "",
                            item_id: "",
                            quantity: 1,
                            penerima: "",
                            note: ""
                        };

                        this.selectedBarang = null;
                        await this.refreshData();
                    } catch (error) {
                        console.error(error);
                        this.error = 'Terjadi kesalahan koneksi';
                    } finally {
                        this.isLoading = false;
                    }
                },

                async refreshData() {
                    try {
                        const response = await fetch('/api/barang-keluar', {
                            headers: {
                                'Accept': 'application/json',
                            }
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.historyData = data.data;
                            this.page = 1;
                        }
                    } catch (error) {
                        console.error('Error refreshing data:', error);
                    }
                }
            }
        }
    </script>
@endsection
