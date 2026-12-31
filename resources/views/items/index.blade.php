@php
    $canCreate = auth()->user()->can('create', \App\Models\Item::class);
    $showActions = $canCreate || auth()->user()->can('items.manage');
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="animate-rise flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-brand-green/10 px-4 py-1.5">
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-green">Inventaris</span>
                </div>
                <h2 class="font-heading text-3xl font-semibold tracking-tight text-brand-dark">
                    Daftar <span class="font-light italic">barang</span>
                </h2>
            </div>
            @if ($canCreate)
                <a href="{{ route('items.create') }}" class="btn-brand">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah barang
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12" data-realtime-items data-tenant-id="{{ auth()->user()->tenant_id }}">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 space-y-6">
            @if (session('status'))
                <div role="status" class="animate-rise flex items-center gap-3 rounded-2xl border border-brand-cream bg-brand-cream/30 px-6 py-4 text-sm text-brand-green-dark">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            {{-- Banner realtime (Tahap 4b): muncul saat ada barang baru atau terhapus --}}
            <div id="items-realtime-banner" role="status" hidden
                 class="items-center justify-between gap-4 rounded-2xl border border-brand-cream bg-brand-cream/30 px-6 py-4 text-sm text-brand-green-dark">
                <span>Ada perubahan data barang. Muat ulang untuk melihat daftar terbaru.</span>
                <button type="button" id="items-realtime-reload" class="btn-brand">Muat ulang</button>
            </div>

            <div class="animate-rise bg-white overflow-hidden border border-gray-100 shadow-sm rounded-[2rem]" style="animation-delay: 80ms">
                {{-- Pencarian --}}
                <div class="border-b border-gray-100 p-6 sm:p-8">
                    <form method="GET" action="{{ route('items.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute left-5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                            <input type="search" name="search" value="{{ $search }}"
                                   placeholder="Cari SKU atau nama barang"
                                   class="field-input mt-0 rounded-full pl-12">
                        </div>

                        <button type="submit" class="btn-brand">Cari</button>

                        @if ($search !== '')
                            <a href="{{ route('items.index') }}" class="btn-ghost">Hapus pencarian</a>
                        @endif
                    </form>
                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-brand-bg text-left text-xs font-semibold uppercase tracking-widest text-gray-500">
                            <tr>
                                <th scope="col" class="px-6 py-4 sm:px-8">SKU</th>
                                <th scope="col" class="px-6 py-4">Nama barang</th>
                                <th scope="col" class="px-6 py-4 text-right">Stok</th>
                                <th scope="col" class="px-6 py-4 text-right">Harga (Rp)</th>
                                @if ($showActions)
                                    <th scope="col" class="px-6 py-4 text-right sm:px-8">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr class="animate-rise border-t border-gray-100 transition-colors hover:bg-brand-bg/60"
                                    style="animation-delay: {{ 120 + $loop->index * 40 }}ms"
                                    data-item-id="{{ $item->id }}" data-version="{{ $item->version }}">
                                    <td data-field="sku" class="whitespace-nowrap px-6 py-4 font-medium text-brand-dark sm:px-8">{{ $item->sku }}</td>
                                    <td data-field="name" class="px-6 py-4 font-light">{{ $item->name }}</td>
                                    <td data-field="quantity" class="whitespace-nowrap px-6 py-4 text-right font-light">{{ number_format($item->quantity, 0, ',', '.') }}</td>
                                    <td data-field="unit_price" class="whitespace-nowrap px-6 py-4 text-right font-light">{{ number_format((float) $item->unit_price, 2, ',', '.') }}</td>

                                    @if ($showActions)
                                        <td class="whitespace-nowrap px-6 py-4 text-right sm:px-8">
                                            <div class="flex items-center justify-end gap-2">
                                                @can('update', $item)
                                                    <a href="{{ route('items.edit', $item) }}"
                                                       class="rounded-full px-4 py-2 text-xs font-semibold text-brand-green transition-colors hover:bg-brand-green/10">
                                                        Ubah
                                                    </a>
                                                @endcan

                                                @can('delete', $item)
                                                    <form method="POST" action="{{ route('items.destroy', $item) }}"
                                                          onsubmit="return confirm('Hapus barang ini? SKU-nya belum bisa dipakai lagi.');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="rounded-full px-4 py-2 text-xs font-semibold text-red-600 transition-colors hover:bg-red-50">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr class="border-t border-gray-100">
                                    <td colspan="{{ $showActions ? 5 : 4 }}" class="px-6 py-16 text-center sm:px-8">
                                        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-brand-cream/40 text-brand-green">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                                        </div>

                                        @if ($search !== '')
                                            <p class="font-heading text-lg font-semibold text-brand-dark">Tidak ada hasil</p>
                                            <p class="mt-1 text-sm font-light text-gray-500">Tidak ada barang yang cocok dengan “{{ $search }}”.</p>
                                        @else
                                            <p class="font-heading text-lg font-semibold text-brand-dark">Belum ada barang</p>
                                            <p class="mt-1 text-sm font-light text-gray-500">Mulai dengan menambahkan barang pertama toko Anda.</p>
                                            @if ($canCreate)
                                                <a href="{{ route('items.create') }}" class="btn-brand mt-6">Tambah barang pertama</a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($items->hasPages())
                    <div class="border-t border-gray-100 px-6 py-5 sm:px-8">
                        {{ $items->links('pagination.brand') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>