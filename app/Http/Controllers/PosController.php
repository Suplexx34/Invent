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

class PosController extends Controller
{
    public const TYPE_SALE = 'sale';
    public const TYPE_VOID = 'void';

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

        $recentSales = StockMovement::query()
            ->where('tenant_id', $tenantId)
            ->where('type', self::TYPE_SALE)
            ->with(['item', 'user'])
            ->latest()
            ->limit(60)
            ->get();

        $groupedTransactions = $recentSales
            ->groupBy('reference_code')
            ->take(15);

        $saleRefCodes = $groupedTransactions->keys()->filter()->all();
        $voidRefTargets = array_map(fn (string $ref) => 'VOID-' . $ref, $saleRefCodes);

        $voidedRefs = StockMovement::query()
            ->where('tenant_id', $tenantId)
            ->whereIn('reference_code', $voidRefTargets)
            ->pluck('reference_code')
            ->map(fn (string $ref) => Str::after($ref, 'VOID-'))
            ->all();

        $todayTotal = StockMovement::query()
            ->where('tenant_id', $tenantId)
            ->where('type', self::TYPE_SALE)
            ->whereDate('created_at', today())
            ->whereNotIn('reference_code', array_map(fn ($r) => $r, $voidedRefs))
            ->sum('total_amount');

        return view('pos.index', compact(
            'items',
            'groupedTransactions',
            'voidedRefs',
            'todayTotal'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => [
                'required',
                'integer',
                Rule::exists('items', 'id')->where(fn ($q) => $q
                    ->where('tenant_id', $tenantId)
                    ->whereNull('deleted_at')),
            ],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'items.required' => 'Keranjang penjualan masih kosong.',
            'items.min' => 'Tambahkan minimal 1 barang untuk dijual.',
            'items.*.item_id.exists' => 'Barang yang dipilih tidak valid.',
            'items.*.qty.min' => 'Jumlah barang minimal 1.',
        ]);

        // Gabungkan qty jika barang yang sama dipilih lebih dari sekali
        $requestedQuantities = [];
        foreach ($validated['items'] as $row) {
            $id = (int) $row['item_id'];
            $requestedQuantities[$id] = ($requestedQuantities[$id] ?? 0) + (int) $row['qty'];
        }
        ksort($requestedQuantities);

        $referenceCode = 'POS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        $grandTotal = 0;

        DB::transaction(function () use ($tenantId, $user, $requestedQuantities, $validated, $referenceCode, &$grandTotal) {
            $lockedItems = Item::query()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', array_keys($requestedQuantities))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($requestedQuantities as $itemId => $qty) {
                $item = $lockedItems->get($itemId);

                if (! $item) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu barang tidak ditemukan di toko ini.',
                    ]);
                }

                if ($item->quantity < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$item->name} tidak mencukupi (tersedia: {$item->quantity}, diminta: {$qty}).",
                    ]);
                }
            }

            foreach ($requestedQuantities as $itemId => $qty) {
                $item = $lockedItems->get($itemId);
                $qtyBefore = (int) $item->quantity;
                $qtyAfter = $qtyBefore - $qty;
                $unitPrice = (float) $item->unit_price;
                $lineTotal = $unitPrice * $qty;
                $grandTotal += $lineTotal;

                $item->forceFill([
                    'quantity' => $qtyAfter,
                    'version' => ((int) $item->version) + 1,
                ])->save();

                $movement = new StockMovement();
                $movement->forceFill([
                    'tenant_id' => $tenantId,
                    'item_id' => $item->id,
                    'user_id' => $user->id,
                    'type' => self::TYPE_SALE,
                    'qty_before' => $qtyBefore,
                    'qty_change' => -$qty,
                    'qty_after' => $qtyAfter,
                    'unit_price' => $unitPrice,
                    'total_amount' => $lineTotal,
                    'reference_code' => $referenceCode,
                    'notes' => $validated['notes'] ?? null,
                ])->save();
            }
        });

        $formattedTotal = number_format($grandTotal, 0, ',', '.');

        return redirect()
            ->route('pos.index')
            ->with('success', "Transaksi {$referenceCode} berhasil dicatat (Total: Rp {$formattedTotal}).");
    }

    public function void(Request $request, string $referenceCode): RedirectResponse
    {
        $user = $request->user();
        $tenantId = $user->tenant_id;

        if (! Str::startsWith($referenceCode, 'POS-')) {
            return back()->with('error', 'Kode transaksi tidak valid.');
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:200'],
        ]);

        $voidRef = 'VOID-' . $referenceCode;
        $reason = $validated['reason'] ?: 'Pembatalan transaksi kasir';
        $restoredSummary = [];

        DB::transaction(function () use ($request, $tenantId, $user, $referenceCode, $voidRef, $reason, &$restoredSummary) {
            $alreadyVoided = StockMovement::query()
                ->where('tenant_id', $tenantId)
                ->where('reference_code', $voidRef)
                ->lockForUpdate()
                ->exists();

            if ($alreadyVoided) {
                throw ValidationException::withMessages([
                    'void' => "Transaksi {$referenceCode} sudah pernah dibatalkan.",
                ]);
            }

            $saleMovements = StockMovement::query()
                ->where('tenant_id', $tenantId)
                ->where('type', self::TYPE_SALE)
                ->where('reference_code', $referenceCode)
                ->lockForUpdate()
                ->get();

            if ($saleMovements->isEmpty()) {
                throw ValidationException::withMessages([
                    'void' => "Transaksi {$referenceCode} tidak ditemukan.",
                ]);
            }

            $itemIds = $saleMovements->pluck('item_id')->unique()->sort()->values()->all();

            $lockedItems = Item::withTrashed()
                ->where('tenant_id', $tenantId)
                ->whereIn('id', $itemIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($saleMovements as $sale) {
                $item = $lockedItems->get($sale->item_id);
                if (! $item) {
                    continue;
                }

                $restoreQty = abs((int) $sale->qty_change);
                $qtyBefore = (int) $item->quantity;
                $qtyAfter = $qtyBefore + $restoreQty;

                $item->forceFill([
                    'quantity' => $qtyAfter,
                    'version' => ((int) $item->version) + 1,
                ])->save();

                $movement = new StockMovement();
                $movement->forceFill([
                    'tenant_id' => $tenantId,
                    'item_id' => $item->id,
                    'user_id' => $user->id,
                    'type' => self::TYPE_VOID,
                    'qty_before' => $qtyBefore,
                    'qty_change' => $restoreQty,
                    'qty_after' => $qtyAfter,
                    'unit_price' => $sale->unit_price,
                    'total_amount' => $sale->total_amount,
                    'reference_code' => $voidRef,
                    'notes' => Str::limit("Batal {$referenceCode}: {$reason}", 255, ''),
                ])->save();

                $restoredSummary[] = [
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'restored_qty' => $restoreQty,
                    'qty_before' => $qtyBefore,
                    'qty_after' => $qtyAfter,
                ];
            }

            $this->auditLogger->log(
                $request,
                'pos.void',
                "Membatalkan transaksi {$referenceCode}. Alasan: {$reason}",
                'StockMovement',
                $saleMovements->first()->id,
                ['reference_code' => $referenceCode],
                ['void_reference' => $voidRef, 'restored_items' => $restoredSummary]
            );
        });

        return redirect()
            ->route('pos.index')
            ->with('success', "Transaksi {$referenceCode} berhasil dibatalkan dan stok telah dikembalikan.");
    }
}