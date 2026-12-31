@php
    $toasts = [];

    if (session('success')) {
        $toasts[] = ['type' => 'success', 'title' => 'Berhasil', 'message' => session('success')];
    }

    if (session('status') && session('status') !== 'profile-updated' && session('status') !== 'password-updated') {
        $toasts[] = ['type' => 'success', 'title' => 'Informasi', 'message' => session('status')];
    }

    if (session('warning')) {
        $toasts[] = ['type' => 'warning', 'title' => 'Perhatian', 'message' => session('warning')];
    }

    if (session('error')) {
        $toasts[] = ['type' => 'error', 'title' => 'Gagal', 'message' => session('error')];
    }

    if ($errors->any()) {
        $toasts[] = [
            'type' => 'error',
            'title' => 'Periksa Kembali Isian Anda',
            'message' => $errors->first(),
            'extra_count' => $errors->count() > 1 ? $errors->count() - 1 : 0,
        ];
    }
@endphp

@if (! empty($toasts))
    <div
        x-data="{
            items: @js($toasts).map((t, i) => ({ ...t, id: i, open: true })),
            dismiss(id) {
                const target = this.items.find(i => i.id === id);
                if (target) target.open = false;
            },
            init() {
                this.items.forEach(item => {
                    setTimeout(() => this.dismiss(item.id), 5500);
                });
            }
        }"
        aria-live="polite"
        class="fixed top-5 right-5 z-[100] w-full max-w-sm space-y-2.5 pointer-events-none px-4 sm:px-0"
    >
        <template x-for="toast in items" :key="toast.id">
            <div
                x-show="toast.open"
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="opacity-0 translate-y-2 sm:translate-x-4"
                x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0 translate-x-4"
                class="pointer-events-auto rounded-xl border shadow-lg p-4 flex items-start gap-3 backdrop-blur-md"
                :class="{
                    'bg-emerald-50/95 border-emerald-200 text-emerald-900': toast.type === 'success',
                    'bg-amber-50/95 border-amber-200 text-amber-900': toast.type === 'warning',
                    'bg-red-50/95 border-red-200 text-red-900': toast.type === 'error'
                }"
            >
                <div class="shrink-0 mt-0.5 text-base font-bold leading-none">
                    <span x-show="toast.type === 'success'" class="text-emerald-600">✓</span>
                    <span x-show="toast.type === 'warning'" class="text-amber-600">!</span>
                    <span x-show="toast.type === 'error'" class="text-red-600">✕</span>
                </div>

                <div class="flex-1 min-w-0 text-sm">
                    <div class="font-semibold" x-text="toast.title"></div>
                    <p class="text-xs mt-0.5 opacity-90 break-words" x-text="toast.message"></p>
                    <p x-show="toast.extra_count > 0" class="text-[11px] mt-1 font-medium opacity-75"
                       x-text="'+ ' + toast.extra_count + ' pesan validasi lainnya di formulir.'"></p>
                </div>

                <button type="button" @click="dismiss(toast.id)"
                    class="shrink-0 text-xs opacity-60 hover:opacity-100 font-semibold px-1">
                    ✕
                </button>
            </div>
        </template>
    </div>
@endif