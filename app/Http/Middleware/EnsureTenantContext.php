<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (empty($user->tenant_id)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Akun Anda belum terhubung ke toko mana pun. Silakan hubungi pengelola.');
        }

        // Kunci konteks izin Spatie ke toko (tenant) milik user login
        app(PermissionRegistrar::class)->setPermissionsTeamId($user->tenant_id);

        return $next($request);
    }
}