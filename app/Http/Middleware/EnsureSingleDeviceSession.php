<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSingleDeviceSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_owner) {
            $currentSessionId = $request->session()->getId();

            if (! $user->is_active || $user->active_session_id !== $currentSessionId) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('employee.login')
                    ->with('error', 'Sesi Anda telah berakhir karena token dinonaktifkan atau dipindahkan ke perangkat lain.');
            }

            if (! $user->last_active_at || $user->last_active_at->lt(now()->subMinute())) {
                $user->forceFill(['last_active_at' => now()])->saveQuietly();
            }
        }

        return $next($request);
    }
}