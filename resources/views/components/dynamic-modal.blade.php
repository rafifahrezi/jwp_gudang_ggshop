<!-- Dynamic Modal untuk Kategori & Barang -->
<div x-show="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
    @click.self="closeModal()">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto"
        @click.stop>

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b" style="border-color: #F1F5F9;">
            <h3 class="text-lg font-bold text-slate-800">
                <span x-show="!editingId" x-text="`Tambah ${modalType === 'kategori' ? 'Kategori' : 'Barang'}`"></span>
                <span x-show="editingId" x-text="`Edit ${modalType === 'kategori' ? 'Kategori' : 'Barang'}`"></span>
            </h3>
            <button @click="closeModal()" class="text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <div class="px-6 py-4">
            {{-- KATEGORI FORM --}}
            <template x-if="modalType === 'kategori'">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Kategori</label>
                        <input type="text" x-model="formData.name" placeholder="Masukkan nama kategori"
                            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-200"
                            style="font-size: 14px;" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Deskripsi</label>
                        <textarea x-model="formData.description" placeholder="Masukkan deskripsi (opsional)"
                            rows="3" class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-200"
                            style="font-size: 14px;"></textarea>
                    </div>
                </div>
            </template>

            {{-- BARANG FORM --}}
            <template x-if="modalType === 'barang'">
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Kode Barang</label>
                            <input type="text" x-model="formData.code" placeholder="Misal: BRG001"
                                class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-sky-500"
                                style="font-size: 14px;" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Kategori</label>
                            <select x-model="formData.category_id"
                                class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-sky-500"
                                style="font-size: 14px;">
                                <option value="">-- Pilih Kategori --</option>
                                <template x-for="cat in categories" :key="cat.id">
                                    <option :value="cat.id" x-text="cat.name"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Barang</label>
                        <input type="text" x-model="formData.name" placeholder="Masukkan nama barang"
                            class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-sky-500"
                            style="font-size: 14px;" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Merk</label>
                            <input type="text" x-model="formData.brand" placeholder="Masukkan merk (opsional)"
                                class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-sky-500"
                                style="font-size: 14px;" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Harga</label>
                            <input type="number" x-model="formData.price" placeholder="0"
                                class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-sky-500"
                                style="font-size: 14px;" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Stok</label>
                            <input type="number" x-model="formData.stock" placeholder="0"
                                class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-sky-500"
                                style="font-size: 14px;" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Stok Minimum</label>
                            <input type="number" x-model="formData.minimum_stock" placeholder="0"
                                class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-sky-500"
                                style="font-size: 14px;" />
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Footer --}}
        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t" style="border-color: #F1F5F9;">
            <button @click="closeModal()"
                class="px-4 py-2 rounded-lg text-slate-700 border border-slate-300 hover:bg-slate-50 transition"
                style="font-size: 13px; font-weight: 600;">
                Batal
            </button>
            <button @click="saveData()" :disabled="isLoading"
                class="px-4 py-2 rounded-lg text-white transition"
                :style="`background: ${isLoading ? '#94A3B8' : 'linear-gradient(135deg, #0EA5E9, #0284C7)'}; font-size: 13px; font-weight: 600;`">
                <span x-show="!isLoading">Simpan</span>
                <span x-show="isLoading">Menyimpan...</span>
            </button>
        </div>
    </div>
</div>