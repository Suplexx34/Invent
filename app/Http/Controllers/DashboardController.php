<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    /** Barang dengan stok sampai angka ini dianggap menipis. */
    private const LOW_STOCK_THRESHOLD = 10;

    public function __invoke(Request $request): View
    {
        Gate::authorize('viewAny', Item::class); 

        $user = $request->user();
        $threshold = self::LOW_STOCK_THRESHOLD;

        // Satu query agregat. TenantScope dan soft delete otomatis ikut,
        // jadi angka ini hanya menghitung barang aktif milik toko yang login.
        $row = Item::query()
            ->selectRaw('COUNT(*) AS total_items')
            ->selectRaw('COALESCE(SUM(quantity), 0) AS total_stock')
            ->selectRaw('COALESCE(SUM(quantity * unit_price), 0) AS stock_value')
            ->selectRaw('COALESCE(SUM(quantity <= ?), 0) AS low_stock', [$threshold])
            ->first();

        $stats = [
            'total_items' => (int) $row->total_items,
            'total_stock' => (int) $row->total_stock,
            'stock_value' => (float) $row->stock_value,
            'low_stock' => (int) $row->low_stock,
        ];

        $lowStockItems = Item::query()
            ->where('quantity', '<=', $threshold)
            ->orderBy('quantity')
            ->orderBy('name')
            ->limit(5)
            ->get(['id', 'sku', 'name', 'quantity']);

        $recentItems = Item::query()
            ->latest()
            ->latest('id')
            ->limit(5)
            ->get(['id', 'sku', 'name', 'quantity', 'unit_price', 'created_at']);

        // Model Tenant tidak memakai TenantScope, jadi aman dicari langsung.
        $tenant = $user->tenant_id ? Tenant::find($user->tenant_id) : null;

        return view('dashboard', [
            'firstName' => Str::before($user->name, ' '),
            'tenant' => $tenant,
            'stats' => $stats,
            'lowStockThreshold' => $threshold,
            'lowStockItems' => $lowStockItems,
            'recentItems' => $recentItems,
        ]);
    }
}