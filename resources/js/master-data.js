{
    {
        --public / js / master - data.js--;
    }
}
function masterData() {
    return {
        subPage: "kategori",
        showModal: false,
        modalType: "kategori",
        searchBarang: "",
        editItem: null,
        formData: {
            name: "",
            description: "",
            kategori: "",
            stok: "",
            satuan: "",
            username: "",
            role: "",
        },

        tabs: [
            { id: "kategori", label: "Kategori Data", icon: "tag" },
            { id: "barang", label: "Daftar Barang", icon: "list" },
            { id: "pengguna", label: "Manajemen Pengguna", icon: "users" },
        ],

        kategoris: [
            {
                id: 1,
                nama: "Elektronik",
                deskripsi: "Perangkat elektronik dan gadget",
                jumlah: 45,
                warna: "#0EA5E9",
            },
            {
                id: 2,
                nama: "Aksesoris",
                deskripsi: "Aksesoris komputer dan perangkat",
                jumlah: 78,
                warna: "#10B981",
            },
            {
                id: 3,
                nama: "Alat Kantor",
                deskripsi: "Peralatan kebutuhan kantor",
                jumlah: 32,
                warna: "#8B5CF6",
            },
            {
                id: 4,
                nama: "ATK",
                deskripsi: "Alat tulis dan kertas",
                jumlah: 156,
                warna: "#F59E0B",
            },
            {
                id: 5,
                nama: "Furniture",
                deskripsi: "Perabot dan furniture kantor",
                jumlah: 20,
                warna: "#EF4444",
            },
        ],

        barangList: [
            {
                kode: "BRG-001",
                nama: "Laptop Dell XPS 15",
                kategori: "Elektronik",
                stok: 3,
                satuan: "Unit",
                harga: "Rp 15.000.000",
            },
            {
                kode: "BRG-002",
                nama: "Mouse Logitech MX",
                kategori: "Aksesoris",
                stok: 45,
                satuan: "Unit",
                harga: "Rp 750.000",
            },
            {
                kode: "BRG-003",
                nama: "Keyboard Mechanical",
                kategori: "Aksesoris",
                stok: 28,
                satuan: "Unit",
                harga: "Rp 900.000",
            },
            {
                kode: "BRG-004",
                nama: 'Monitor Samsung 27"',
                kategori: "Elektronik",
                stok: 12,
                satuan: "Unit",
                harga: "Rp 6.500.000",
            },
            {
                kode: "BRG-005",
                nama: "Kertas HVS A4 80gr",
                kategori: "ATK",
                stok: 5,
                satuan: "Rim",
                harga: "Rp 55.000",
            },
            {
                kode: "BRG-006",
                nama: "Toner HP LaserJet",
                kategori: "Alat Kantor",
                stok: 18,
                satuan: "Pcs",
                harga: "Rp 350.000",
            },
        ],

        userList: [
            {
                id: 1,
                nama: "Ahmad Fauzi",
                username: "admin",
                role: "Admin",
                status: "Aktif",
                lastLogin: "04 Jun 2024",
            },
            {
                id: 2,
                nama: "Sari Dewi",
                username: "sari.dewi",
                role: "User",
                status: "Aktif",
                lastLogin: "03 Jun 2024",
            },
            {
                id: 3,
                nama: "Budi Santoso",
                username: "budi.s",
                role: "User",
                status: "Aktif",
                lastLogin: "02 Jun 2024",
            },
            {
                id: 4,
                nama: "Rina Wulandari",
                username: "rina.w",
                role: "User",
                status: "Nonaktif",
                lastLogin: "15 Mei 2024",
            },
            {
                id: 5,
                nama: "Doni Prasetyo",
                username: "doni.p",
                role: "Admin",
                status: "Aktif",
                lastLogin: "04 Jun 2024",
            },
        ],

        // Kategori Methods
        openEditKategori(kat) {
            this.editItem = kat;
            this.formData = { name: kat.nama, description: kat.deskripsi };
            this.showModal = true;
        },

        deleteKategori(id) {
            if (confirm("Apakah Anda yakin ingin menghapus kategori ini?")) {
                this.kategoris = this.kategoris.filter((k) => k.id !== id);
                console.log("Kategori dihapus:", id);
            }
        },

        // Barang Methods
        openEditBarang(item) {
            this.editItem = item;
            this.formData = {
                name: item.nama,
                kategori: item.kategori,
                stok: item.stok,
                satuan: item.satuan,
            };
            this.showModal = true;
        },

        deleteBarang(kode) {
            if (confirm("Apakah Anda yakin ingin menghapus barang ini?")) {
                this.barangList = this.barangList.filter(
                    (b) => b.kode !== kode,
                );
                console.log("Barang dihapus:", kode);
            }
        },

        // Pengguna Methods
        openEditPengguna(user) {
            this.editItem = user;
            this.formData = {
                name: user.nama,
                username: user.username,
                role: user.role,
            };
            this.showModal = true;
        },

        deletePengguna(id) {
            if (confirm("Apakah Anda yakin ingin menghapus pengguna ini?")) {
                this.userList = this.userList.filter((u) => u.id !== id);
                console.log("Pengguna dihapus:", id);
            }
        },

        // General Methods
        saveData() {
            if (this.editItem) {
                console.log("Update:", this.subPage, this.formData);
            } else {
                console.log("Create:", this.subPage, this.formData);
            }
            this.closeModal();
        },

        closeModal() {
            this.showModal = false;
            this.editItem = null;
            this.formData = {
                name: "",
                description: "",
                kategori: "",
                stok: "",
                satuan: "",
                username: "",
                role: "",
            };
        },
    };
}
