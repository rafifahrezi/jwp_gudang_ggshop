<template x-if="showModal && subPage === 'barang'">
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" @click.self="showModal = false">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-xl max-h-[90vh] overflow-y-auto" @click.stop>
            {{-- Header --}}
            <div class="sticky top-0 px-6 py-4 border-b bg-white" style="border-color: #F1F5F9;">
                <div class="flex items-center justify-between">
                    <h2 class="text-slate-800" style="font-size: 16px; font-weight: 700;">
                        <span x-text="isEditMode ? 'Edit Barang' : 'Tambah Barang'"></span>
                    </h2>
                    <button @click="showModal = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Form Content --}}
            <div class="px-6 py-4 space-y-4">
                {{-- Kode Barang --}}
                <div>
                    <label class="block text-slate-700" style="font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                        Kode Barang
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" x-model="formData.code" placeholder="Contoh: BRG001"
                        class="w-full px-3 py-2 rounded-lg outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px;" :disabled="isEditMode"
                        :style="(errors.code || (isEditMode && 'opacity: 0.5')) ? 'border-color: #EF4444;' : ''">
                    <template x-if="errors.code">
                        <p class="text-red-500 text-xs mt-1" x-text="errors.code[0]"></p>
                    </template>
                </div>

                {{-- Nama Barang --}}
                <div>
                    <label class="block text-slate-700" style="font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                        Nama Barang
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" x-model="formData.name" placeholder="Masukkan nama barang"
                        class="w-full px-3 py-2 rounded-lg outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px;"
                        :style="errors.name ? 'border-color: #EF4444;' : ''">
                    <template x-if="errors.name">
                        <p class="text-red-500 text-xs mt-1" x-text="errors.name[0]"></p>
                    </template>
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-slate-700" style="font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                        Kategori
                        <span class="text-red-500">*</span>
                    </label>
                    <select x-model="formData.category_id" class="w-full px-3 py-2 rounded-lg outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px;"
                        :style="errors.category_id ? 'border-color: #EF4444;' : ''">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <template x-if="errors.category_id">
                        <p class="text-red-500 text-xs mt-1" x-text="errors.category_id[0]"></p>
                    </template>
                </div>

                {{-- Merk --}}
                <div>
                    <label class="block text-slate-700" style="font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                        Merk (Opsional)
                    </label>
                    <input type="text" x-model="formData.brand" placeholder="Masukkan merk barang"
                        class="w-full px-3 py-2 rounded-lg outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px;">
                </div>

                {{-- Harga --}}
                <div>
                    <label class="block text-slate-700" style="font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                        Harga
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="number" x-model="formData.price" placeholder="0" min="0"
                        class="w-full px-3 py-2 rounded-lg outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px;"
                        :style="errors.price ? 'border-color: #EF4444;' : ''">
                    <template x-if="errors.price">
                        <p class="text-red-500 text-xs mt-1" x-text="errors.price[0]"></p>
                    </template>
                </div>

                {{-- Stok --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-slate-700"
                            style="font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                            Stok
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="number" x-model="formData.stock" placeholder="0" min="0"
                            class="w-full px-3 py-2 rounded-lg outline-none"
                            style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px;"
                            :style="errors.stock ? 'border-color: #EF4444;' : ''">
                        <template x-if="errors.stock">
                            <p class="text-red-500 text-xs mt-1" x-text="errors.stock[0]"></p>
                        </template>
                    </div>

                    <div>
                        <label class="block text-slate-700"
                            style="font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                            Stok Minimum
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="number" x-model="formData.minimum_stock" placeholder="0" min="0"
                            class="w-full px-3 py-2 rounded-lg outline-none"
                            style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px;"
                            :style="errors.minimum_stock ? 'border-color: #EF4444;' : ''">
                        <template x-if="errors.minimum_stock">
                            <p class="text-red-500 text-xs mt-1" x-text="errors.minimum_stock[0]"></p>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="sticky bottom-0 px-6 py-4 border-t flex gap-2 justify-end bg-white"
                style="border-color: #F1F5F9;">
                <button @click="showModal = false" class="px-4 py-2 rounded-lg"
                    style="background: #F8FAFC; color: #1E293B; font-size: 13px; font-weight: 600;">
                    Batal
                </button>
                <button @click="saveBarang()" :disabled="isLoading" class="px-4 py-2 rounded-lg text-white"
                    style="background: linear-gradient(135deg, #0EA5E9, #0284C7); font-size: 13px; font-weight: 600;"
                    x-text="isLoading ? 'Menyimpan...' : isEditMode ? 'Perbarui' : 'Tambah'" :disabled="isLoading"
                    :style="isLoading ? 'opacity: 0.6; cursor: not-allowed;' : 'cursor: pointer; opacity: 1;'">
                </button>
            </div>
        </div>
    </div>
</template>
