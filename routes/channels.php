<?php

use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('tenants.{tenantId}.items', function (User $user, $tenantId) {
    // 1. User harus punya toko.
    if ($user->tenant_id === null) {
        return false;
    }

    // 2. Nomor toko di nama channel harus sama dengan toko user (dibandingkan sebagai teks).
    if ((string) $user->tenant_id !== (string) $tenantId) {
        return false;
    }

    // 3. User harus boleh melihat daftar barang (Kasir, Staf Gudang, Manajer).
    return $user->can('viewAny', Item::class);
});