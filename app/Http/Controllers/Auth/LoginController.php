<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Petugas;
use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Memproses login Admin, Petugas, dan Masyarakat.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $username = $credentials['username'];
        $password = $credentials['password'];

        // Cari username pada ketiga tabel.
        $admin = Admin::where('username', $username)->first();
        $petugas = Petugas::where('username', $username)->first();
        $masyarakat = Masyarakat::where('username', $username)->first();

        $accounts = collect([
            ['guard' => 'admin', 'user' => $admin],
            ['guard' => 'petugas', 'user' => $petugas],
            ['guard' => 'masyarakat', 'user' => $masyarakat],
        ])->filter(function ($account) {
            return $account['user'] !== null;
        })->values();

        // Username tidak boleh ambigu antarperan.
        if ($accounts->count() > 1) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => 'Username terdaftar pada lebih dari satu peran. Hubungi administrator.',
                ]);
        }

        if ($accounts->isEmpty()) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => 'Username atau password salah.',
                ]);
        }

        $account = $accounts->first();
        $user = $account['user'];
        $guard = $account['guard'];

        // Petugas yang dinonaktifkan tidak boleh login.
        if ($guard === 'petugas' && !$user->status_aktif) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => 'Akun petugas sedang dinonaktifkan.',
                ]);
        }

        // Pastikan password tersedia dan cocok dengan hash database.
        if (
            empty($user->password_hash) ||
            !Hash::check($password, $user->password_hash)
        ) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => 'Username atau password salah.',
                ]);
        }

        // Bersihkan sesi autentikasi peran sebelumnya.
        Auth::guard('web')->logout();
        Auth::guard('admin')->logout();
        Auth::guard('petugas')->logout();
        Auth::guard('masyarakat')->logout();

        // Login menggunakan guard sesuai peran.
        Auth::guard($guard)->login($user);

        // Gunakan guard yang sesuai untuk request berikutnya.
        Auth::shouldUse($guard);

        $request->session()->regenerate();

        // Arahkan pengguna sesuai perannya.
        if ($guard === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($guard === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        return redirect()->route('home');
    }

    /**
     * Logout semua peran.
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('admin')->logout();
        Auth::guard('petugas')->logout();
        Auth::guard('masyarakat')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda berhasil logout.');
    }
}
