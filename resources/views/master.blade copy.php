@extends('layouts.app')

@section('title', 'Master Data')

@section('content')
    <div class="space-y-5" x-data="masterData()" @keydown.escape="showModal = false">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-slate-800" style="font-size: 20px; font-weight: 700;">Master Data</h2>
                <p class="text-slate-500" style="font-size: 13px;">Kelola data master sistem inventori</p>
            </div>
            <button @click="showModal = true; modalType = subPage"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-white transition-all hover:opacity-90"
                style="background: linear-gradient(135deg, #0EA5E9, #0284C7); font-size: 13px; font-weight: 600; box-shadow: 0 4px 12px rgba(14,165,233,0.3);">
                <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Data
            </button>
        </div>

        {{-- Tabs --}}
        <div class="flex gap-2">
            <template x-for="tab in tabs" :key="tab.id">
                <button @click="subPage = tab.id" class="flex items-center gap-2 px-4 py-2.5 rounded-xl transition-all"
                    :style="`
                                                                                                    background: ${subPage === tab.id ? 'linear-gradient(135deg, #0EA5E9, #0284C7)' : 'white'};
                                                                                                    color: ${subPage === tab.id ? 'white' : '#64748B'};
                                                                                                    border: ${subPage === tab.id ? '1px solid #0EA5E9' : '1px solid #E2E8F0'};
                                                                                                    font-size: 13px;
                                                                                                    font-weight: ${subPage === tab.id ? 600 : 400};
                                                                                                    box-shadow: ${subPage === tab.id ? '0 4px 12px rgba(14,165,233,0.25)' : '0 1px 4px rgba(0,0,0,0.05)'};
                                                                                                `">
                    <svg x-show="tab.icon === 'tag'" class="w-[15px] h-[15px]" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                        </path>
                    </svg>
                    <svg x-show="tab.icon === 'list'" class="w-[15px] h-[15px]" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                        </path>
                    </svg>
                    <svg x-show="tab.icon === 'users'" class="w-[15px] h-[15px]" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 8.048M12 4.354L8.646 7.708m6.708 0L15.354 7.708M9 20h6a2 2 0 002-2v-1a6 6 0 00-12 0v1a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span x-text="tab.label"></span>
                </button>
            </template>
        </div>

        {{-- Kategori Tab --}}
        <template x-if="subPage === 'kategori'">
            {{-- resources/views/pages/master/components/kategori-table.blade.php --}}
            <div class="rounded-2xl"
                style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
                <div class="px-5 py-4 border-b" style="border-color: #F1F5F9;">
                    <h3 class="text-slate-800" style="font-size: 15px; font-weight: 600;">Daftar Kategori</h3>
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
                                    Nama Kategori</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Deskripsi</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Jumlah Barang</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Total Stok</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Render dari database dengan withCount --}}
                            @forelse ($categories as $category)
                                @php
                                    // Gunakan hasil dari withCount
                                    $jumlahBarang = $category->barangs_count;
                                    $totalStok = $category->barangs_sum_stock ?? 0;
                                    // Tentukan warna berdasarkan index
                                    $colors = ['#0EA5E9', '#10B981', '#8B5CF6', '#F59E0B', '#EF4444'];
                                    $warna = $colors[$loop->index % count($colors)];
                                @endphp
                                <tr class="border-t hover:bg-slate-50/50 transition-colors" style="border-color: #F8FAFC;">
                                    <td class="px-5 py-4 text-slate-400" style="font-size: 13px;">{{ $loop->iteration }}
                                    </td>

                                    {{-- Nama Kategori dengan Icon --}}
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                                                style="background: {{ $warna }}15;">
                                                <svg class="w-[14px] h-[14px]" style="color: {{ $warna }};"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <span class="text-slate-800"
                                                style="font-size: 13px; font-weight: 600;">{{ $category->name }}</span>
                                        </div>
                                    </td>

                                    {{-- Deskripsi --}}
                                    <td class="px-5 py-4 text-slate-500" style="font-size: 12.5px;">
                                        {{ $category->description ?? '-' }}
                                    </td>

                                    {{-- Jumlah Barang (dari withCount) --}}
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 rounded-lg text-white"
                                            style="background: {{ $warna }}; font-size: 12px; font-weight: 700;">
                                            {{ $jumlahBarang }} barang
                                        </span>
                                    </td>

                                    {{-- Total Stok Barang (dari withSum) --}}
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 rounded-lg text-white"
                                            style="background: {{ $warna }}; font-size: 12px; font-weight: 700;">
                                            {{ $totalStok }} unit
                                        </span>
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <button
                                                @click="openEditKategori({
                                        id: {{ $category->id }},
                                        nama: '{{ $category->name }}',
                                        deskripsi: '{{ $category->description }}',
                                        jumlah: {{ $jumlahBarang }},
                                        warna: '{{ $warna }}'
                                    })"
                                                class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-amber-50 transition-colors"
                                                style="border: 1px solid #FDE68A;" title="Edit">
                                                <svg class="w-[13px] h-[13px] text-amber-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </button>
                                            <button @click="deleteKategori({{ $category->id }})"
                                                class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-red-50 transition-colors"
                                                style="border: 1px solid #FECACA;" title="Hapus">
                                                <svg class="w-[13px] h-[13px] text-red-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-8 text-center text-slate-400"
                                        style="font-size: 13px;">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 mb-2 opacity-30" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                                </path>
                                            </svg>
                                            Tidak ada data kategori
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        {{-- Barang  --}}
        <template   x-if="subPage === 'barang'">
            <div class="rounded-2xl"
                style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
                <div class="flex items-center justify-between px-5 py-4 border-b" style="border-color: #F1F5F9;">
                    <h3 class="text-slate-800" style="font-size: 15px; font-weight: 600;">Daftar Barang</h3>
                    {{-- Search --}}
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-[14px] h-[14px] text-slate-400"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input 
                            type="text" 
                            placeholder="Cari kode, nama, atau merk..."
                            x-model="filterBarang.search"
                            @input="debounceSearch()"
                            class="pl-8 pr-4 py-2 rounded-lg outline-none transition-all"
                            style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px; width: 250px;"
                            @focus="$el.style.border = '1px solid #0EA5E9'; $el.style.background = '#FFFFFF'"
                            @blur="$el.style.border = '1px solid #E2E8F0'; $el.style.background = '#F8FAFC'"
                        />
                        <svg x-show="filterBarang.search" 
                            @click="filterBarang.search = ''; debounceSearch()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-[14px] h-[14px] text-slate-400 cursor-pointer hover:text-slate-600"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr style="background: #F8FAFC;">
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Foto</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Kode</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Nama Barang</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Kategori</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Supplier</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Merk</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Stok</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Harga</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Render dari database --}}
                            @forelse ($barangs as $barang)
                                @php
                                    $stockStatus = $barang->getStockStatus();
                                    $stockColor = $barang->getStockStatusColor();
                                    $stockLabel = $barang->getStockStatusLabel();
                                @endphp
                                <tr class="border-t hover:bg-slate-50/50 transition-colors"
                                    style="border-color: #F8FAFC;">
                                    {{-- Foto --}}
                                    <td class="px-5 py-4">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                                            style="background: linear-gradient(135deg, #E0F2FE, #BAE6FD);">
                                            <svg class="w-[16px] h-[16px] text-sky-500" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 6h16M4 12h16M4 18h16"></path>
                                            </svg>
                                        </div>
                                    </td>

                                    {{-- Kode Barang --}}
                                    <td class="px-5 py-4" style="font-size: 12px; color: #0EA5E9; font-weight: 600;">
                                        {{ $barang->code }}
                                    </td>

                                    {{-- Nama Barang --}}
                                    <td class="px-5 py-4" style="font-size: 13px; color: #1E293B; font-weight: 500;">
                                        {{ $barang->name }}
                                    </td>

                                    {{-- Kategori --}}
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 rounded-lg"
                                            style="background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 500;">
                                            {{ $barang->category->name }}
                                        </span>
                                    </td>

                                    {{-- Supplier --}}
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 rounded-lg"
                                            style="background: #E0E7FF; color: #4F46E5; font-size: 11px; font-weight: 500;">
                                            {{ $barang->supplier?->name ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- Merk --}}
                                    <td class="px-5 py-4 text-slate-600" style="font-size: 12px;">
                                        {{ $barang->brand ?? '-' }}
                                    </td>

                                    {{-- Stok dengan Status --}}
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 rounded-lg text-white"
                                            style="background: {{ $stockColor }}; font-size: 12px; font-weight: 600;">
                                            {{ $barang->stock }}
                                            <span style="font-size: 10px; opacity: 0.8;">({{ $stockLabel }})</span>
                                        </span>
                                    </td>

                                    {{-- Harga --}}
                                    <td class="px-5 py-4" style="font-size: 12px; color: #1E293B; font-weight: 500;">
                                        Rp {{ number_format($barang->price, 0, ',', '.') }}
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            {{-- Edit Button --}}
                                            <button
                                                @click="openEditBarang({
                                            id: {{ $barang->id }},
                                            code: '{{ $barang->code }}',
                                            name: '{{ $barang->name }}',
                                            category_id: {{ $barang->category_id }},
                                            supplier_id: {{ $barang->supplier_id ?? 'null' }},
                                            brand: '{{ $barang->brand ?? '' }}',
                                            stock: {{ $barang->stock }},
                                            minimum_stock: {{ $barang->minimum_stock }},
                                            price: '{{ $barang->price }}'
                                        })"
                                                class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-amber-50 transition-colors"
                                                style="border: 1px solid #FDE68A;" title="Edit">
                                                <svg class="w-[13px] h-[13px] text-amber-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </button>

                                            {{-- Delete Button --}}
                                            <button @click="deleteBarang({{ $barang->id }})"
                                                class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-red-50 transition-colors"
                                                style="border: 1px solid #FECACA;" title="Hapus">
                                                <svg class="w-[13px] h-[13px] text-red-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-5 py-8 text-center text-slate-400"
                                        style="font-size: 13px;">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 mb-2 opacity-30" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                                </path>
                                            </svg>
                                            Tidak ada data barang
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        {{-- Pengguna Tab --}}
        <template x-if="subPage === 'pengguna'">
            <div class="rounded-2xl"
                style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
                <div class="px-5 py-4 border-b" style="border-color: #F1F5F9;">
                    <h3 class="text-slate-800" style="font-size: 15px; font-weight: 600;">Manajemen Pengguna</h3>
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
                                    Nama</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Username</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Role</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Status</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Login Terakhir</th>
                                <th class="px-5 py-3 text-left"
                                    style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(u, i) in userList" :key="i">
                                <tr class="border-t hover:bg-slate-50/50 transition-colors"
                                    style="border-color: #F8FAFC;">
                                    <td class="px-5 py-4 text-slate-400" style="font-size: 13px;" x-text="i + 1"></td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center"
                                                :style="`background: ${u.role === 'Admin' ? 'linear-gradient(135deg, #0EA5E9, #0284C7)' : 'linear-gradient(135deg, #8B5CF6, #7C3AED)'};`">
                                                <svg class="w-[13px] h-[13px] text-white" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <span class="text-slate-800" style="font-size: 13px; font-weight: 500;"
                                                x-text="u.nama"></span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-slate-500" style="font-size: 12.5px;">@<span
                                            x-text="u.username"></span></td>
                                    <td class="px-5 py-4">
                                        <span class="flex items-center gap-1.5 w-fit px-2.5 py-1 rounded-lg"
                                            :style="`
                                                                                                                                                                                                                            background: ${u.role === 'Admin' ? 'rgba(14,165,233,0.1)' : 'rgba(139,92,246,0.1)'};
                                                                                                                                                                                                                            color: ${u.role === 'Admin' ? '#0284C7' : '#7C3AED'};
                                                                                                                                                                                                                            font-size: 11px;
                                                                                                                                                                                                                            font-weight: 600;
                                                                                                                                                                                                                        `">
                                            <svg x-show="u.role === 'Admin'" class="w-[11px] h-[11px]" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <svg x-show="u.role !== 'Admin'" class="w-[11px] h-[11px]" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                </path>
                                            </svg>
                                            <span x-text="u.role"></span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="px-2.5 py-1 rounded-lg"
                                            :style="`
                                                                                                                                                                                                                            background: ${u.status === 'Aktif' ? 'rgba(16,185,129,0.1)' : 'rgba(239,68,68,0.1)'};
                                                                                                                                                                                                                            color: ${u.status === 'Aktif' ? '#059669' : '#DC2626'};
                                                                                                                                                                                                                            font-size: 11px;
                                                                                                                                                                                                                            font-weight: 600;
                                                                                                                                                                                                                        `"
                                            x-text="u.status"></span>
                                    </td>
                                    <td class="px-5 py-4 text-slate-400" style="font-size: 12px;" x-text="u.lastLogin">
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <button @click="editItem = u"
                                                class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-amber-50 transition-colors"
                                                style="border: 1px solid #FDE68A;">
                                                <svg class="w-[13px] h-[13px] text-amber-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </button>
                                            <button @click="deleteItem(u.id)"
                                                class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-red-50 transition-colors"
                                                style="border: 1px solid #FECACA;">
                                                <svg class="w-[13px] h-[13px] text-red-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        {{-- Modal --}}
        <template x-if="showModal">
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
                style="background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);">
                <div class="w-full max-w-md rounded-2xl p-6 shadow-2xl" style="background: white;">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-slate-800" style="font-size: 17px; font-weight: 700;">
                            <span x-show="subPage === 'kategori'">Tambah Kategori</span>
                            <span x-show="subPage === 'barang'">Tambah Barang</span>
                            <span x-show="subPage === 'pengguna'">Tambah Pengguna</span>
                        </h3>
                        <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition-colors"
                            style="font-size: 20px;">✕</button>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">
                                <span x-show="subPage === 'pengguna'">Nama Lengkap</span>
                                <span x-show="subPage !== 'pengguna'">Nama</span>
                            </label>
                            <input type="text" placeholder="Masukkan nama..." x-model="formData.name"
                                class="w-full px-4 py-2.5 rounded-xl outline-none"
                                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                @focus="$el.style.border = '1px solid #0EA5E9'"
                                @blur="$el.style.border = '1px solid #E2E8F0'" />
                        </div>
                        <div>
                            <label class="block text-slate-700 mb-1.5"
                                style="font-size: 13px; font-weight: 500;">Deskripsi / Keterangan</label>
                            <textarea rows="3" placeholder="Deskripsi..." x-model="formData.description"
                                class="w-full px-4 py-2.5 rounded-xl outline-none resize-none"
                                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'"></textarea>
                        </div>
                    </div>
                    <div class="flex gap-3 mt-6">
                        <button @click="showModal = false"
                            class="flex-1 py-2.5 rounded-xl hover:bg-slate-100 transition-all"
                            style="border: 1px solid #E2E8F0; font-size: 13px; color: #64748B;">
                            Batal
                        </button>
                        <button @click="saveData()"
                            class="flex-1 py-2.5 rounded-xl text-white hover:opacity-90 transition-all"
                            style="background: linear-gradient(135deg, #0EA5E9, #0284C7); font-size: 13px; font-weight: 600;">
                            Simpan
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- Alpine.js Script --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        function masterData() {
            return {
                subPage: 'kategori',
                showModal: false,
                modalType: 'kategori',
                searchBarang: '',
                editItem: null,
                formData: {
                    name: '',
                    description: ''
                },

                tabs: [{
                        id: 'kategori',
                        label: 'Kategori Data',
                        icon: 'tag'
                    },
                    {
                        id: 'barang',
                        label: 'Daftar Barang',
                        icon: 'list'
                    },
                    {
                        id: 'pengguna',
                        label: 'Manajemen Pengguna',
                        icon: 'users'
                    },
                ],

                kategoris: [{
                        id: 1,
                        nama: 'Elektronik',
                        deskripsi: 'Perangkat elektronik dan gadget',
                        jumlah: 45,
                        warna: '#0EA5E9'
                    },
                    {
                        id: 2,
                        nama: 'Aksesoris',
                        deskripsi: 'Aksesoris komputer dan perangkat',
                        jumlah: 78,
                        warna: '#10B981'
                    },
                    {
                        id: 3,
                        nama: 'Alat Kantor',
                        deskripsi: 'Peralatan kebutuhan kantor',
                        jumlah: 32,
                        warna: '#8B5CF6'
                    },
                    {
                        id: 4,
                        nama: 'ATK',
                        deskripsi: 'Alat tulis dan kertas',
                        jumlah: 156,
                        warna: '#F59E0B'
                    },
                    {
                        id: 5,
                        nama: 'Furniture',
                        deskripsi: 'Perabot dan furniture kantor',
                        jumlah: 20,
                        warna: '#EF4444'
                    },
                ],

                barangList: [{
                        kode: 'BRG-001',
                        nama: 'Laptop Dell XPS 15',
                        kategori: 'Elektronik',
                        stok: 3,
                        satuan: 'Unit',
                        harga: 'Rp 15.000.000'
                    },
                    {
                        kode: 'BRG-002',
                        nama: 'Mouse Logitech MX',
                        kategori: 'Aksesoris',
                        stok: 45,
                        satuan: 'Unit',
                        harga: 'Rp 750.000'
                    },
                    {
                        kode: 'BRG-003',
                        nama: 'Keyboard Mechanical',
                        kategori: 'Aksesoris',
                        stok: 28,
                        satuan: 'Unit',
                        harga: 'Rp 900.000'
                    },
                    {
                        kode: 'BRG-004',
                        nama: 'Monitor Samsung 27"',
                        kategori: 'Elektronik',
                        stok: 12,
                        satuan: 'Unit',
                        harga: 'Rp 6.500.000'
                    },
                    {
                        kode: 'BRG-005',
                        nama: 'Kertas HVS A4 80gr',
                        kategori: 'ATK',
                        stok: 5,
                        satuan: 'Rim',
                        harga: 'Rp 55.000'
                    },
                    {
                        kode: 'BRG-006',
                        nama: 'Toner HP LaserJet',
                        kategori: 'Alat Kantor',
                        stok: 18,
                        satuan: 'Pcs',
                        harga: 'Rp 350.000'
                    },
                ],

                userList: [{
                        id: 1,
                        nama: 'Ahmad Fauzi',
                        username: 'admin',
                        role: 'Admin',
                        status: 'Aktif',
                        lastLogin: '04 Jun 2024'
                    },
                    {
                        id: 2,
                        nama: 'Sari Dewi',
                        username: 'sari.dewi',
                        role: 'User',
                        status: 'Aktif',
                        lastLogin: '03 Jun 2024'
                    },
                    {
                        id: 3,
                        nama: 'Budi Santoso',
                        username: 'budi.s',
                        role: 'User',
                        status: 'Aktif',
                        lastLogin: '02 Jun 2024'
                    },
                    {
                        id: 4,
                        nama: 'Rina Wulandari',
                        username: 'rina.w',
                        role: 'User',
                        status: 'Nonaktif',
                        lastLogin: '15 Mei 2024'
                    },
                    {
                        id: 5,
                        nama: 'Doni Prasetyo',
                        username: 'doni.p',
                        role: 'Admin',
                        status: 'Aktif',
                        lastLogin: '04 Jun 2024'
                    },
                ],
                /**
                 * Initialize data dari server-side
                 */
                initializeData() {
                    if (typeof initialCategories !== 'undefined' && initialCategories.length > 0) {
                        this.kategoris = initialCategories;
                    }
                    if (typeof initialBarangs !== 'undefined' && initialBarangs.length > 0) {
                        this.allBarangs = initialBarangs;
                        this.filteredBarangs = initialBarangs;
                    }
                },

                /**
                 * Debounce search function untuk menghindari terlalu banyak request
                 */
                debounceSearch() {
                    clearTimeout(this.searchTimeout);
                    this.searchTimeout = setTimeout(() => {
                        this.performSearch();
                    }, 300);
                },

                /**
                 * Perform search dengan filter
                 */
                async performSearch() {
                    this.isSearching = true;

                    try {
                        const params = new URLSearchParams();

                        if (this.filterBarang.search) {
                            params.append('search', this.filterBarang.search);
                        }
                        if (this.filterBarang.category_id) {
                            params.append('category_id', this.filterBarang.category_id);
                        }
                        if (this.filterBarang.stock_status) {
                            params.append('stock_status', this.filterBarang.stock_status);
                        }

                        const response = await fetch(`/master/api/barangs?${params.toString()}`);
                        const data = await response.json();

                        this.allBarangs = data;
                        this.filteredBarangs = data;
                    } catch (error) {
                        console.error('Error searching barangs:', error);
                        this.showNotification('error', 'Terjadi kesalahan saat mencari barang');
                    } finally {
                        this.isSearching = false;
                    }
                },
                saveData() {
                    console.log('Saving:', this.formData);
                    this.showModal = false;
                    this.formData = {
                        name: '',
                        description: ''
                    };
                },

                deleteItem(id) {
                    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                        console.log('Deleting:', id);
                    }
                }
            }
        }
    </script>
@endsection
