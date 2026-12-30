<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gudang — Barang Masuk (Restock) &amp; Stock Opname
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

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

            {{-- Form Restock & Stock Opname --}}
            <div x-data="warehouseApp(@js($items))" class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Card 1: Barang Masuk (Restock) --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-1">Barang Masuk (Restock)</h3>
                    <p class="text-xs text-gray-500 mb-4">Menambah stok barang dari supplier atau pengiriman masuk.</p>

                    <form method="POST" action="{{ route('warehouse.restock') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="restock_item_id" class="block text-sm font-medium text-gray-700">Pilih Barang</label>
                            <select id="restock_item_id" name="item_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">-- Pilih Barang --</option>
                                @foreach ($items as $item)
                                    <option value="{{ $item->id }}" @selected(old('item_id') == $item->id)>
                                        {{ $item->name }} ({{ $item->sku }}) — Stok: {{ $item->quantity }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="restock_qty" class="block text-sm font-medium text-gray-700">Jumlah Masuk</label>
                                <input id="restock_qty" name="qty" type="number" min="1" required
                                    placeholder="Contoh: 20"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            </div>
                            <div>
                                <label for="unit_cost" class="block text-sm font-medium text-gray-700">Harga Beli Satuan (opsional)</label>
                                <input id="unit_cost" name="unit_cost" type="number" min="0" step="0.01"
                                    placeholder="Kosongkan = harga satuan"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            </div>
                        </div>

                        <div>
                            <label for="restock_notes" class="block text-sm font-medium text-gray-700">Catatan / Supplier (opsional)</label>
                            <input id="restock_notes" name="notes" type="text" maxlength="255"
                                placeholder="Misal: Kiriman Supplier A / No. SJ-102"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 px-4 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                            + Catat Barang Masuk
                        </button>
                    </form>
                </div>

                {{-- Card 2: Stock Opname (Penyesuaian Stok Manual) --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-1">Stock Opname (Penyesuaian Stok)</h3>
                    <p class="text-xs text-gray-500 mb-4">Menyesuaikan stok sistem dengan hasil hitung fisik. Setiap opname otomatis masuk ke Audit Log.</p>

                    <form method="POST" action="{{ route('warehouse.opname') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="opname_item_id" class="block text-sm font-medium text-gray-700">Pilih Barang</label>
                            <select id="opname_item_id" name="item_id" x-model="opnameItemId" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm">
                                <option value="">-- Pilih Barang --</option>
                                @foreach ($items as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->name }} ({{ $item->sku }}) — Stok Sistem: {{ $item->quantity }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Stok Sistem Saat Ini</label>
                                <div class="mt-1 px-3 py-2 rounded-md bg-gray-100 text-sm font-semibold text-gray-800"
                                    x-text="selectedOpnameItem ? selectedOpnameItem.quantity : '-'"></div>
                            </div>
                            <div>
                                <label for="actual_quantity" class="block text-sm font-medium text-gray-700">Stok Fisik Hasil Hitung</label>
                                <input id="actual_quantity" name="actual_quantity" type="number" min="0"
                                    x-model="actualQty" required placeholder="Masukkan jumlah fisik"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm">
                            </div>
                        </div>

                        <div x-show="selectedOpnameItem && actualQty !== ''" x-cloak
                            class="p-3 rounded-md text-xs font-medium"
                            :class="opnameDiff === 0 ? 'bg-gray-100 text-gray-600' : (opnameDiff > 0 ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800')">
                            Selisih Penyesuaian:
                            <strong x-text="opnameDiff > 0 ? '+' + opnameDiff : opnameDiff"></strong>
                        </div>

                        <div>
                            <label for="opname_notes" class="block text-sm font-medium text-gray-700">Alasan Penyesuaian (wajib)</label>
                            <input id="opname_notes" name="notes" type="text" maxlength="255" required
                                placeholder="Misal: Barang rusak/kadaluarsa atau selisih hitung fisik"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm">
                        </div>

                        <button type="submit"
                            class="w-full py-2.5 px-4 rounded-md bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold transition">
                            Simpan Penyesuaian Stock Opname
                        </button>
                    </form>
                </div>
            </div>

            {{-- Riwayat Pergerakan Gudang --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Riwayat Restock &amp; Stock Opname</h3>

                @if ($movements->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada riwayat aktivitas gudang.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Waktu &amp; Ref</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Jenis</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Barang</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Perubahan Stok</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Petugas &amp; Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($movements as $m)
                                    <tr>
                                        <td class="px-4 py-3 text-xs text-gray-600 whitespace-nowrap">
                                            <div class="font-mono font-semibold text-gray-900">{{ $m->reference_code }}</div>
                                            <div>{{ $m->created_at?->format('d M Y, H:i') }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if ($m->type === 'restock')
                                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Restock</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Stock Opname</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-gray-900">{{ $m->item?->name ?? 'Barang dihapus' }}</div>
                                            <div class="text-xs text-gray-400 font-mono">{{ $m->item?->sku }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-xs">
                                            <span class="text-gray-500">{{ $m->qty_before }} → {{ $m->qty_after }}</span>
                                            <span class="ml-1 font-bold {{ $m->qty_change >= 0 ? 'text-emerald-700' : 'text-red-700' }}">
                                                ({{ $m->qty_change >= 0 ? '+' . $m->qty_change : $m->qty_change }})
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-600">
                                            <div class="font-medium text-gray-800">{{ $m->user?->name ?? '-' }}</div>
                                            <div>{{ $m->notes ?: '-' }}</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $movements->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    <script>
        function warehouseApp(items) {
            return {
                items: items,
                opnameItemId: '',
                actualQty: '',
                get selectedOpnameItem() {
                    if (!this.opnameItemId) return null;
                    return this.items.find(i => String(i.id) === String(this.opnameItemId)) || null;
                },
                get opnameDiff() {
                    if (!this.selectedOpnameItem || this.actualQty === '') return 0;
                    return Number(this.actualQty) - Number(this.selectedOpnameItem.quantity);
                }
            };
        }
    </script>
</x-app-layout>