<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Item;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if ($user === null || $user->tenant_id === null) {
            return false;
        }

        $item = $this->route('item'); // null saat tambah, model saat ubah

        return $item
            ? $user->can('update', $item)
            : $user->can('create', Item::class);
    }

    /**
     * tenant_id dan version tidak ada di sini: keduanya tidak boleh datang dari form.
     */
    public function rules(): array
    {
        $item = $this->route('item'); // null saat tambah, model saat ubah

        $rules = [
            'sku' => [
                'required',
                'string',
                'max:64',
                // Unik per toko. Baris yang sudah dihapus lunak ikut dihitung
                // karena unique index database juga menghitungnya.
                Rule::unique('items', 'sku')
                    ->where('tenant_id', $this->user()->tenant_id)
                    ->ignore($item?->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'unit_price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999999.99'],
        ];

        // BARU: saat mengubah, form wajib membawa versi data yang dilihat pengguna.
        if ($item) {
            $rules['version'] = ['required', 'integer', 'min:1'];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'sku' => 'SKU',
            'name' => 'Nama barang',
            'quantity' => 'Stok',
            'unit_price' => 'Harga',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'integer' => ':attribute harus berupa bilangan bulat.',
            'numeric' => ':attribute harus berupa angka.',
            'decimal' => ':attribute maksimal 2 angka di belakang koma.',
            'min.numeric' => ':attribute tidak boleh kurang dari :min.',
            'max.numeric' => ':attribute tidak boleh lebih dari :max.',
            'max.string' => ':attribute maksimal :max karakter.',
            'sku.unique' => 'SKU ini sudah dipakai di toko Anda (termasuk oleh barang yang sudah dihapus).',
            'version.required' => 'Versi data tidak terkirim. Muat ulang halaman ini lalu coba lagi.',
            'version.integer' => 'Versi data tidak valid. Muat ulang halaman ini lalu coba lagi.',
            'version.min' => 'Versi data tidak valid. Muat ulang halaman ini lalu coba lagi.',
        ];
    }
}