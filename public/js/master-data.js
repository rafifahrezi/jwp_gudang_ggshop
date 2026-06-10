// Master Data Component dengan Alpine.js
function masterData() {
    return {
        // ========== STATE ==========
        subPage: 'kategori',
        showModal: false,
        modalType: 'kategori',
        editingId: null,
        isLoading: false,
        
        // Form Data
        formData: {
            name: '',
            description: '',
            code: '',
            category_id: '',
            brand: '',
            price: '',
            stock: '',
            minimum_stock: '',
        },

        // Data Arrays
        categories: [],
        barangs: [],
        filteredBarangs: [],
        users: @json($users ?? []),

        // Filter & Search
        searchBarang: '',
        filterCategory: '',

        // Tabs
        tabs: [
            { id: 'kategori', label: 'Kategori Data', icon: 'tag' },
            { id: 'barang', label: 'Daftar Barang', icon: 'list' },
            { id: 'pengguna', label: 'Manajemen Pengguna', icon: 'users' },
        ],

        // Toast
        toastMessage: '',
        toastType: 'success',
        showToast: false,

        // ========== INITIALIZATION ==========
        async init() {
            await this.loadCategories();
            await this.loadBarangs();
        },

        // ========== LOAD DATA FROM API ==========
        async loadCategories() {
            try {
                const response = await fetch('/api/categories');
                this.categories = await response.json();
            } catch (error) {
                console.error('Error loading categories:', error);
                this.showNotification('Gagal memuat kategori', 'error');
            }
        },

        async loadBarangs() {
            try {
                const response = await fetch('/api/barangs');
                this.barangs = await response.json();
                this.filterBarangs();
            } catch (error) {
                console.error('Error loading barangs:', error);
                this.showNotification('Gagal memuat barang', 'error');
            }
        },

        // ========== MODAL MANAGEMENT ==========
        openAddModal() {
            this.modalType = this.subPage;
            this.editingId = null;
            this.resetForm();
            this.showModal = true;
        },

        openEditModal(item) {
            this.editingId = item.id;
            if (this.modalType === 'kategori') {
                this.formData = {
                    name: item.name,
                    description: item.description || '',
                };
            } else if (this.modalType === 'barang') {
                this.formData = {
                    code: item.code,
                    name: item.name,
                    category_id: item.category_id,
                    brand: item.brand || '',
                    price: item.price,
                    stock: item.stock,
                    minimum_stock: item.minimum_stock,
                };
            }
            this.showModal = true;
        },

        closeModal() {
            this.showModal = false;
            this.resetForm();
            this.editingId = null;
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
            };
        },

        // ========== FORM VALIDATION ==========
        validateForm() {
            if (this.modalType === 'kategori') {
                if (!this.formData.name.trim()) {
                    this.showNotification('Nama kategori wajib diisi', 'error');
                    return false;
                }
            } else if (this.modalType === 'barang') {
                if (!this.formData.code.trim()) {
                    this.showNotification('Kode barang wajib diisi', 'error');
                    return false;
                }
                if (!this.formData.name.trim()) {
                    this.showNotification('Nama barang wajib diisi', 'error');
                    return false;
                }
                if (!this.formData.category_id) {
                    this.showNotification('Kategori wajib dipilih', 'error');
                    return false;
                }
                if (!this.formData.price || this.formData.price <= 0) {
                    this.showNotification('Harga wajib diisi dan lebih dari 0', 'error');
                    return false;
                }
                if (this.formData.stock === '' || this.formData.stock < 0) {
                    this.showNotification('Stok wajib diisi dan tidak boleh negatif', 'error');
                    return false;
                }
                if (this.formData.minimum_stock === '' || this.formData.minimum_stock < 0) {
                    this.showNotification('Stok minimum wajib diisi dan tidak boleh negatif', 'error');
                    return false;
                }
            }
            return true;
        },

        // ========== SAVE DATA ==========
        async saveData() {
            if (!this.validateForm()) return;

            this.isLoading = true;
            try {
                const url = this.editingId 
                    ? `/api/${this.modalType}s/${this.editingId}`
                    : `/api/${this.modalType}s`;

                const method = this.editingId ? 'PUT' : 'POST';

                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(this.formData),
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification(data.message, 'success');
                    this.closeModal();
                    
                    if (this.modalType === 'kategori') {
                        await this.loadCategories();
                    } else {
                        await this.loadBarangs();
                    }
                } else {
                    this.showNotification(data.message || 'Gagal menyimpan data', 'error');
                }
            } catch (error) {
                console.error('Error saving:', error);
                this.showNotification('Terjadi kesalahan saat menyimpan data', 'error');
            } finally {
                this.isLoading = false;
            }
        },

        // ========== DELETE DATA ==========
        async deleteItem(id, type) {
            if (!confirm(`Apakah Anda yakin ingin menghapus ${type} ini?`)) return;

            try {
                const response = await fetch(`/api/${type}s/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                });

                const data = await response.json();

                if (data.success) {
                    this.showNotification(data.message, 'success');
                    if (type === 'kategori') {
                        await this.loadCategories();
                    } else {
                        await this.loadBarangs();
                    }
                } else {
                    this.showNotification(data.message || 'Gagal menghapus data', 'error');
                }
            } catch (error) {
                console.error('Error deleting:', error);
                this.showNotification('Terjadi kesalahan saat menghapus data', 'error');
            }
        },

        // ========== FILTER & SEARCH ==========
        filterBarangs() {
            this.filteredBarangs = this.barangs.filter(barang => {
                const matchSearch = !this.searchBarang || 
                    barang.code.toLowerCase().includes(this.searchBarang.toLowerCase()) ||
                    barang.name.toLowerCase().includes(this.searchBarang.toLowerCase()) ||
                    (barang.brand && barang.brand.toLowerCase().includes(this.searchBarang.toLowerCase()));

                const matchCategory = !this.filterCategory || barang.category_id == this.filterCategory;

                return matchSearch && matchCategory;
            });
        },

        // ========== UTILITY METHODS ==========
        getCategoryName(categoryId) {
            const cat = this.categories.find(c => c.id == categoryId);
            return cat ? cat.name : '-';
        },

        getStockColor(stock, minimumStock) {
            if (stock <= 0) return '#EF4444';
            if (stock <= minimumStock) return '#F59E0B';
            return '#10B981';
        },

        formatPrice(price) {
            return new Intl.NumberFormat('id-ID').format(price);
        },

        showNotification(message, type = 'success') {
            this.toastMessage = message;
            this.toastType = type;
            this.showToast = true;

            setTimeout(() => {
                this.showToast = false;
            }, 3000);
        },
    };
}