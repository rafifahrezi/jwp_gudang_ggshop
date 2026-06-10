@extends('layouts.app')

@section('title', 'Persediaan Barang')

@section('content')
    <div class="space-y-5" x-data="persediaanBarang()">
        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-slate-800" style="font-size: 20px; font-weight: 700;">Persediaan Barang</h2>
                <p class="text-slate-500" style="font-size: 13px;">Kelola semua inventori barang gudang</p>
            </div>
            <button @click="showModal = true"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-white transition-all hover:opacity-90"
                style="background: linear-gradient(135deg, #0EA5E9, #0284C7); font-size: 13px; font-weight: 600; box-shadow: 0 4px 12px rgba(14,165,233,0.3);">
                <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Barang
            </button>
        </div>

        {{-- Filters Card --}}
        <div class="rounded-2xl p-5"
            style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
            <div class="flex flex-wrap items-center gap-3">
                {{-- Search --}}
                <div class="relative flex-1 min-w-48">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-[15px] h-[15px] text-slate-400"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" placeholder="Cari kode atau nama barang..." x-model="search"
                        @input="filterData(); page = 1"
                        class="w-full pl-9 pr-4 py-2.5 rounded-xl outline-none transition-all"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                        @focus="$el.style.border = '1px solid #0EA5E9'"
                        @blur="$el.style.border = '1px solid #E2E8F0'" />
                </div>

                {{-- Category Filter --}}
                <div class="flex items-center gap-2">
                    <svg class="w-[15px] h-[15px] text-slate-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                        </path>
                    </svg>
                    <template x-for="cat in categories" :key="cat">
                        <button @click="category = cat; filterData(); page = 1"
                            class="px-3 py-1.5 rounded-lg transition-all"
                            :style="`
                                background: ${category === cat ? '#0EA5E9' : '#F8FAFC'};
                                color: ${category === cat ? 'white' : '#64748B'};
                                border: ${category === cat ? '1px solid #0EA5E9' : '1px solid #E2E8F0'};
                                font-size: 12px;
                                font-weight: ${category === cat ? 600 : 400};
                            `"
                            x-text="cat">
                        </button>
                    </template>
                </div>

                {{-- Export Button --}}
                <button
                    class="flex items-center gap-2 px-4 py-2.5 rounded-xl transition-all hover:bg-slate-50 ml-auto"
                    style="border: 1px solid #E2E8F0; font-size: 13px; color: #64748B;">
                    <svg class="w-[15px] h-[15px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Export
                </button>
            </div>

            {{-- Stats Row --}}
            <div class="flex items-center gap-4 mt-4 pt-4 border-t" style="border-color: #F1F5F9;">
                <span class="text-slate-500" style="font-size: 12px;">
                    Total: <span class="font-semibold text-slate-800" x-text="allBarangs.length + ' barang'"></span>
                </span>
                <span class="text-slate-300">|</span>
                <span class="text-slate-500" style="font-size: 12px;">
                    Tersedia: <span class="font-semibold" style="color: #059669;" x-text="getStatusCount('Tersedia')"></span>
                </span>
                <span class="text-slate-300">|</span>
                <span class="text-slate-500" style="font-size: 12px;">
                    Menipis: <span class="font-semibold" style="color: #D97706;" x-text="getStatusCount('Menipis')"></span>
                </span>
                <span class="text-slate-300">|</span>
                <span class="text-slate-500" style="font-size: 12px;">
                    Habis: <span class="font-semibold" style="color: #DC2626;" x-text="getStatusCount('Habis')"></span>
                </span>
            </div>
        </div>

        {{-- Table --}}
        <div class="rounded-2xl overflow-hidden"
            style="background: white; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 1px solid #F1F5F9;">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr style="background: #F8FAFC;">
                            <th class="px-5 py-3.5 text-left"
                                style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                Kode Barang</th>
                            <th class="px-5 py-3.5 text-left"
                                style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                Nama Barang</th>
                            <th class="px-5 py-3.5 text-left"
                                style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                Kategori</th>
                            <th class="px-5 py-3.5 text-left"
                                style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                Stok</th>
                            <th class="px-5 py-3.5 text-left"
                                style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                Status</th>
                            <th class="px-5 py-3.5 text-left"
                                style="font-size: 11px; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in paginated" :key="index">
                            <tr class="border-t hover:bg-slate-50/50 transition-colors" style="border-color: #F8FAFC;">
                                <td class="px-5 py-4"
                                    style="font-size: 12.5px; color: #0EA5E9; font-weight: 600;"
                                    x-text="item.kode"></td>
                                <td class="px-5 py-4"
                                    style="font-size: 13px; color: #1E293B; font-weight: 500;"
                                    x-text="item.nama"></td>
                                <td class="px-5 py-4">
                                    <span class="px-2.5 py-1 rounded-lg"
                                        style="background: #F1F5F9; color: #64748B; font-size: 11px; font-weight: 500;"
                                        x-text="item.kategori"></span>
                                </td>
                                <td class="px-5 py-4"
                                    style="font-size: 13px; color: #1E293B; font-weight: 700;"
                                    x-text="item.stok"></td>
                                <td class="px-5 py-4">
                                    <span class="px-2.5 py-1 rounded-lg"
                                        :style="`background: ${getStatusColor(item.status).bg}; color: ${getStatusColor(item.status).color}; font-size: 11px; font-weight: 600;`"
                                        x-text="item.status"></span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <button @click="viewItem(item)"
                                            class="w-7 h-7 rounded-lg flex items-center justify-center hover:bg-sky-50 transition-colors"
                                            style="border: 1px solid #BAE6FD;" title="Lihat">
                                            <svg class="w-[13px] h-[13px] text-sky-500" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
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

            {{-- Pagination --}}
            <div class="flex items-center justify-between px-5 py-4 border-t" style="border-color: #F1F5F9;">
                <p class="text-slate-500" style="font-size: 12px;">
                    Menampilkan <span x-text="(page - 1) * perPage + 1"></span>–<span x-text="Math.min(page * perPage, filtered.length)"></span> dari <span x-text="filtered.length"></span> data
                </p>
                <div class="flex items-center gap-2">
                    <button @click="page = Math.max(1, page - 1)" :disabled="page === 1"
                        class="w-8 h-8 rounded-lg flex items-center justify-center transition-all hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed"
                        style="border: 1px solid #E2E8F0;">
                        <svg class="w-[15px] h-[15px] text-slate-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </button>

                    <template x-for="p in totalPages" :key="p">
                        <button @click="page = p"
                            class="w-8 h-8 rounded-lg flex items-center justify-center transition-all"
                            :style="`
                                background: ${page === p ? '#0EA5E9' : 'transparent'};
                                color: ${page === p ? 'white' : '#64748B'};
                                border: ${page === p ? '1px solid #0EA5E9' : '1px solid #E2E8F0'};
                                font-size: 12px;
                                font-weight: ${page === p ? 700 : 400};
                            `"
                            x-text="p"></button>
                    </template>

                    <button @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages"
                        class="w-8 h-8 rounded-lg flex items-center justify-center transition-all hover:bg-sky-50 disabled:opacity-40 disabled:cursor-not-allowed"
                        style="border: 1px solid #E2E8F0;">
                        <svg class="w-[15px] h-[15px] text-slate-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal Add/Edit --}}
        <template x-if="showModal">
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
                style="background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);">
                <div class="w-full max-w-lg rounded-2xl p-6 shadow-2xl" style="background: white;">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-slate-800" style="font-size: 17px; font-weight: 700;">Tambah Barang Baru</h3>
                        <button @click="showModal = false"
                            class="text-slate-400 hover:text-slate-600 transition-colors"
                            style="font-size: 20px;">✕</button>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-slate-700 mb-1.5"
                                style="font-size: 13px; font-weight: 500;">Kode Barang</label>
                            <input type="text" placeholder="e.g. BRG-011" x-model="formData.kode"
                                class="w-full px-4 py-2.5 rounded-xl outline-none transition-all"
                                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                @focus="$el.style.border = '1px solid #0EA5E9'"
                                @blur="$el.style.border = '1px solid #E2E8F0'" />
                        </div>
                        <div>
                            <label class="block text-slate-700 mb-1.5"
                                style="font-size: 13px; font-weight: 500;">Nama Barang</label>
                            <input type="text" placeholder="Nama lengkap barang" x-model="formData.nama"
                                class="w-full px-4 py-2.5 rounded-xl outline-none transition-all"
                                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                @focus="$el.style.border = '1px solid #0EA5E9'"
                                @blur="$el.style.border = '1px solid #E2E8F0'" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 mb-1.5"
                                    style="font-size: 13px; font-weight: 500;">Kategori</label>
                                <select x-model="formData.kategori"
                                    class="w-full px-4 py-2.5 rounded-xl outline-none transition-all"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;">
                                    <template x-for="cat in categories.filter(c => c !== 'Semua')" :key="cat">
                                        <option :value="cat" x-text="cat"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="block text-slate-700 mb-1.5"
                                    style="font-size: 13px; font-weight: 500;">Stok Awal</label>
                                <input type="number" placeholder="0" x-model="formData.stok"
                                    class="w-full px-4 py-2.5 rounded-xl outline-none transition-all"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'"
                                    @blur="$el.style.border = '1px solid #E2E8F0'" />
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3 mt-6">
                        <button @click="showModal = false"
                            class="flex-1 py-2.5 rounded-xl transition-all hover:bg-slate-100"
                            style="border: 1px solid #E2E8F0; font-size: 13px; color: #64748B;">
                            Batal
                        </button>
                        <button @click="saveBarang()"
                            class="flex-1 py-2.5 rounded-xl text-white transition-all hover:opacity-90"
                            style="background: linear-gradient(135deg, #0EA5E9, #0284C7); font-size: 13px; font-weight: 600;">
                            Simpan Barang
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- Alpine.js Script --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        function persediaanBarang() {
            return {
                allBarangs: [
                    { kode: "BRG-001", nama: "Laptop Dell XPS 15", kategori: "Elektronik", stok: 3, lokasi: "Rak A1", status: "Menipis" },
                    { kode: "BRG-002", nama: "Mouse Logitech MX Master", kategori: "Aksesoris", stok: 45, lokasi: "Rak B2", status: "Tersedia" },
                    { kode: "BRG-003", nama: "Keyboard Mechanical Corsair", kategori: "Aksesoris", stok: 28, lokasi: "Rak B3", status: "Tersedia" },
                    { kode: "BRG-004", nama: "Monitor Samsung 27\" 4K", kategori: "Elektronik", stok: 12, lokasi: "Rak A3", status: "Tersedia" },
                    { kode: "BRG-008", nama: "Headset Sony WH-1000", kategori: "Elektronik", stok: 7, lokasi: "Rak A4", status: "Tersedia" },
                    { kode: "BRG-009", nama: "Webcam Logitech C920", kategori: "Elektronik", stok: 2, lokasi: "Rak A2", status: "Menipis" },
                ],
                categories: ["Semua", "Elektronik", "Aksesoris", "Alat Kantor", "ATK"],
                filtered: [],
                paginated: [],
                search: "",
                category: "Semua",
                page: 1,
                perPage: 8,
                showModal: false,
                formData: {
                    kode: "",
                    nama: "",
                    kategori: "",
                    stok: "",
                    lokasi: ""
                },

                init() {
                    this.filterData();
                },

                /**
                 * Filter data berdasarkan search dan category
                 */
                filterData() {
                    this.filtered = this.allBarangs.filter(item => {
                        const matchSearch = item.nama.toLowerCase().includes(this.search.toLowerCase()) ||
                            item.kode.toLowerCase().includes(this.search.toLowerCase());
                        const matchCategory = this.category === "Semua" || item.kategori === this.category;
                        return matchSearch && matchCategory;
                    });

                    this.updatePagination();
                },

                /**
                 * Update pagination
                 */
                updatePagination() {
                    const start = (this.page - 1) * this.perPage;
                    const end = start + this.perPage;
                    this.paginated = this.filtered.slice(start, end);
                },

                /**
                 * Get total pages
                 */
                get totalPages() {
                    return Math.ceil(this.filtered.length / this.perPage);
                },

                /**
                 * Get status color
                 */
                getStatusColor(status) {
                    if (status === "Tersedia") return { bg: "rgba(16,185,129,0.1)", color: "#059669" };
                    if (status === "Menipis") return { bg: "rgba(245,158,11,0.1)", color: "#D97706" };
                    return { bg: "rgba(239,68,68,0.1)", color: "#DC2626" };
                },

                /**
                 * Get status count
                 */
                getStatusCount(status) {
                    return this.allBarangs.filter(item => item.status === status).length;
                },

                /**
                 * View item
                 */
                viewItem(item) {
                    console.log("View item:", item);
                    alert(`Lihat detail barang: ${item.nama}`);
                },

                /**
                 * Edit item
                 */
                editItem(item) {
                    this.formData = { ...item };
                    this.showModal = true;
                },

                /**
                 * Delete item
                 */
                deleteItem(kode) {
                    if (confirm("Apakah Anda yakin ingin menghapus barang ini?")) {
                        this.allBarangs = this.allBarangs.filter(item => item.kode !== kode);
                        this.filterData();
                        console.log("Barang dihapus:", kode);
                    }
                },

                /**
                 * Save barang
                 */
                saveBarang() {
                    if (!this.formData.kode || !this.formData.nama) {
                        alert("Kode dan nama barang harus diisi!");
                        return;
                    }

                    // Tentukan status berdasarkan stok
                    let status = "Tersedia";
                    if (this.formData.stok === 0 || this.formData.stok === "0") {
                        status = "Habis";
                    } else if (this.formData.stok <= 5) {
                        status = "Menipis";
                    }

                    const newBarang = {
                        kode: this.formData.kode,
                        nama: this.formData.nama,
                        kategori: this.formData.kategori || this.categories[1],
                        stok: parseInt(this.formData.stok) || 0,
                        lokasi: this.formData.lokasi,
                        status: status
                    };

                    this.allBarangs.push(newBarang);
                    this.filterData();
                    this.showModal = false;
                    this.formData = { kode: "", nama: "", kategori: "", stok: "", lokasi: "" };
                    console.log("Barang baru ditambahkan:", newBarang);
                }
            }
        }
    </script>
@endsection