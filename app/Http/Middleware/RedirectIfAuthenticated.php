<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Mengalihkan pengguna yang sudah login.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika Admin sudah login.
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        // Jika Petugas sudah login.
        if (Auth::guard('petugas')->check()) {
            return redirect()->route('petugas.dashboard');
        }

        // Jika Masyarakat sudah login.
        if (Auth::guard('masyarakat')->check()) {
            return redirect()->route('home');
        }

        // Jika belum login, lanjutkan ke halaman.
        return $next($request);
    }
}
