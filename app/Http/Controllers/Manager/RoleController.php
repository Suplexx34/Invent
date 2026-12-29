<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = $request->user()->tenant_id;

        $roles = Role::where('tenant_id', $tenantId)
            ->with('permissions:id,name')
            ->orderByRaw("CASE WHEN name = 'Manajer' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        $roleUserCounts = DB::table(config('permission.table_names.model_has_roles'))
            ->where('tenant_id', $tenantId)
            ->selectRaw('role_id, COUNT(*) as total')
            ->groupBy('role_id')
            ->pluck('total', 'role_id');

        return view('manager.roles.index', [
            'roles' => $roles,
            'roleUserCounts' => $roleUserCounts,
            'permissionCatalog' => Permissions::catalog(),
            'rolePresets' => Permissions::rolePresets(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tenantId = $request->user()->tenant_id;

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:60',
                Rule::notIn(['Manajer', 'manajer', 'CEO', 'ceo', 'Owner', 'owner']),
                Rule::unique('roles', 'name')
                    ->where('tenant_id', $tenantId)
                    ->where('guard_name', 'web'),
            ],
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => ['string', Rule::in(Permissions::all())],
        ], [
            'name.required' => 'Nama peran wajib diisi.',
            'name.not_in' => 'Nama peran ini dicadangkan khusus untuk pemilik toko.',
            'name.unique' => 'Peran dengan nama tersebut sudah ada di toko Anda.',
            'permissions.required' => 'Pilih minimal 1 hak akses untuk peran ini.',
            'permissions.min' => 'Pilih minimal 1 hak akses untuk peran ini.',
        ]);

        $role = Role::create([
            'tenant_id' => $tenantId,
            'name' => trim($validated['name']),
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($validated['permissions']);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        AuditLogService::record(
            action: 'role.created',
            description: "Menambahkan peran baru: {$role->name}",
            target: $role,
            newValues: [
                'name' => $role->name,
                'permissions' => $validated['permissions'],
            ]
        );

        return redirect()->route('manager.roles.index')
            ->with('status', "Peran \"{$role->name}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $tenantId = $request->user()->tenant_id;

        if ((int) $role->tenant_id !== (int) $tenantId) {
            abort(404);
        }

        if ($role->name === 'Manajer') {
            return redirect()->route('manager.roles.index')
                ->with('error', 'Peran bawaan Manajer tidak dapat diubah.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:60',
                Rule::notIn(['Manajer', 'manajer', 'CEO', 'ceo', 'Owner', 'owner']),
                Rule::unique('roles', 'name')
                    ->where('tenant_id', $tenantId)
                    ->where('guard_name', 'web')
                    ->ignore($role->id),
            ],
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => ['string', Rule::in(Permissions::all())],
        ], [
            'name.required' => 'Nama peran wajib diisi.',
            'name.unique' => 'Nama peran tersebut sudah digunakan di toko Anda.',
            'permissions.required' => 'Pilih minimal 1 hak akses untuk peran ini.',
        ]);

        $oldValues = [
            'name' => $role->name,
            'permissions' => $role->permissions->pluck('name')->values()->all(),
        ];

        $role->update(['name' => trim($validated['name'])]);
        $role->syncPermissions($validated['permissions']);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        AuditLogService::record(
            action: 'role.updated',
            description: "Memperbarui peran: {$role->name}",
            target: $role,
            oldValues: $oldValues,
            newValues: [
                'name' => $role->name,
                'permissions' => $validated['permissions'],
            ]
        );

        return redirect()->route('manager.roles.index')
            ->with('status', "Hak akses peran \"{$role->name}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, Role $role): RedirectResponse
    {
        $tenantId = $request->user()->tenant_id;

        if ((int) $role->tenant_id !== (int) $tenantId) {
            abort(404);
        }

        if ($role->name === 'Manajer') {
            return redirect()->route('manager.roles.index')
                ->with('error', 'Peran bawaan Manajer tidak dapat dihapus.');
        }

        $assignedCount = DB::table(config('permission.table_names.model_has_roles'))
            ->where('tenant_id', $tenantId)
            ->where('role_id', $role->id)
            ->count();

        if ($assignedCount > 0) {
            return redirect()->route('manager.roles.index')
                ->with('error', "Peran \"{$role->name}\" masih dipakai oleh {$assignedCount} karyawan. Pindahkan peran mereka terlebih dahulu sebelum menghapus.");
        }

        $roleName = $role->name;
        $roleId = $role->id;
        $role->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        AuditLogService::record(
            action: 'role.deleted',
            description: "Menghapus peran: {$roleName}",
            oldValues: ['id' => $roleId, 'name' => $roleName]
        );

        return redirect()->route('manager.roles.index')
            ->with('status', "Peran \"{$roleName}\" berhasil dihapus.");
    }
}