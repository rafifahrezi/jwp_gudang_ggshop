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
                @forelse ($categories as $category)
                    @php
                        $jumlahBarang = $category->barangs_count;
                        $totalStok = $category->barangs_sum_stock ?? 0;
                        $colors = ['#0EA5E9', '#10B981', '#8B5CF6', '#F59E0B', '#EF4444'];
                        $warna = $colors[$loop->index % count($colors)];
                    @endphp
                    <tr class="border-t hover:bg-slate-50/50 transition-colors" style="border-color: #F8FAFC;">
                        <td class="px-5 py-4 text-slate-400" style="font-size: 13px;">{{ $loop->iteration }}</td>

                        {{-- Nama Kategori dengan Icon --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                                    style="background: {{ $warna }}15;">
                                    <svg class="w-[14px] h-[14px]" style="color: {{ $warna }};" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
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

                        {{-- Jumlah Barang --}}
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-lg text-white"
                                style="background: {{ $warna }}; font-size: 12px; font-weight: 700;">
                                {{ $jumlahBarang }} barang
                            </span>
                        </td>

                        {{-- Total Stok --}}
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-lg text-white"
                                style="background: {{ $warna }}; font-size: 12px; font-weight: 700;">
                                {{ $totalStok }} unit
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                <button @click="openEditKategori({
                                    id: {{ $category->id }},
                                    name: '{{ addslashes($category->name) }}',
                                    description: '{{ addslashes($category->description ?? '') }}',
                                    barangs_count: {{ $jumlahBarang }},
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
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400" style="font-size: 13px;">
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