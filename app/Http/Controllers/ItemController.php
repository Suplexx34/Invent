<?php

namespace App\Http\Controllers;

use App\Events\ItemChanged;
use App\Http\Requests\ItemRequest;
use App\Models\Item;
use App\Services\OperationalAuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function __construct(
        private readonly OperationalAuditLogger $auditLogger
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Item::class);

        $search = trim((string) $request->query('search', ''));

        // TenantScope otomatis membatasi query ke toko user yang login.
        $items = Item::query()
            ->when($search !== '', function ($query) use ($search) {
                // Karakter khusus LIKE (% dan _) di-escape agar dicari apa adanya.
                $like = '%'.addcslashes($search, '\\%_').'%';

                // Dibungkus closure supaya OR tidak lepas dari filter toko.
                $query->where(function ($q) use ($like) {
                    $q->where('sku', 'like', $like)
                        ->orWhere('name', 'like', $like);
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('items.index', compact('items', 'search'));
    }

    public function create(Request $request): View
    {
        abort_if($request->user()->tenant_id === null, 403, 'Akun ini belum terhubung ke toko.');
        Gate::authorize('create', Item::class);

        return view('items.create', [
            'item' => new Item(['quantity' => 0, 'unit_price' => 0]),
        ]);
    }

    public function store(ItemRequest $request): RedirectResponse
    {
        // tenant_id diisi trait BelongsToTenant, version memakai default database (1).
        $item = Item::create($request->validated());

        // refresh(): ambil ulang dari database supaya kolom version (default 1) ikut terisi.
        $this->broadcastChange($item->refresh(), 'created');

        return redirect()
            ->route('items.index')
            ->with('status', "Barang \"{$item->name}\" berhasil ditambahkan.");
    }

    // {item} di-bind lewat TenantScope: barang toko lain menghasilkan 404.
    public function edit(Item $item): View
    {
        Gate::authorize('update', $item);

        return view('items.edit', compact('item'));
    }

    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
        $data = $request->validated();

        // version hanya "tanda" untuk pengecekan, tidak pernah disimpan dari form.
        $expectedVersion = (int) $data['version'];
        unset($data['version']);

        // Satu perintah UPDATE. Syarat "version = ?" membuat simpanan hanya berhasil kalau
        // tidak ada yang mengubah barang sejak form dibuka. TenantScope dan soft delete
        // otomatis ikut membatasi query ini.
        $affected = Item::query()
            ->whereKey($item->getKey())
            ->where('version', $expectedVersion)
            ->update($data + ['version' => DB::raw('version + 1')]);

        if ($affected === 1) {
            // Ambil data terbaru (versi baru) lalu kabari layar lain.
            // Barang bisa saja sudah dihapus pengguna lain, jadi cek null.
            $fresh = Item::query()->find($item->getKey());

            if ($fresh !== null) {
                $this->broadcastChange($fresh, 'updated');
            }

            return redirect()
                ->route('items.index')
                ->with('status', "Barang \"{$data['name']}\" berhasil diperbarui.");
        }

        // 0 baris: versi tidak cocok (konflik), atau barang baru saja dihapus.
        $latest = Item::query()->find($item->getKey());

        abort_if($latest === null, 404);

        // 'version' sengaja tidak ikut di-flash, supaya form berikutnya memakai versi terbaru.
        return redirect()
            ->route('items.edit', $latest)
            ->withInput($request->only('sku', 'name', 'quantity', 'unit_price'))
            ->with('conflict', $this->conflictRows($data, $latest));
    }

    public function destroy(Request $request, Item $item): RedirectResponse
    {
        Gate::authorize('delete', $item);

        $snapshot = [
            'sku' => $item->sku,
            'name' => $item->name,
            'quantity' => $item->quantity,
            'unit_price' => $item->unit_price,
        ];

        DB::transaction(function () use ($request, $item, $snapshot) {
            $item->delete(); // soft delete

            $this->auditLogger->log(
                $request,
                'item.deleted',
                "Menghapus barang {$item->name} (SKU: {$item->sku}, stok terakhir: {$item->quantity}).",
                'Item',
                $item->id,
                $snapshot,
                null
            );
        });

        $this->broadcastChange($item, 'deleted');

        return redirect()
            ->route('items.index')
            ->with('status', "Barang \"{$item->name}\" dihapus.");
    }

    /** Kabari layar lain. Kegagalan (misalnya Reverb mati) tidak boleh menggagalkan simpanan. */
    private function broadcastChange(Item $item, string $action): void
    {
        try {
            event(ItemChanged::fromItem($item, $action));
        } catch (\Throwable $e) {
            report($e); // dicatat di storage/logs/laravel.log
        }
    }

    /** Bandingkan isian pengguna dengan data terbaru. Hanya kolom yang berbeda yang dikembalikan. */
    private function conflictRows(array $mine, Item $latest): array
    {
        $fields = [
            'sku' => 'SKU',
            'name' => 'Nama barang',
            'quantity' => 'Stok',
            'unit_price' => 'Harga satuan',
        ];

        $rows = [];

        foreach ($fields as $field => $label) {
            $yours = $mine[$field];
            $theirs = $latest->{$field};

            // Angka dibandingkan sebagai angka, jadi "16000" dan "16000.00" dianggap sama.
            $same = in_array($field, ['quantity', 'unit_price'], true)
                ? (float) $yours === (float) $theirs
                : (string) $yours === (string) $theirs;

            if ($same) {
                continue;
            }

            $rows[] = [
                'label' => $label,
                'mine' => $this->formatConflictValue($field, $yours),
                'latest' => $this->formatConflictValue($field, $theirs),
            ];
        }

        return $rows;
    }

    private function formatConflictValue(string $field, mixed $value): string
    {
        return match ($field) {
            'quantity' => number_format((int) $value, 0, ',', '.'),
            'unit_price' => 'Rp '.number_format((float) $value, 2, ',', '.'),
            default => (string) $value,
        };
    }
}