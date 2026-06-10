{{-- Modal Tambah / Edit Data --}}
<template x-if="showModal">
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);">
        
        {{-- Wrapper Modal dengan max-height dan overflow agar bisa di-scroll jika form panjang --}}
        <div class="w-full max-w-lg rounded-2xl p-6 shadow-2xl max-h-[90vh] flex flex-col" style="background: white;">
            
            {{-- Header Modal --}}
            <div class="flex items-center justify-between mb-5 shrink-0">
                <h3 class="text-slate-800" style="font-size: 17px; font-weight: 700;">
                    <span x-show="subPage === 'kategori'">Tambah Kategori</span>
                    <span x-show="subPage === 'barang'">Tambah Barang</span>
                    <span x-show="subPage === 'pengguna'">Tambah Pengguna</span>
                </h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition-colors"
                    style="font-size: 20px;">✕</button>
            </div>

            {{-- Body Modal (Scrollable area) --}}
            <div class="overflow-y-auto pr-2 custom-scrollbar flex-1">
                
                {{-- 1. FORM KATEGORI --}}
                <template x-if="subPage === 'kategori'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Nama Kategori</label>
                            <input type="text" placeholder="Masukkan nama kategori..." x-model="formData.name"
                                class="w-full px-4 py-2.5 rounded-xl outline-none"
                                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                        </div>
                        <div>
                            <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Deskripsi</label>
                            <textarea rows="3" placeholder="Deskripsi kategori..." x-model="formData.description"
                                class="w-full px-4 py-2.5 rounded-xl outline-none resize-none"
                                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'"></textarea>
                        </div>
                    </div>
                </template>

                {{-- 2. FORM BARANG --}}
                <template x-if="subPage === 'barang'">
                    <div class="space-y-4">
                        {{-- Kategori & Kode Barang --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Kategori</label>
                                <select x-model="formData.category_id" class="w-full px-4 py-2.5 rounded-xl outline-none"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'">
                                    <option value="">Pilih Kategori</option>
                                    <template x-for="cat in categories" :key="cat.id">
                                        <option :value="cat.id" x-text="cat.name"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Kode Barang</label>
                                <input type="text" placeholder="Contoh: BRG-001" x-model="formData.code"
                                    class="w-full px-4 py-2.5 rounded-xl outline-none"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                            </div>
                        </div>

                        {{-- Nama Barang & Merk --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Nama Barang</label>
                                <input type="text" placeholder="Nama barang..." x-model="formData.name"
                                    class="w-full px-4 py-2.5 rounded-xl outline-none"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                            </div>
                            <div>
                                <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Merk</label>
                                <input type="text" placeholder="Merk barang..." x-model="formData.brand"
                                    class="w-full px-4 py-2.5 rounded-xl outline-none"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                            </div>
                        </div>

                        {{-- Harga --}}
                        <div>
                            <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Harga</label>
                            <input type="number" placeholder="0" x-model="formData.price"
                                class="w-full px-4 py-2.5 rounded-xl outline-none"
                                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                        </div>

                        {{-- Stok & Minimum Stok --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Stok Awal</label>
                                <input type="number" placeholder="0" x-model="formData.stock"
                                    class="w-full px-4 py-2.5 rounded-xl outline-none"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                            </div>
                            <div>
                                <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Batas Minimum Stok</label>
                                <input type="number" placeholder="0" x-model="formData.minimum_stock"
                                    class="w-full px-4 py-2.5 rounded-xl outline-none"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                            </div>
                        </div>
                    </div>
                </template>

                {{-- 3. FORM PENGGUNA --}}
                <template x-if="subPage === 'pengguna'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Nama Lengkap</label>
                            <input type="text" placeholder="Masukkan nama lengkap..." x-model="formData.name"
                                class="w-full px-4 py-2.5 rounded-xl outline-none"
                                style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Username</label>
                                <input type="text" placeholder="Username..." x-model="formData.username"
                                    class="w-full px-4 py-2.5 rounded-xl outline-none"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                            </div>
                            <div>
                                <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Email</label>
                                <input type="email" placeholder="Email aktif..." x-model="formData.email"
                                    class="w-full px-4 py-2.5 rounded-xl outline-none"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Role / Peran</label>
                                <select x-model="formData.role" class="w-full px-4 py-2.5 rounded-xl outline-none"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'">
                                    <option value="">Pilih Role</option>
                                    <option value="admin">Admin</option>
                                    <option value="staff">Staff</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-slate-700 mb-1.5" style="font-size: 13px; font-weight: 500;">Password</label>
                                <input type="password" placeholder="Kosongkan jika tidak diubah" x-model="formData.password"
                                    class="w-full px-4 py-2.5 rounded-xl outline-none"
                                    style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 13px; color: #1E293B;"
                                    @focus="$el.style.border = '1px solid #0EA5E9'" @blur="$el.style.border = '1px solid #E2E8F0'" />
                            </div>
                        </div>
                    </div>
                </template>

            </div>
            <div class="flex gap-3 mt-6 pt-4 border-t border-slate-100 shrink-0">
                <button @click="showModal = false"
                    class="flex-1 py-2.5 rounded-xl hover:bg-slate-100 transition-all"
                    style="border: 1px solid #E2E8F0; font-size: 13px; color: #64748B;">
                    Batal
                </button>
                <button @click="saveData()"
                    class="flex-1 py-2.5 rounded-xl text-white hover:opacity-90 transition-all"
                    style="background: linear-gradient(135deg, #0EA5E9, #0284C7); font-size: 13px; font-weight: 600; box-shadow: 0 4px 12px rgba(14,165,233,0.3);">
                    Simpan
                </button>
            </div>

        </div>
    </div>
</template>