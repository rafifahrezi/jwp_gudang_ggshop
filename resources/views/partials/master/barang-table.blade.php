<div class="rounded-2xl"
    style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
    {{-- Header dengan Search --}}
    <div class="flex items-center justify-between px-5 py-4 border-b" style="border-color: #F1F5F9;">
        <h3 class="text-slate-800" style="font-size: 15px; font-weight: 600;">Daftar Barang</h3>
        <div class="flex items-center gap-3">
            {{-- Filter Category --}}
            <select x-model="filterCategory" @change="filterBarangs()" 
                class="px-3 py-2 rounded-lg outline-none"
                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px; color: #1E293B;">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            {{-- Search Input --}}
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-[14px] h-[14px] text-slate-400"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" placeholder="Cari kode, nama, atau merk..." x-model="searchBarang"
                    @input="filterBarangs()" class="pl-8 pr-4 py-2 rounded-lg outline-none"
                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px; width: 280px; transition: all 0.2s;"
                    @focus="$el.style.border = '1px solid #0EA5E9'; $el.style.boxShadow = '0 0 0 3px rgba(14,165,233,0.1)'"
                    @blur="$el.style.border = '1px solid #E2E8F0'; $el.style.boxShadow = 'none'" />
                {{-- Clear Button --}}
                <button x-show="searchBarang" @click="searchBarang = ''; filterBarangs()"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                    style="font-size: 16px;">
                    ✕
                </button>
            </div>
        </div>
    </div>

    {{-- Search Results Info --}}
    <template x-if="searchBarang || filterCategory">
        <div class="px-5 py-3" style="background: #F0F9FF; border-bottom: 1px solid #E0F2FE;">
            <p style="font-size: 12px; color: #0369A1;">
                <span x-text="filteredBarangs.length"></span> hasil ditemukan
                <template x-if="searchBarang">
                    untuk "<span x-text="searchBarang"></span>"
                </template>
                <template x-if="filterCategory">
                    di kategori <span x-text="getCategoryName(filterCategory)"></span>
                </template>
            </p>
        </div>
    </template>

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
                {{-- Render dari filtered data --}}
                <template x-if="filteredBarangs.length > 0">
                    <template x-for="(barang, index) in filteredBarangs" :key="index">
                        <tr class="border-t hover:bg-slate-50/50 transition-colors" style="border-color: #F8FAFC;">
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
                            <td class="px-5 py-4" style="font-size: 12px; color: #0EA5E9; font-weight: 600;"
                                x-text="barang.code"></td>
                            <td class="px-5 py-4" style="font-size: 13px; color: #1E293B; font-weight: 500;"
                                x-text="barang.name"></td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-lg"
                                    style="background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 500;"
                                    x-text="barang.category.name"></span>
                            </td>
                            <td class="px-5 py-4 text-slate-600" style="font-size: 12px;"
                                x-text="barang.brand || '-'"></td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-lg text-white"
                                    :style="`background: ${getStockColor(barang.stock, barang.minimum_stock)}; font-size: 12px; font-weight: 600;`"
                                    x-text="barang.stock"></span>
                            </td>
                            <td class="px-5 py-4" style="font-size: 12px; color: #1E293B; font-weight: 500;">
                                Rp <span x-text="formatPrice(barang.price)"></span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <button @click="openEditBarang(barang)"
                                        class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-amber-50 transition-colors"
                                        style="border: 1px solid #FDE68A;" title="Edit">
                                        <svg class="w-[13px] h-[13px] text-amber-500" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </button>
                                    <button @click="deleteBarang(barang.id)"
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
                    </template>
                </template>

                {{-- No Results --}}
                <template x-if="filteredBarangs.length === 0">
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-slate-400" style="font-size: 13px;">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 mb-2 opacity-30" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                    </path>
                                </svg>
                                <template x-if="searchBarang || filterCategory">
                                    <p>Tidak ada barang yang sesuai dengan pencarian</p>
                                </template>
                                <template x-if="!searchBarang && !filterCategory">
                                    <p>Tidak ada data barang</p>
                                </template>
                            </div>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</div>