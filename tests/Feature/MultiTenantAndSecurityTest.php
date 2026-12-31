<?php

use App\Http\Middleware\EnsureSingleDeviceSession;
use App\Models\AuditLog;
use App\Models\DeviceTransferRequest;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

uses(RefreshDatabase::class);

function seedBasePermissions(): void
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();

    foreach (['items.view', 'items.manage', 'pos.operate', 'warehouse.operate', 'reports.view'] as $perm) {
        Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
    }
}

function makeTenantForTest(string $name, string $code): Tenant
{
    $attributes = ['name' => $name];

    if (Schema::hasColumn('tenants', 'code')) {
        $attributes['code'] = $code;
    }
    if (Schema::hasColumn('tenants', 'slug')) {
        $attributes['slug'] = strtolower($code);
    }
    if (Schema::hasColumn('tenants', 'business_type')) {
        $attributes['business_type'] = 'Warung Kelontong';
    }
    if (Schema::hasColumn('tenants', 'plan')) {
        $attributes['plan'] = 'starter';
    }
    if (Schema::hasColumn('tenants', 'subscription_status')) {
        $attributes['subscription_status'] = 'active';
    }

    $tenant = new Tenant();
    $tenant->forceFill($attributes)->save();

    return $tenant;
}

function makeOwnerForTest(Tenant $tenant, string $email): User
{
    $user = new User();
    $user->forceFill([
        'tenant_id' => $tenant->id,
        'name' => 'Owner '.$tenant->name,
        'email' => $email,
        'password' => bcrypt('password123'),
        'is_owner' => true,
        'is_active' => true,
    ])->save();

    return $user;
}

function makeEmployeeForTest(Tenant $tenant, string $name, string $token, array $permissions): User
{
    seedBasePermissions();
    setPermissionsTeamId($tenant->id);

    $role = Role::firstOrCreate([
        'name' => 'Peran '.$name,
        'guard_name' => 'web',
        'tenant_id' => $tenant->id,
    ]);
    $role->syncPermissions($permissions);

    $employee = new User();
    $employee->forceFill([
        'tenant_id' => $tenant->id,
        'name' => $name,
        'email' => null,
        'password' => null,
        'is_owner' => false,
        'login_token' => $token,
        'is_active' => true,
    ])->save();

    $employee->assignRole($role);

    return $employee;
}

function makeItemForTest(Tenant $tenant, string $sku, string $name, int $qty = 10, float $price = 5000): Item
{
    $item = new Item();
    $item->forceFill([
        'tenant_id' => $tenant->id,
        'sku' => $sku,
        'name' => $name,
        'quantity' => $qty,
        'unit_price' => $price,
        'version' => 1,
    ])->save();

    return $item;
}

test('isolasi multi-tenant: toko B tidak bisa mengakses barang atau karyawan milik toko A', function () {
    /** @var \Tests\TestCase $this */
    seedBasePermissions();

    $tenantA = makeTenantForTest('Toko A', 'TKA');
    $tenantB = makeTenantForTest('Toko B', 'TKB');

    $ownerB = makeOwnerForTest($tenantB, 'ownerb@example.com');
    $itemA = makeItemForTest($tenantA, 'SKU-A1', 'Beras Toko A', 20, 15000);
    $empA = makeEmployeeForTest($tenantA, 'Kasir A', 'TKA-KSR-1111', ['pos.operate']);

    $this->actingAs($ownerB)
        ->get(route('items.edit', $itemA))
        ->assertNotFound();

    $this->actingAs($ownerB)
        ->patch(route('manager.employees.toggle-active', $empA))
        ->assertForbidden();
});

test('isolasi permission: kasir bisa transaksi & void tetapi ditolak 403 di gudang dan halaman manager', function () {
    /** @var \Tests\TestCase $this */
    $tenant = makeTenantForTest('Toko Maju', 'TKM');
    $kasir = makeEmployeeForTest($tenant, 'Budi Kasir', 'TKM-KSR-2026', ['items.view', 'pos.operate']);
    $item = makeItemForTest($tenant, 'SKU-01', 'Kopi Sachet', 10, 3000);

    // Fokus menguji lapisan permission & transaksi (single-device diuji khusus pada test terpisah)
    $this->withoutMiddleware(EnsureSingleDeviceSession::class);

    // Akses Gudang & Manager harus 403
    $this->actingAs($kasir)
        ->get(route('warehouse.index'))
        ->assertForbidden();

    $this->actingAs($kasir)
        ->get(route('manager.audit-logs.index'))
        ->assertForbidden();

    // Transaksi POS memotong stok dengan aman
    $this->actingAs($kasir)
        ->post(route('pos.store'), [
            'items' => [
                ['item_id' => $item->id, 'qty' => 3],
            ],
            'notes' => 'Tunai',
        ])
        ->assertRedirect(route('pos.index'));

    expect($item->fresh()->quantity)->toBe(7);

    $sale = StockMovement::withoutGlobalScopes()->where('item_id', $item->id)->first();
    expect($sale)->not->toBeNull();

    // Batal (Void) mengembalikan stok dan mencatat audit log
    $this->actingAs($kasir)
        ->post(route('pos.void', $sale->reference_code), ['reason' => 'Salah input'])
        ->assertRedirect(route('pos.index'));

    expect($item->fresh()->quantity)->toBe(10);
    expect(AuditLog::withoutGlobalScopes()->where('action', 'pos.void')->exists())->toBeTrue();
});

test('modul gudang: restock menambah stok dan stock opname mencatat selisih ke audit log', function () {
    /** @var \Tests\TestCase $this */
    $tenant = makeTenantForTest('Toko Gudang', 'TKG');
    $stafGudang = makeEmployeeForTest($tenant, 'Andi Gudang', 'TKG-GDG-3030', ['items.view', 'warehouse.operate']);
    $item = makeItemForTest($tenant, 'SKU-G1', 'Gula Pasir', 10, 14000);

    $this->withoutMiddleware(EnsureSingleDeviceSession::class);

    // Staf gudang ditolak di POS
    $this->actingAs($stafGudang)
        ->get(route('pos.index'))
        ->assertForbidden();

    // Restock +5 -> 15
    $this->actingAs($stafGudang)
        ->post(route('warehouse.restock'), [
            'item_id' => $item->id,
            'qty' => 5,
            'notes' => 'Kiriman supplier',
        ])
        ->assertRedirect(route('warehouse.index'));

    expect($item->fresh()->quantity)->toBe(15);

    // Stock opname ke 12 (-3) -> masuk audit log
    $this->actingAs($stafGudang)
        ->post(route('warehouse.opname'), [
            'item_id' => $item->id,
            'actual_quantity' => 12,
            'notes' => '3 bungkus robek',
        ])
        ->assertRedirect(route('warehouse.index'));

    expect($item->fresh()->quantity)->toBe(12);
    expect(AuditLog::withoutGlobalScopes()->where('action', 'stock.opname')->exists())->toBeTrue();
});

test('single-session token: login perangkat baru ditolak saat sesi aktif, anti-spam pindah perangkat, dan middleware memutus sesi tidak cocok', function () {
    /** @var \Tests\TestCase $this */
    $tenant = makeTenantForTest('Toko Aman', 'TKA');
    $owner = makeOwnerForTest($tenant, 'owner@tokoaman.test');
    $kasir = makeEmployeeForTest($tenant, 'Siti Kasir', 'TKA-KSR-8921', ['pos.operate']);

    // Simulasikan sesi perangkat A benar-benar aktif di users dan tabel sessions
    $activeSessionId = 'sesi-perangkat-a-aktif';
    $kasir->forceFill([
        'active_session_id' => $activeSessionId,
        'active_device_id' => 'device-a',
        'active_device_name' => 'Chrome di Windows',
        'last_active_at' => now(),
    ])->save();

    if (Schema::hasTable('sessions')) {
        DB::table('sessions')->insert([
            'id' => $activeSessionId,
            'user_id' => $kasir->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0',
            'payload' => base64_encode(serialize([])),
            'last_activity' => time(),
        ]);
    }

    // 1. Middleware single.device harus menendang request yang session ID-nya tidak cocok
    $this->actingAs($kasir)
        ->get(route('dashboard'))
        ->assertRedirect(route('employee.login'));

    $this->assertGuest();

    // 2. Coba login token di perangkat B -> ditolak, kembali ke halaman login token
    $this->post(route('employee.login.verify'), ['login_token' => 'TKA-KSR-8921'])
        ->assertRedirect(route('employee.login'));

    $this->assertGuest();

    // 3. Kirim permintaan pindah perangkat
    $this->withSession(['employee_transfer_candidate_id' => $kasir->id])
        ->post(route('employee.transfer.request'), ['reason' => 'HP kasir mati'])
        ->assertRedirect(route('employee.login'));

    expect(DeviceTransferRequest::withoutGlobalScopes()->where('user_id', $kasir->id)->where('status', 'pending')->count())
        ->toBe(1);

    // 4. Anti-spam: kirim ulang saat pending tidak boleh membuat duplikat
    $this->withSession(['employee_transfer_candidate_id' => $kasir->id])
        ->post(route('employee.transfer.request'), ['reason' => 'Spam kirim ulang'])
        ->assertRedirect(route('employee.login'));

    expect(DeviceTransferRequest::withoutGlobalScopes()->where('user_id', $kasir->id)->where('status', 'pending')->count())
        ->toBe(1);

    // 5. Manager klik ACC -> sesi perangkat A dibersihkan & tercatat di audit log
    $req = DeviceTransferRequest::withoutGlobalScopes()->where('user_id', $kasir->id)->firstOrFail();

    $this->actingAs($owner)
        ->post(route('manager.device-transfers.approve', $req))
        ->assertRedirect();

    expect($kasir->fresh()->active_session_id)->toBeNull();
    expect($req->fresh()->status)->toBe('approved');
    expect(AuditLog::withoutGlobalScopes()->where('action', 'device_transfer.approved')->exists())->toBeTrue();
});