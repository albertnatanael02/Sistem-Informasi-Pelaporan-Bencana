<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Memeriksa apakah pengguna memiliki peran yang sesuai.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Jika belum login menggunakan guard yang diminta.
        if (!Auth::guard($role)->check()) {
            // Jika login menggunakan peran lain, tolak akses.
            if (
                Auth::guard('admin')->check() ||
                Auth::guard('petugas')->check() ||
                Auth::guard('masyarakat')->check()
            ) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }

            // Jika belum login sama sekali, arahkan ke halaman login.
            return redirect()->route('login');
        }

        // Periksa status akun Petugas setiap kali mengakses halaman.
        if ($role === 'petugas') {
            $petugas = Auth::guard('petugas')->user();

            if (!$petugas->status_aktif) {
                Auth::guard('petugas')->logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors([
                        'username' => 'Akun petugas sudah dinonaktifkan.',
                    ]);
            }
        }

        return $next($request);
    }
}
