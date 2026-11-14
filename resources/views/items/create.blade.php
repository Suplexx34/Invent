<x-app-layout>
    <x-slot name="header">
        <div class="animate-rise">
            <a href="{{ route('items.index') }}"
               class="mb-4 inline-flex items-center gap-2 text-xs font-semibold text-brand-green transition-all duration-300 hover:-translate-x-0.5 hover:text-brand-green-dark">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                Kembali ke daftar barang
            </a>
            <h2 class="font-heading text-3xl font-semibold tracking-tight text-brand-dark">
                Tambah <span class="font-light italic">barang</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="animate-rise bg-white overflow-hidden border border-gray-100 shadow-sm rounded-[2rem]" style="animation-delay: 80ms">
                <form method="POST" action="{{ route('items.store') }}" class="p-8 sm:p-10 space-y-6">
                    @csrf

                    @include('items._form', ['submitLabel' => 'Simpan barang'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>