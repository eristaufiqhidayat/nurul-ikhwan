<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureFullAdmin
{
    /**
     * Dipasang di semua modul admin SELAIN modul layar TV (jadwal sholat,
     * laporan keuangan, galeri kegiatan). Role "tv" akan ditolak (403) di sini,
     * sementara role "admin" tetap diteruskan seperti biasa.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('web')->user();
        $roleName = optional($user?->role)->name;

        if (!$roleName || strtolower($roleName) !== 'admin') {
            abort(403, 'Role Anda hanya memiliki akses ke modul Layar TV.');
        }

        return $next($request);
    }
}
