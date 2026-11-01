<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthenticate
{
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

        if (!$roleName || strtolower($roleName) !== 'admin') {
            Auth::guard('web')->logout();
            return redirect()->route('admin-nuris')
                ->withErrors(['login' => 'Akun ini tidak memiliki akses admin.']);
        }

        return $next($request);
    }
}
