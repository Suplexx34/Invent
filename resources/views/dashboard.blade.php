@php
    $threshold = $lowStockThreshold;

    $cards = [
        [
            'label' => 'Total barang',
            'value' => number_format($stats['total_items'], 0, ',', '.'),
            'size' => 'text-3xl',
            'hint' => 'jenis barang aktif',
            'tone' => 'bg-brand-green/10 text-brand-green',
            'icon' => 'm21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        ],
        [
            'label' => 'Total stok',
            'value' => number_format($stats['total_stock'], 0, ',', '.'),
            'size' => 'text-3xl',
            'hint' => 'jumlah unit semua barang',
            'tone' => 'bg-brand-cream/50 text-brand-brown',
            'icon' => 'm20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z',
        ],
        [
            'label' => 'Nilai stok',
            'value' => 'Rp '.number_format($stats['stock_value'], 0, ',', '.'),
            'size' => 'text-2xl',
            'hint' => 'stok × harga satuan',
            'tone' => 'bg-brand-green/10 text-brand-green',
            'icon' => 'rp',
        ],
        [
            'label' => 'Stok menipis',
            'value' => number_format($stats['low_stock'], 0, ',', '.'),
            'size' => 'text-3xl',
            'hint' => $stats['low_stock'] > 0 ? "stok {$threshold} atau kurang" : 'semua stok masih aman',
            'tone' => $stats['low_stock'] > 0 ? 'bg-red-50 text-red-600' : 'bg-brand-green/10 text-brand-green',
            'icon' => 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z',
        ],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="animate-rise flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-brand-green/10 px-4 py-1.5">
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-green">Dashboard</span>
                </div>
                <h2 class="font-heading text-3xl font-semibold tracking-tight text-brand-dark">
                    Halo, <span class="font-light italic">{{ $firstName }}</span>
                </h2>
                @if ($tenant)
                    <p class="mt-2 text-sm font-light text-gray-500">
                        Ringkasan stok <span class="font-medium text-brand-dark">{{ $tenant->name }}</span>
                    </p>
                @endif
            </div>

            @can('items.create')
                <a href="{{ route('items.create') }}" class="btn-brand">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah barang
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 space-y-6">

            {{-- Kartu statistik --}}
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($cards as $card)
                    <div class="animate-rise group rounded-[2rem] border border-gray-100 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg"
                         style="animation-delay: {{ $loop->index * 80 }}ms">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-500">{{ $card['label'] }}</p>
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ $card['tone'] }} transition-transform duration-300 group-hover:scale-110">
                                @if ($card['icon'] === 'rp')
                                    <span class="text-sm font-bold">Rp</span>
                                @else
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" /></svg>
                                @endif
                            </div>
                        </div>
                        <p class="mt-6 break-words font-heading {{ $card['size'] }} font-semibold tracking-tight text-brand-dark">{{ $card['value'] }}</p>
                        <p class="mt-1 text-xs font-light text-gray-500">{{ $card['hint'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="grid gap-6 lg:grid-cols-12">
                {{-- Barang terbaru --}}
                <section class="animate-rise overflow-hidden rounded-[2rem] border border-gray-100 bg-white shadow-sm lg:col-span-7" style="animation-delay: 360ms">
                    <div class="flex items-center justify-between gap-4 px-6 py-5 sm:px-8">
                        <div>
                            <h3 class="font-heading text-lg font-semibold tracking-tight text-brand-dark">Barang terbaru</h3>
                            <p class="text-xs font-light text-gray-500">5 barang yang terakhir ditambahkan</p>
                        </div>
                        <a href="{{ route('items.index') }}" class="group inline-flex items-center gap-1.5 text-xs font-semibold text-brand-green transition-colors hover:text-brand-green-dark">
                            Lihat semua
                            <svg class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                        </a>
                    </div>

                    @forelse ($recentItems as $item)
                        <div class="flex items-center justify-between gap-4 border-t border-gray-100 px-6 py-4 transition-colors hover:bg-brand-bg/60 sm:px-8">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-brand-dark">{{ $item->name }}</p>
                                <p class="text-xs font-light text-gray-500">{{ $item->sku }} · {{ $item->created_at->locale('id')->diffForHumans() }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-sm font-medium text-brand-dark">
                                    {{ number_format($item->quantity, 0, ',', '.') }}
                                    <span class="text-xs font-light text-gray-500">stok</span>
                                </p>
                                <p class="text-xs font-light text-gray-500">Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="border-t border-gray-100 px-6 py-14 text-center sm:px-8">
                            <p class="font-heading text-base font-semibold text-brand-dark">Belum ada barang</p>
                            <p class="mt-1 text-sm font-light text-gray-500">Barang yang Anda tambahkan akan muncul di sini.</p>
                            @can('items.create')
                                <a href="{{ route('items.create') }}" class="btn-brand mt-6">Tambah barang pertama</a>
                            @endcan
                        </div>
                    @endforelse
                </section>

                {{-- Perlu restock --}}
                <section class="animate-rise overflow-hidden rounded-[2rem] border border-gray-100 bg-white shadow-sm lg:col-span-5" style="animation-delay: 440ms">
                    <div class="px-6 py-5 sm:px-8">
                        <h3 class="font-heading text-lg font-semibold tracking-tight text-brand-dark">Perlu restock</h3>
                        <p class="text-xs font-light text-gray-500">Barang dengan stok {{ $threshold }} atau kurang</p>
                    </div>

                    @forelse ($lowStockItems as $item)
                        <div class="flex items-center justify-between gap-4 border-t border-gray-100 px-6 py-4 transition-colors hover:bg-brand-bg/60 sm:px-8">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-brand-dark">{{ $item->name }}</p>
                                <p class="text-xs font-light text-gray-500">{{ $item->sku }}</p>
                            </div>
                            @if ($item->quantity === 0)
                                <span class="shrink-0 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">Habis</span>
                            @else
                                <span class="shrink-0 rounded-full bg-brand-cream/50 px-3 py-1 text-xs font-semibold text-brand-brown">
                                    Sisa {{ number_format($item->quantity, 0, ',', '.') }}
                                </span>
                            @endif
                        </div>
                    @empty
                        <div class="border-t border-gray-100 px-6 py-14 text-center sm:px-8">
                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-brand-green/10 text-brand-green">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            </div>
                            <p class="font-heading text-base font-semibold text-brand-dark">
                                {{ $stats['total_items'] === 0 ? 'Belum ada data' : 'Semua stok aman' }}
                            </p>
                            <p class="mt-1 text-sm font-light text-gray-500">
                                {{ $stats['total_items'] === 0 ? 'Tambahkan barang untuk mulai memantau stok.' : 'Tidak ada barang yang hampir habis.' }}
                            </p>
                        </div>
                    @endforelse

                    @if ($stats['low_stock'] > $lowStockItems->count())
                        <div class="border-t border-gray-100 px-6 py-4 text-xs font-light text-gray-500 sm:px-8">
                            + {{ $stats['low_stock'] - $lowStockItems->count() }} barang lain juga menipis
                        </div>
                    @endif
                </section>
            </div>

            @can('items.create')
                {{-- Banner aksi cepat --}}
                <div class="animate-rise relative overflow-hidden rounded-[2.5rem] border border-white/10 bg-gradient-to-br from-brand-green via-brand-dark to-gray-900 p-10 sm:p-12" style="animation-delay: 520ms">
                    <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand-cream/25 blur-3xl"></div>
                    <div class="absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>

                    <div class="relative grid items-center gap-8 lg:grid-cols-12">
                        <div class="lg:col-span-8">
                            <h3 class="font-heading text-3xl font-semibold tracking-tight text-white sm:text-4xl">
                                Stok baru masuk hari ini?
                            </h3>
                            <p class="mt-4 max-w-2xl text-lg font-light leading-relaxed text-white/70">
                                Catat barang dan jumlahnya sekarang supaya angka di dashboard selalu akurat.
                            </p>
                        </div>

                        <div class="flex flex-col gap-4 sm:flex-row lg:col-span-4 lg:flex-col lg:items-end">
                            <a href="{{ route('items.create') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-cream px-8 py-4 text-sm font-semibold text-brand-green shadow-[0_0_30px_rgba(232,217,181,0.25)] transition-all duration-300 hover:scale-105 hover:bg-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                Tambah barang
                            </a>
                            <a href="{{ route('items.index') }}"
                               class="glass-card inline-flex items-center justify-center gap-2 rounded-full px-8 py-4 text-sm font-semibold text-white transition-all duration-300 hover:bg-white/20">
                                Kelola barang
                            </a>
                        </div>
                    </div>
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>