<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Kasir (POS) — Penjualan
            </h2>
            <div class="text-sm bg-emerald-50 border border-emerald-200 text-emerald-800 px-3 py-1 rounded-lg font-medium">
                Omzet Hari Ini: Rp {{ number_format((float) $todayTotal, 0, ',', '.') }}
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Flash & Validation Messages --}}
            @if (session('success'))
                <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Workspace POS (Katalog + Keranjang) --}}
            <div x-data="posApp(@js($items))" class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                {{-- Daftar Barang (Kiri) --}}
                <div class="lg:col-span-7 bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <h3 class="text-base font-semibold text-gray-900">Pilih Barang</h3>
                        <input type="text" x-model="search" placeholder="Cari nama atau SKU..."
                            class="w-full sm:w-64 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[460px] overflow-y-auto pr-1">
                        <template x-for="item in filteredItems" :key="item.id">
                            <div class="border rounded-lg p-3 flex flex-col justify-between transition"
                                :class="item.quantity > 0 ? 'border-gray-200 hover:border-indigo-300 bg-white' : 'border-gray-100 bg-gray-50 opacity-60'">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <span class="font-semibold text-sm text-gray-900" x-text="item.name"></span>
                                        <span class="text-xs px-2 py-0.5 rounded-full font-medium shrink-0"
                                            :class="item.quantity > 0 ? 'bg-indigo-50 text-indigo-700' : 'bg-red-100 text-red-700'"
                                            x-text="'Stok: ' + item.quantity"></span>
                                    </div>
                                    <div class="text-xs text-gray-400 font-mono mt-0.5" x-text="item.sku"></div>
                                </div>
                                <div class="mt-3 flex items-center justify-between">
                                    <span class="text-sm font-bold text-gray-800" x-text="formatRupiah(item.unit_price)"></span>
                                    <button type="button" @click="addToCart(item)" :disabled="item.quantity <= 0"
                                        class="px-3 py-1 rounded-md text-xs font-semibold transition"
                                        :class="item.quantity > 0 ? 'bg-gray-900 hover:bg-gray-800 text-white' : 'bg-gray-200 text-gray-400 cursor-not-allowed'">
                                        + Tambah
                                    </button>
                                </div>
                            </div>
                        </template>

                        <div x-show="filteredItems.length === 0" class="col-span-full text-center py-8 text-sm text-gray-500">
                            Barang tidak ditemukan.
                        </div>
                    </div>
                </div>

                {{-- Keranjang Penjualan (Kanan) --}}
                <div class="lg:col-span-5 bg-white shadow-sm sm:rounded-lg p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-base font-semibold text-gray-900">Keranjang Transaksi</h3>
                            <button type="button" x-show="cart.length > 0" @click="cart = []"
                                class="text-xs text-red-600 hover:underline">
                                Kosongkan
                            </button>
                        </div>

                        <div x-show="cart.length === 0" class="py-10 text-center text-sm text-gray-400 border border-dashed border-gray-200 rounded-lg">
                            Klik <strong>+ Tambah</strong> pada barang di sebelah kiri untuk memulai transaksi.
                        </div>

                        <div x-show="cart.length > 0" class="space-y-3 max-h-[300px] overflow-y-auto pr-1">
                            <template x-for="(row, index) in cart" :key="row.id">
                                <div class="p-3 rounded-lg border border-gray-200 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="font-medium text-sm text-gray-900 truncate" x-text="row.name"></div>
                                        <div class="text-xs text-gray-500" x-text="formatRupiah(row.unit_price) + ' × ' + row.qty"></div>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <button type="button" @click="decrement(index)"
                                            class="w-7 h-7 rounded border border-gray-300 text-gray-700 hover:bg-gray-100 text-sm font-bold">-</button>
                                        <input type="number" min="1" :max="row.maxQty" x-model.number="row.qty"
                                            @change="clampQty(index)"
                                            class="w-14 text-center rounded border-gray-300 text-xs py-1">
                                        <button type="button" @click="increment(index)"
                                            class="w-7 h-7 rounded border border-gray-300 text-gray-700 hover:bg-gray-100 text-sm font-bold">+</button>
                                        <button type="button" @click="remove(index)"
                                            class="text-xs text-red-500 hover:text-red-700 ml-1">✕</button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('pos.store') }}" class="mt-6 pt-4 border-t border-gray-200 space-y-4">
                        @csrf
                        <template x-for="(row, index) in cart" :key="'input-' + row.id">
                            <div>
                                <input type="hidden" :name="`items[${index}][item_id]`" :value="row.id">
                                <input type="hidden" :name="`items[${index}][qty]`" :value="row.qty">
                            </div>
                        </template>

                        <div>
                            <label for="pos_notes" class="block text-xs font-medium text-gray-600 mb-1">Catatan Transaksi (opsional)</label>
                            <input id="pos_notes" name="notes" type="text" maxlength="255"
                                placeholder="Misal: Pembayaran tunai / QRIS"
                                class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        <div class="flex items-center justify-between text-base font-bold text-gray-900">
                            <span>Total Bayar</span>
                            <span class="text-lg text-emerald-700" x-text="formatRupiah(grandTotal)"></span>
                        </div>

                        <button type="submit" :disabled="cart.length === 0"
                            class="w-full py-2.5 px-4 rounded-md text-sm font-semibold transition"
                            :class="cart.length > 0 ? 'bg-emerald-600 hover:bg-emerald-700 text-white' : 'bg-gray-200 text-gray-400 cursor-not-allowed'">
                            Simpan Transaksi &amp; Potong Stok
                        </button>
                    </form>
                </div>
            </div>

            {{-- Riwayat Transaksi Kasir Terakhir --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Riwayat Transaksi Terakhir</h3>

                @if ($groupedTransactions->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada transaksi penjualan yang tercatat.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($groupedTransactions as $refCode => $rows)
                            @php
                                $first = $rows->first();
                                $txTotal = $rows->sum('total_amount');
                                $isVoided = in_array($refCode, $voidedRefs, true);
                            @endphp
                            <div x-data="{ openVoid: false }" class="border rounded-lg p-4 {{ $isVoided ? 'bg-gray-50 border-gray-200' : 'border-gray-200' }}">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-mono text-sm font-semibold text-gray-900">{{ $refCode }}</span>
                                            @if ($isVoided)
                                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                                    Dibatalkan (Void)
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                                    Selesai
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-gray-500 mt-1">
                                            Kasir: <strong>{{ $first->user?->name ?? '-' }}</strong>
                                            • {{ $first->created_at?->format('d M Y, H:i') }}
                                            @if ($first->notes)
                                                • Catatan: {{ $first->notes }}
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-sm font-bold {{ $isVoided ? 'line-through text-gray-400' : 'text-gray-900' }}">
                                            Rp {{ number_format((float) $txTotal, 0, ',', '.') }}
                                        </span>
                                        @if (! $isVoided)
                                            <button type="button" @click="openVoid = !openVoid"
                                                class="px-2.5 py-1 rounded text-xs font-medium border border-red-300 text-red-700 hover:bg-red-50 transition">
                                                Batal (Void)
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <ul class="mt-2 pt-2 border-t border-gray-100 text-xs text-gray-600 space-y-1">
                                    @foreach ($rows as $row)
                                        <li class="flex justify-between">
                                            <span>{{ $row->item?->name ?? 'Barang dihapus' }} ({{ abs((int) $row->qty_change) }} pcs)</span>
                                            <span>Rp {{ number_format((float) $row->total_amount, 0, ',', '.') }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                @if (! $isVoided)
                                    <form x-show="openVoid" x-cloak method="POST" action="{{ route('pos.void', $refCode) }}"
                                        class="mt-3 pt-3 border-t border-red-100 flex flex-col sm:flex-row gap-2">
                                        @csrf
                                        <input type="text" name="reason" maxlength="200" required
                                            placeholder="Masukkan alasan pembatalan transaksi..."
                                            class="flex-1 rounded-md border-red-300 text-xs focus:border-red-500 focus:ring-red-500">
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-md bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                                            Konfirmasi Void &amp; Kembalikan Stok
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>

    <script>
        function posApp(items) {
            return {
                items: items,
                search: '',
                cart: [],
                get filteredItems() {
                    const q = this.search.trim().toLowerCase();
                    if (!q) return this.items;
                    return this.items.filter(i =>
                        i.name.toLowerCase().includes(q) || i.sku.toLowerCase().includes(q)
                    );
                },
                get grandTotal() {
                    return this.cart.reduce((sum, r) => sum + (Number(r.unit_price) * Number(r.qty)), 0);
                },
                addToCart(item) {
                    if (item.quantity <= 0) return;
                    const existing = this.cart.find(c => c.id === item.id);
                    if (existing) {
                        if (existing.qty < item.quantity) existing.qty++;
                    } else {
                        this.cart.push({
                            id: item.id,
                            name: item.name,
                            unit_price: Number(item.unit_price),
                            qty: 1,
                            maxQty: Number(item.quantity),
                        });
                    }
                },
                increment(index) {
                    if (this.cart[index].qty < this.cart[index].maxQty) {
                        this.cart[index].qty++;
                    }
                },
                decrement(index) {
                    if (this.cart[index].qty > 1) {
                        this.cart[index].qty--;
                    } else {
                        this.remove(index);
                    }
                },
                clampQty(index) {
                    let row = this.cart[index];
                    if (!row.qty || row.qty < 1) row.qty = 1;
                    if (row.qty > row.maxQty) row.qty = row.maxQty;
                },
                remove(index) {
                    this.cart.splice(index, 1);
                },
                formatRupiah(val) {
                    return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
                }
            };
        }
    </script>
</x-app-layout>