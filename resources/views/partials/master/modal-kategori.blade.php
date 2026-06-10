<template x-if="showModal && subPage === 'kategori'">
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" @click.self="showModal = false">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-xl" @click.stop>
            {{-- Header --}}
            <div class="px-6 py-4 border-b" style="border-color: #F1F5F9;">
                <div class="flex items-center justify-between">
                    <h2 class="text-slate-800" style="font-size: 16px; font-weight: 700;">
                        <span x-text="isEditMode ? 'Edit Kategori' : 'Tambah Kategori'"></span>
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
                {{-- Nama Kategori --}}
                <div>
                    <label class="block text-slate-700" style="font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                        Nama Kategori
                        <span class="text-red-500">*</span>
                    </label>
                    <input type="text" x-model="formData.name" placeholder="Masukkan nama kategori"
                        class="w-full px-3 py-2 rounded-lg outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px;"
                        :style="errors.name ? 'border-color: #EF4444;' : ''">
                    <template x-if="errors.name">
                        <p class="text-red-500 text-xs mt-1" x-text="errors.name[0]"></p>
                    </template>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-slate-700" style="font-size: 13px; font-weight: 600; margin-bottom: 6px;">
                        Deskripsi
                    </label>
                    <textarea x-model="formData.description" placeholder="Masukkan deskripsi (opsional)" rows="3"
                        class="w-full px-3 py-2 rounded-lg outline-none"
                        style="background: #F8FAFC; border: 1px solid #E2E8F0; font-size: 12px; resize: none;"
                        :style="errors.description ? 'border-color: #EF4444;' : ''"></textarea>
                    <template x-if="errors.description">
                        <p class="text-red-500 text-xs mt-1" x-text="errors.description[0]"></p>
                    </template>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t flex gap-2 justify-end" style="border-color: #F1F5F9;">
                <button @click="showModal = false" class="px-4 py-2 rounded-lg"
                    style="background: #F8FAFC; color: #1E293B; font-size: 13px; font-weight: 600;">
                    Batal
                </button>
                <button @click="saveKategori()" 
                    :disabled="isLoading" 
                    class="px-4 py-2 rounded-lg text-white transition-all duration-200"
                    :class="isLoading ? 'opacity-60 cursor-not-allowed' : 'hover:opacity-95 cursor-pointer'"
                    style="background: linear-gradient(135deg, #0EA5E9, #0284C7); font-size: 13px; font-weight: 600; box-shadow: 0 4px 12px rgba(14,165,233,0.2);"
                    x-text="isLoading ? 'Menyimpan...' : (isEditMode ? 'Perbarui' : 'Tambah')">
                </button>
            </div>
        </div>
    </div>
</template>
