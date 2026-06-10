<!-- Toast Notification -->
<div x-show="showToast" x-transition 
    class="fixed bottom-4 right-4 px-4 py-3 rounded-lg text-white text-sm font-medium z-50"
    :style="`background: ${toastType === 'success' ? '#10B981' : '#EF4444'};`">
    <div class="flex items-center gap-2">
        <template x-if="toastType === 'success'">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
            </svg>
        </template>
        <template x-if="toastType === 'error'">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
        </template>
        <span x-text="toastMessage"></span>
    </div>
</div>