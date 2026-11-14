<x-app-layout>
    <x-slot name="header">
        <div class="animate-rise">
            <a href="{{ route('items.index') }}"
               class="mb-4 inline-flex items-center gap-2 text-xs font-semibold text-brand-green transition-all duration-300 hover:-translate-x-0.5 hover:text-brand-green-dark">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                Kembali ke daftar barang
            </a>
            <h2 class="font-heading text-3xl font-semibold tracking-tight text-brand-dark">
                Ubah <span class="font-light italic">barang</span>
            </h2>
            <p class="mt-2 text-sm font-light text-gray-500">
                SKU saat ini: <span class="font-medium text-brand-dark">{{ $item->sku }}</span>
                · Versi data: <span class="font-medium text-brand-dark">{{ $item->version }}</span>
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-6 sm:px-8 lg:px-12">

            {{-- Peringatan konflik: muncul setelah simpanan ditolak karena data sudah berubah --}}
            @if (session()->has('conflict'))
                @php $conflict = session('conflict'); @endphp

                <div role="alert" class="animate-rise mb-6 overflow-hidden rounded-[2rem] border border-brand-cream bg-brand-cream/30">
                    <div class="flex gap-4 p-6 sm:p-8">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-cream/60 text-brand-brown">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-heading text-lg font-semibold tracking-tight text-brand-dark">
                                Barang ini baru saja diubah pengguna lain
                            </p>
                            <p class="mt-1 text-sm font-light leading-relaxed text-gray-600">
                                Perubahan Anda <span class="font-medium">belum disimpan</span>. Isian di bawah masih berisi ketikan Anda.
                                Periksa perbedaannya, lalu tekan Simpan untuk menimpa data terbaru, atau buang perubahan Anda.
                            </p>
                        </div>
                    </div>

                    @if (count($conflict) > 0)
                        <div class="overflow-x-auto border-t border-brand-cream bg-white/60">
                            <table class="min-w-full text-sm">
                                <thead class="text-left text-xs font-semibold uppercase tracking-widest text-gray-500">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 sm:px-8">Kolom</th>
                                        <th scope="col" class="px-6 py-3">Data Anda</th>
                                        <th scope="col" class="px-6 py-3">Data terbaru</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($conflict as $row)
                                        <tr class="border-t border-brand-cream/60">
                                            <td class="px-6 py-3 font-medium text-brand-dark sm:px-8">{{ $row['label'] }}</td>
                                            <td class="px-6 py-3 font-light text-brand-dark">{{ $row['mine'] }}</td>
                                            <td class="px-6 py-3 font-light text-brand-dark">{{ $row['latest'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="border-t border-brand-cream p-6 sm:p-8">
                        <a href="{{ route('items.edit', $item) }}" class="btn-ghost">Buang perubahan saya</a>
                    </div>
                </div>
            @endif

            <div class="animate-rise bg-white overflow-hidden border border-gray-100 shadow-sm rounded-[2rem]" style="animation-delay: 80ms">
                <form method="POST" action="{{ route('items.update', $item) }}" class="p-8 sm:p-10 space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Versi saat form dibuka. old() menjaga versi asli kalau validasi gagal,
                         jadi konflik tetap terdeteksi walau pengguna harus memperbaiki isian dulu. --}}
                    <input type="hidden" name="version" value="{{ old('version', $item->version) }}">
                    <x-input-error :messages="$errors->get('version')" />

                    @include('items._form', ['submitLabel' => 'Simpan perubahan'])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>