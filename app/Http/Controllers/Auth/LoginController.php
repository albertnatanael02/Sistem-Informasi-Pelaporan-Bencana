<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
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
     * Memproses login Masyarakat.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $masyarakat = Masyarakat::where('username', $credentials['username'])->first();

        if (
            !$masyarakat ||
            empty($masyarakat->password_hash) ||
            !Hash::check($credentials['password'], $masyarakat->password_hash)
        ) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => 'Username atau password salah.',
                ]);
        }

        Auth::guard('masyarakat')->login($masyarakat);

        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Anda berhasil login sebagai Masyarakat.');
    }

    /**
     * Logout Masyarakat.
     */
    public function logout(Request $request)
    {
        Auth::guard('masyarakat')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda berhasil logout.');
    }
}