<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use App\Services\OperationalAuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public const TYPE_RESTOCK = 'restock';
    public const TYPE_ADJUSTMENT = 'adjustment';

    public function __construct(
        private readonly OperationalAuditLogger $auditLogger
    ) {}

    public function index(Request $request): View
    {
        $tenantId = $request->user()->tenant_id;

        $items = Item::query()
            ->where('tenant_id', $tenantId)
            ->orderBy('name')
            ->get(['id', 'sku', 'name', 'quantity', 'unit_price']);

        $movements = StockMovement::query()
            ->where('tenant_id', $tenantId)
            ->whereIn('type', [self::TYPE_RESTOCK, self::TYPE_ADJUSTMENT])
            ->with(['item', 'user'])
            ->latest()
            ->paginate(20);

        return view('warehouse.index', compact('items', 'movements'));
    }

    public function restock(Request $request): RedirectResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $validated = $request->validate([
            'item_id' => [
                'required',
                'integer',
                Rule::exists('items', 'id')->where(fn ($q) => $q
                    ->where('tenant_id', $tenantId)
                    ->whereNull('deleted_at')),
            ],
            'qty' => ['required', 'integer', 'min:1'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'item_id.required' => 'Barang wajib dipilih.',
            'item_id.exists' => 'Barang tidak valid untuk toko ini.',
            'qty.required' => 'Jumlah barang masuk wajib diisi.',
            'qty.min' => 'Jumlah barang masuk minimal 1.',
        ]);

        $referenceCode = 'RST-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        $itemName = '';

        DB::transaction(function () use ($tenantId, $user, $validated, $referenceCode, &$itemName) {
            $item = Item::query()
                ->where('tenant_id', $tenantId)
                ->where('id', $validated['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $qtyBefore = (int) $item->quantity;
            $qtyAdd = (int) $validated['qty'];
            $qtyAfter = $qtyBefore + $qtyAdd;
            $unitCost = isset($validated['unit_cost']) && $validated['unit_cost'] !== ''
                ? (float) $validated['unit_cost']
                : (float) $item->unit_price;

            $item->forceFill([
                'quantity' => $qtyAfter,
                'version' => ((int) $item->version) + 1,
            ])->save();

            $movement = new StockMovement();
            $movement->forceFill([
                'tenant_id' => $tenantId,
                'item_id' => $item->id,
                'user_id' => $user->id,
                'type' => self::TYPE_RESTOCK,
                'qty_before' => $qtyBefore,
                'qty_change' => $qtyAdd,
                'qty_after' => $qtyAfter,
                'unit_price' => $unitCost,
                'total_amount' => $unitCost * $qtyAdd,
                'reference_code' => $referenceCode,
                'notes' => $validated['notes'] ?: 'Barang masuk (Restock)',
            ])->save();

            $itemName = $item->name;
        });

        return redirect()
            ->route('warehouse.index')
            ->with('success', "Restock {$itemName} (+{$validated['qty']}) berhasil dicatat ({$referenceCode}).");
    }

    public function opname(Request $request): RedirectResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $validated = $request->validate([
            'item_id' => [
                'required',
                'integer',
                Rule::exists('items', 'id')->where(fn ($q) => $q
                    ->where('tenant_id', $tenantId)
                    ->whereNull('deleted_at')),
            ],
            'actual_quantity' => ['required', 'integer', 'min:0'],
            'notes' => ['required', 'string', 'max:255'],
        ], [
            'item_id.required' => 'Barang wajib dipilih.',
            'item_id.exists' => 'Barang tidak valid untuk toko ini.',
            'actual_quantity.required' => 'Jumlah stok fisik hasil hitung wajib diisi.',
            'actual_quantity.min' => 'Stok fisik tidak boleh negatif.',
            'notes.required' => 'Alasan penyesuaian stok (Stock Opname) wajib diisi.',
        ]);

        $referenceCode = 'OPN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        $summaryText = '';

        DB::transaction(function () use ($request, $tenantId, $user, $validated, $referenceCode, &$summaryText) {
            $item = Item::query()
                ->where('tenant_id', $tenantId)
                ->where('id', $validated['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $qtyBefore = (int) $item->quantity;
            $qtyAfter = (int) $validated['actual_quantity'];
            $qtyChange = $qtyAfter - $qtyBefore;

            if ($qtyChange === 0) {
                throw ValidationException::withMessages([
                    'actual_quantity' => "Stok fisik {$item->name} sudah sama dengan stok sistem ({$qtyBefore}). Tidak ada penyesuaian.",
                ]);
            }

            $item->forceFill([
                'quantity' => $qtyAfter,
                'version' => ((int) $item->version) + 1,
            ])->save();

            $movement = new StockMovement();
            $movement->forceFill([
                'tenant_id' => $tenantId,
                'item_id' => $item->id,
                'user_id' => $user->id,
                'type' => self::TYPE_ADJUSTMENT,
                'qty_before' => $qtyBefore,
                'qty_change' => $qtyChange,
                'qty_after' => $qtyAfter,
                'unit_price' => (float) $item->unit_price,
                'total_amount' => abs($qtyChange) * (float) $item->unit_price,
                'reference_code' => $referenceCode,
                'notes' => $validated['notes'],
            ])->save();

            $signedDiff = $qtyChange > 0 ? "+{$qtyChange}" : (string) $qtyChange;

            $this->auditLogger->log(
                $request,
                'stock.opname',
                "Stock opname {$item->name} ({$item->sku}): {$qtyBefore} -> {$qtyAfter} ({$signedDiff}). Alasan: {$validated['notes']}",
                'Item',
                $item->id,
                ['quantity' => $qtyBefore],
                ['quantity' => $qtyAfter, 'qty_change' => $qtyChange, 'reference_code' => $referenceCode]
            );

            $summaryText = "{$item->name}: {$qtyBefore} → {$qtyAfter} ({$signedDiff})";
        });

        return redirect()
            ->route('warehouse.index')
            ->with('success', "Stock Opname berhasil dicatat ({$summaryText}).");
    }
}