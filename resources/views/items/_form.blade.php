{{-- Field dipakai bersama oleh create dan edit. Butuh $item dan $submitLabel. --}}
<div>
    <label for="sku" class="field-label">SKU</label>
    <input id="sku" name="sku" type="text" value="{{ old('sku', $item->sku) }}"
           required autofocus maxlength="64" autocomplete="off" placeholder="Contoh: A-1"
           class="field-input @error('sku') border-red-300 focus:border-red-400 focus:ring-red-200 @enderror">
    <x-input-error :messages="$errors->get('sku')" class="mt-2" />
</div>

<div>
    <label for="name" class="field-label">Nama barang</label>
    <input id="name" name="name" type="text" value="{{ old('name', $item->name) }}"
           required maxlength="255" autocomplete="off" placeholder="Contoh: Beras 5 kg"
           class="field-input @error('name') border-red-300 focus:border-red-400 focus:ring-red-200 @enderror">
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="quantity" class="field-label">Stok</label>
        <input id="quantity" name="quantity" type="number" value="{{ old('quantity', $item->quantity) }}"
               required min="0" step="1" inputmode="numeric"
               class="field-input @error('quantity') border-red-300 focus:border-red-400 focus:ring-red-200 @enderror">
        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
    </div>

    <div>
        <label for="unit_price" class="field-label">Harga satuan</label>
        <div class="relative mt-2">
            <span class="pointer-events-none absolute left-5 top-1/2 -translate-y-1/2 text-sm font-medium text-gray-400">Rp</span>
            <input id="unit_price" name="unit_price" type="number" value="{{ old('unit_price', $item->unit_price) }}"
                   required min="0" step="0.01" inputmode="decimal"
                   class="field-input mt-0 pl-12 @error('unit_price') border-red-300 focus:border-red-400 focus:ring-red-200 @enderror">
        </div>
        <x-input-error :messages="$errors->get('unit_price')" class="mt-2" />
    </div>
</div>

<div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
    <button type="submit" class="btn-brand">{{ $submitLabel }}</button>
    <a href="{{ route('items.index') }}" class="btn-ghost">Batal</a>
</div>