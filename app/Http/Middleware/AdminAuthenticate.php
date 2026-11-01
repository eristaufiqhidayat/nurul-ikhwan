<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthenticate
{
    /**
     * Role yang boleh masuk ke area /admin sama sekali.
     * "admin"  = akses penuh ke semua modul.
     * "tv"     = hanya boleh akses modul layar TV (dibatasi lagi oleh middleware admin.only
     *            di routes/web.php untuk modul-modul selain TV).
     */
    public const ALLOWED_ROLES = ['admin', 'tv'];

    /**
     * Protect the /admin backoffice. Uses the "web" session guard,
     * completely separate from the "api" (JWT) guard used by routes/api.php.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('admin-nuris');
        }

        $user = Auth::guard('web')->user();
        $roleName = optional($user->role)->name;

        if (!$roleName || !in_array(strtolower($roleName), self::ALLOWED_ROLES, true)) {
            Auth::guard('web')->logout();
            return redirect()->route('admin-nuris')
                ->withErrors(['login' => 'Akun ini tidak memiliki akses admin.']);
        }

        return $next($request);
    }
}
