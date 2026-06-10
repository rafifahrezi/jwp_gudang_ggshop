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
            {{-- Tombol Tambah Data - Intelligent berdasarkan Tab Aktif --}}
            
                <button @click="openAddModal()"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-white transition-all hover:opacity-90"
                    style="background: linear-gradient(135deg, #0EA5E9, #0284C7); font-size: 13px; font-weight: 600; box-shadow: 0 4px 12px rgba(14,165,233,0.3);">
                    <svg class="w-[16px] h-[16px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span x-text="getAddButtonLabel()"></span>
                
            </template>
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
            @include('partials.master.kategori-table')
        </template>

        {{-- Barang Tab --}}
        <template x-if="subPage === 'barang'">
            @include('partials.master.barang-table')
        </template>

        {{-- Pengguna Tab --}}
        <template x-if="subPage === 'pengguna'">
            @include('partials.master.pengguna-table')
        </template>

        {{-- Modal Kategori --}}
        @include('partials.master.modal-kategori')

        {{-- Modal Barang --}}
        @include('partials.master.modal-barang')
        {{-- Modal Pengguna (Owner Only) --}}
        @if (auth()->user()->role === 'owner')
            @include('partials.master.modal-pengguna')
        @endif

        {{-- Toast Notifications --}}
        <div id="toast-container" class="fixed bottom-4 right-4 space-y-2 z-50"></div>
    </div>

    {{-- Alpine.js Script --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        function masterData() {
            return {
                // Ambil role dari Laravel Auth
                userRole: '{{ auth()->user()->role }}',
                subPage: 'kategori',
                showModal: false,
                modalType: 'kategori', // 'kategori' atau 'barang'
                isLoading: false,
                isEditMode: false,
                searchBarang: '',
                filterCategory: '',
                filteredBarangs: [],
                editItem: null,

                formData: {
                    // Kategori
                    name: '',
                    description: '',
                    // Barang
                    code: '',
                    category_id: '',
                    brand: '',
                    price: '',
                    stock: '',
                    minimum_stock: '',
                    // Pengguna (Tambahan untuk Pengguna)
                    username: '',
                    email: '',
                    password: '',
                    password_confirmation: '',
                    role: 'admin',
                },

                errors: {},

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

                // Data dari server (di-render pertama kali oleh Blade)
                allBarangs: @json($barangs ?? []),
                categories: @json($categories ?? []),
                allUsers: @json($users ?? []),

                init() {
                    this.filteredBarangs = this.allBarangs;
                    this.setupMutationObserver();
                },

                /**
                 * Helper untuk mendapatkan CSRF token dengan AMAN
                 * Mencegah error "Cannot read properties of null"
                 */
                getCsrfToken() {
                    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                },

                setupMutationObserver() {
                    // Implementasi update data setelah CRUD operations
                },

                getAddButtonLabel() {
                    const labels = {
                        'kategori': 'Tambah Kategori',
                        'barang': 'Tambah Barang',
                        'pengguna': 'Tambah Pengguna',
                    };
                    return labels[this.subPage] || 'Tambah Data';
                },

                /**
                 * Fetch auto-generated code dari server saat kategori dipilih
                 */
                async generateKodeBarang() {
                    // Jangan generate jika form dalam mode edit atau kategori dikosongkan
                    if (this.isEditMode || !this.formData.category_id) {
                        if (!this.isEditMode) this.formData.code = ''; // Kosongkan jika kategori batal dipilih
                        return;
                    }

                    try {
                        const response = await fetch(`/api/barangs/next-code/${this.formData.category_id}`, {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json();

                        if (data.success) {
                            // Update input secara reaktif
                            this.formData.code = data.code;
                        }
                    } catch (error) {
                        console.error('Gagal men-generate kode otomatis:', error);
                    }
                },

                openAddModal() {
                    // Cek permission untuk pengguna
                    if (this.subPage === 'pengguna' && this.userRole !== 'owner') {
                        this.showToast('Anda tidak memiliki akses untuk mengelola pengguna', 'error');
                        return;
                    }

                    this.isEditMode = false;
                    this.editItem = null;
                    this.resetForm();
                    this.errors = {};
                    this.showModal = true;
                },

                openEditKategori(kategori) {
                    this.modalType = 'kategori';
                    this.isEditMode = true;
                    this.editItem = kategori;
                    this.formData = {
                        name: kategori.name,
                        description: kategori.description || '',
                    };
                    this.errors = {};
                    this.showModal = true;
                },

                openEditBarang(barang) {
                    this.modalType = 'barang';
                    this.isEditMode = true;
                    this.editItem = barang;
                    this.formData = {
                        code: barang.code,
                        name: barang.name,
                        category_id: barang.category_id,
                        brand: barang.brand || '',
                        price: barang.price,
                        stock: barang.stock,
                        minimum_stock: barang.minimum_stock,
                    };
                    this.errors = {};
                    this.showModal = true;
                },
                 
                openEditPengguna(pengguna) {
                    if (this.userRole !== 'owner') {
                        this.showToast('Anda tidak memiliki akses untuk mengedit pengguna', 'error');
                        return;
                    }

                    this.modalType = 'pengguna';
                    this.isEditMode = true;
                    this.editItem = pengguna;
                    this.formData = {
                        name: pengguna.name,
                        username: pengguna.username,
                        email: pengguna.email,
                        role: pengguna.role,
                        password: '',
                        password_confirmation: '',
                    };
                    this.errors = {};
                    this.showModal = true;
                },

                resetForm() {
                    this.formData = {
                        name: '',
                        description: '',
                        code: '',
                        category_id: '',
                        brand: '',
                        price: '',
                        stock: '',
                        minimum_stock: '',
                        username: '',
                        email: '',
                        password: '',
                        password_confirmation: '',
                        role: '',
                    };
                    this.errors = {};
                },

                /**
                 * Save Kategori (Create / Update)
                 */
                async saveKategori() {
                    this.isLoading = true;

                    // Menyesuaikan dengan routes/api.php
                    const url = this.isEditMode ?
                        `/api/categories/${this.editItem.id}` :
                        `/api/categories`;

                    const method = this.isEditMode ? 'PUT' : 'POST';

                    try {
                        const response = await fetch(url, {
                            method: method,
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                            },
                            body: JSON.stringify({
                                name: this.formData.name,
                                description: this.formData.description,
                            }),
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            if (response.status === 422 && data.errors) {
                                this.errors = data.errors;
                                // Menampilkan pesan error pertama dari validasi Laravel
                                const firstError = Object.values(data.errors)[0][0];
                                this.showToast(firstError, 'error');
                            } else {
                                this.showToast(data.message || 'Gagal menyimpan kategori', 'error');
                            }
                            return;
                        }

                        this.showToast(data.message || 'Kategori berhasil disimpan!', 'success');
                        this.showModal = false;
                        this.resetForm();

                        await this.refreshCategories();
                    } catch (error) {
                        console.error('Error:', error);
                        this.showToast('Terjadi kesalahan koneksi.', 'error');
                    } finally {
                        this.isLoading = false;
                    }
                },

                /**
                 * Save Barang (Create / Update)
                 */
                async saveBarang() {
                    this.isLoading = true;

                    // Asumsi route API untuk barang adalah /api/barangs
                    const url = this.isEditMode ?
                        `/api/barangs/${this.editItem.id}` :
                        `/api/barangs`;

                    const method = this.isEditMode ? 'PUT' : 'POST';

                    try {
                        const response = await fetch(url, {
                            method: method,
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                            },
                            body: JSON.stringify({
                                code: this.formData.code,
                                name: this.formData.name,
                                category_id: this.formData.category_id,
                                brand: this.formData.brand,
                                price: parseFloat(this.formData.price),
                                stock: parseInt(this.formData.stock),
                                minimum_stock: parseInt(this.formData.minimum_stock),
                            }),
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            if (response.status === 422 && data.errors) {
                                this.errors = data.errors;
                                const firstError = Object.values(data.errors)[0][0];
                                this.showToast(firstError, 'error');
                            } else {
                                this.showToast(data.message || 'Gagal menyimpan barang', 'error');
                            }
                            return;
                        }

                        this.showToast(data.message || 'Barang berhasil disimpan!', 'success');
                        this.showModal = false;
                        this.resetForm();

                        await this.refreshBarangs();
                    } catch (error) {
                        console.error('Error:', error);
                        this.showToast('Terjadi kesalahan koneksi.', 'error');
                    } finally {
                        this.isLoading = false;
                    }
                },
                /**
                 * Save Pengguna (Owner Only)
                 */
                async savePengguna() {
                    if (this.userRole !== 'owner') {
                        this.showToast('Anda tidak memiliki akses untuk menyimpan pengguna', 'error');
                        return;
                    }

                    this.isLoading = true;
                    const url = this.isEditMode ? `/api/users/${this.editItem.id}` : `/api/users`;
                    const method = this.isEditMode ? 'PUT' : 'POST';

                    try {
                        const payload = {
                            name: this.formData.name,
                            username: this.formData.username,
                            email: this.formData.email,
                            role: this.formData.role,
                        };

                        if (!this.isEditMode || this.formData.password) {
                            payload.password = this.formData.password;
                            payload.password_confirmation = this.formData.password_confirmation;
                        }

                        const response = await fetch(url, {
                            method: method,
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                            },
                            body: JSON.stringify(payload),
                        });

                        // BEST PRACTICE: Cek apakah response berupa JSON atau HTML Error (Whoops Laravel)
                        const contentType = response.headers.get("content-type");
                        if (!contentType || !contentType.includes("application/json")) {
                            throw new TypeError("Oops, server tidak mengembalikan JSON! Cek tab Network di F12.");
                        }

                        const data = await response.json();

                        if (!response.ok) {
                            if (response.status === 422 && data.errors) {
                                this.errors = data.errors;
                                const firstError = Object.values(data.errors)[0][0];
                                this.showToast(firstError, 'error');
                            } else {
                                this.showToast(data.message || 'Gagal menyimpan pengguna', 'error');
                            }
                            return;
                        }

                        this.showToast(data.message || 'Pengguna berhasil disimpan!', 'success');
                        this.showModal = false;
                        this.resetForm();
                        
                        if (typeof this.refreshUsers === 'function') {
                            await this.refreshUsers();
                        } else {
                            setTimeout(() => location.reload(), 800);
                        }

                    } catch (error) {
                        console.error('Stack Error Server:', error);
                        // Tampilkan pesan error yang lebih informatif dari catch block
                        this.showToast(error.message === "Oops, server tidak mengembalikan JSON! Cek tab Network di F12." 
                            ? error.message 
                            : 'Terjadi kesalahan koneksi atau server down.', 'error');
                    } finally {
                        this.isLoading = false;
                    }
                },

                async saveData() {
                    if (this.subPage === 'kategori') {
                        await this.saveKategori();
                    } else if (this.subPage === 'barang') {
                        await this.saveBarang();
                    } else if (this.subPage === 'pengguna') {
                        await this.savePengguna();
                    }
                },

                /**
                 * Delete Kategori
                 */
                async deleteKategori(id) {
                    if (!confirm('Apakah Anda yakin ingin menghapus kategori ini?')) return;

                    try {
                        const response = await fetch(`/api/categories/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                            },
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            this.showToast(data.message || 'Gagal menghapus kategori', 'error');
                            return;
                        }

                        this.showToast(data.message || 'Kategori berhasil dihapus', 'success');
                        await this.refreshCategories();
                    } catch (error) {
                        console.error('Error:', error);
                        this.showToast('Terjadi kesalahan koneksi.', 'error');
                    }
                },

                /**
                 * Delete Barang
                 */
                async deleteBarang(id) {
                    if (!confirm('Apakah Anda yakin ingin menghapus barang ini?')) return;

                    try {
                        // Asumsi route API untuk delete barang
                        const response = await fetch(`/api/barangs/${id}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                            },
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            this.showToast(data.message || 'Gagal menghapus barang', 'error');
                            return;
                        }

                        this.showToast(data.message || 'Barang berhasil dihapus', 'success');
                        await this.refreshBarangs();
                    } catch (error) {
                        console.error('Error:', error);
                        this.showToast('Terjadi kesalahan koneksi.', 'error');
                    }
                },

                /**
                 * Delete Pengguna (Owner Only)
                 */
                async deletePengguna(id) {
                    if (this.userRole !== 'owner') {
                        this.showToast('Anda tidak memiliki akses untuk menghapus pengguna', 'error');
                        return;
                    }

                    if (!confirm('Apakah Anda yakin ingin menghapus pengguna ini?')) return;

                    try {
                        const response = await fetch(`/api/users/${id}`, {
                            method: 'DELETE',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                            },
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            this.showToast(data.message || 'Gagal menghapus pengguna', 'error');
                            return;
                        }

                        this.showToast(data.message || 'Pengguna berhasil dihapus', 'success');
                        await this.refreshUsers();
                    } catch (error) {
                        console.error('Error:', error);
                        this.showToast('Terjadi kesalahan koneksi.', 'error');
                    }
                },

                async refreshCategories() {
                    // Untuk sementara me-reload halaman agar Blade memuat ulang data @json($categories)
                    // Jika ingin sepenuhnya SPA, Anda bisa melakukan fetch GET ke /api/categories dan meng-update this.categories
                    setTimeout(() => location.reload(), 800);
                },

                async refreshBarangs() {
                    setTimeout(() => location.reload(), 800);
                },

                filterBarangs() {
                    this.filteredBarangs = this.allBarangs.filter(barang => {
                        const searchLower = this.searchBarang.toLowerCase();
                        const matchSearch = !this.searchBarang ||
                            (barang.code && barang.code.toLowerCase().includes(searchLower)) ||
                            (barang.name && barang.name.toLowerCase().includes(searchLower)) ||
                            (barang.brand && barang.brand.toLowerCase().includes(searchLower));

                        const matchCategory = !this.filterCategory || barang.category_id == this.filterCategory;

                        return matchSearch && matchCategory;
                    });
                },

                getCategoryName(categoryId) {
                    const category = this.categories.find(c => c.id == categoryId);
                    return category ? category.name : 'Semua Kategori';
                },

                getStockColor(stock, minimumStock) {
                    if (stock <= 0) return '#EF4444'; // Red
                    if (stock <= minimumStock) return '#F59E0B'; // Amber
                    return '#10B981'; // Green
                },

                formatPrice(price) {
                    return new Intl.NumberFormat('id-ID').format(price);
                },

                showToast(message, type = 'info') {
                    const container = document.getElementById('toast-container');
                    if (!container) return; // Mencegah error jika div toast-container belum dibuat di HTML

                    const bgColor = {
                        'success': '#10B981',
                        'error': '#EF4444',
                        'info': '#0EA5E9',
                        'warning': '#F59E0B',
                    } [type] || '#0EA5E9';

                    const toast = document.createElement('div');
                    toast.innerHTML = `
                    <div style="background: ${bgColor}; color: white; padding: 12px 16px; margin-bottom: 8px; border-radius: 8px; font-size: 13px; font-weight: 500; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: opacity 0.3s;">
                        ${message}
                    </div>
                `;

                    container.appendChild(toast);

                    setTimeout(() => {
                        toast.style.opacity = '0';
                        setTimeout(() => toast.remove(), 300);
                    }, 3000);
                }
            }
        }
    </script>
@endsection
