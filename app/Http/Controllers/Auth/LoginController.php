<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // If already logged in, redirect to appropriate dashboard
        if (Session::has('role')) {
            return $this->redirectToDashboard(Session::get('role'));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        // 1. Check Admin
        $admin = DB::table('admin')->where('username', $username)->first();
        if ($admin && Hash::check($password, $admin->password_hash)) {
            Session::put([
                'role' => 'admin',
                'user_id' => $admin->id_admin,
                'username' => $admin->username,
                'name' => $admin->nama_admin,
            ]);

            return $this->redirectToDashboard('admin');
        }

        // 2. Check Petugas
        $petugas = DB::table('petugas')
            ->where('username', $username)
            ->where('status_aktif', 1)
            ->first();
        if ($petugas && Hash::check($password, $petugas->password_hash)) {
            Session::put([
                'role' => 'petugas',
                'user_id' => $petugas->id_petugas,
                'username' => $petugas->username,
                'name' => $petugas->nama_petugas,
                'id_desa' => $petugas->id_desa,
            ]);

            return $this->redirectToDashboard('petugas');
        }

        // 3. Check Masyarakat
        $masyarakat = DB::table('masyarakat')->where('username', $username)->first();
        if ($masyarakat && Hash::check($password, $masyarakat->password_hash)) {
            Session::put([
                'role' => 'masyarakat',
                'user_id' => $masyarakat->id_masyarakat,
                'username' => $masyarakat->username,
                'name' => $masyarakat->nama_masyarakat,
                'id_desa' => $masyarakat->id_desa,
            ]);

            return $this->redirectToDashboard('masyarakat');
        }

        return back()->withErrors([
            'username' => 'Username atau kata sandi salah.',
        ])->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        Session::flush();

        return redirect()->route('login');
    }

    private function redirectToDashboard(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'masyarakat' => redirect()->route('masyarakat.dashboard'),
            default => redirect()->route('login'),
        };
    }
}
