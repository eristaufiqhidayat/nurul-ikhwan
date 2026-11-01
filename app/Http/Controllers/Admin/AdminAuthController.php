<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\AdminAuthenticate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->to($this->homeUrlFor(Auth::guard('web')->user()));
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['login' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $user = Auth::guard('web')->user();
        $roleName = optional($user->role)->name;

        if (!$roleName || !in_array(strtolower($roleName), AdminAuthenticate::ALLOWED_ROLES, true)) {
            Auth::guard('web')->logout();
            return back()
                ->withErrors(['login' => 'Akun ini tidak memiliki akses admin.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->homeUrlFor($user));
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin-nuris');
    }

    /**
     * Role "tv" diarahkan ke modul Jadwal Sholat (dashboard & modul lain
     * khusus role "admin"). Role "admin" diarahkan ke dashboard seperti biasa.
     */
    private function homeUrlFor($user): string
    {
        $roleName = strtolower(optional($user->role)->name ?? '');

        return $roleName === 'tv'
            ? route('admin.jadwal-sholat.index')
            : route('admin.dashboard');
    }
}
