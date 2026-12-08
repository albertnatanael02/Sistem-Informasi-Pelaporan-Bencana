<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\QueryException;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $idAdmin      = session('id_user') ?? session('id_admin') ?? auth()->id();
        $namaAdmin    = trim($request->input('nama_admin', ''));
        $username     = trim($request->input('username', ''));
        $passwordBaru = $request->input('password_baru', '');

        if (!$idAdmin) {
            return back()->with('error', 'Sesi administrator tidak ditemukan. Silakan login ulang.');
        }

        if ($namaAdmin === '' || $username === '') {
            return back()->with('error', 'Nama lengkap dan username administrator wajib diisi!');
        }

        $dataUpdate = [
            'nama_admin' => $namaAdmin,
            'username'   => $username,
        ];

        // Password hanya diubah jika kolom password baru diisi
        if ($passwordBaru !== '') {
            if (strlen($passwordBaru) < 6) {
                return back()->with('error', 'Password baru minimal 6 karakter!');
            }
            $dataUpdate['password_hash'] = Hash::make($passwordBaru);
        }

        try {
            DB::table('admin')
                ->where('id_admin', $idAdmin)
                ->update($dataUpdate);

            // Perbarui nama & username di session agar langsung berubah di topbar
            session([
                'nama'     => $namaAdmin,
                'username' => $username,
            ]);

            return back()->with('success', 'Profil & akun administrator berhasil diperbarui!');
        } catch (QueryException $e) {
            if ($e->getCode() === '23505') {
                return back()->with('error', "Gagal: Username '{$username}' sudah digunakan!");
            }
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}