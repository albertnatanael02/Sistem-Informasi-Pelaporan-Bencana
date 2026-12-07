<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim($request->query('cari', ''));

        $query = DB::table('masyarakat');

        if ($cari !== '') {
            $like = '%' . $cari . '%';
            $query->where(function ($q) use ($like) {
                $q->where('nama_masyarakat', 'ILIKE', $like)
                  ->orWhere('nik', 'ILIKE', $like)
                  ->orWhere('username', 'ILIKE', $like);
            });
        }

        $daftar_user = $query->orderBy('id_masyarakat', 'DESC')->get();

       return view('admin.pengguna.aturpengguna', compact('daftar_user', 'cari'));
    }

    public function store(Request $request)
    {
        $nik             = trim($request->input('nik', ''));
        $nama_masyarakat = trim($request->input('nama_masyarakat', ''));

        if ($nik === '' || $nama_masyarakat === '') {
            return back()->withInput()->with('error', 'Harap lengkapi NIK dan Nama Lengkap!');
        }

        if (!preg_match('/^[0-9]{16}$/', $nik)) {
            return back()->withInput()->with('error', 'Format NIK tidak valid! NIK wajib terdiri dari 16 digit angka.');
        }

        $exists = DB::table('masyarakat')
            ->where('nik', $nik)
            ->orWhere('username', $nik)
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', "Gagal: NIK {$nik} sudah terdaftar pada akun lain!");
        }

        $auto_password = Hash::make($nik);

        try {
            DB::table('masyarakat')->insert([
                'nama_masyarakat' => $nama_masyarakat,
                'username'        => $nik,
                'password_hash'   => $auto_password,
                'nik'             => $nik,
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23502') {
                $default_desa = DB::table('desa_wilayah')->orderBy('id_desa', 'ASC')->value('id_desa');
                DB::table('masyarakat')->insert([
                    'id_desa'         => $default_desa,
                    'nama_masyarakat' => $nama_masyarakat,
                    'username'        => $nik,
                    'password_hash'   => $auto_password,
                    'nik'             => $nik,
                ]);
            } else {
                return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.masyarakat.index')
            ->with('success', 'User masyarakat berhasil didaftarkan! (Password awal otomatis sama dengan NIK)');
    }

    public function update(Request $request, $id)
    {
        $id_masyarakat   = (int) $id;
        $nik             = trim($request->input('nik', ''));
        $nama_masyarakat = trim($request->input('nama_masyarakat', ''));

        if ($id_masyarakat <= 0 || $nik === '' || $nama_masyarakat === '') {
            return back()->with('error', 'Data edit tidak lengkap!');
        }

        if (!preg_match('/^[0-9]{16}$/', $nik)) {
            return back()->with('error', 'Format NIK tidak valid! Wajib 16 digit angka.');
        }

        $exists = DB::table('masyarakat')
            ->where('id_masyarakat', '!=', $id_masyarakat)
            ->where(function ($q) use ($nik) {
                $q->where('nik', $nik)->orWhere('username', $nik);
            })
            ->exists();

        if ($exists) {
            return back()->with('error', "Gagal update: NIK {$nik} sudah digunakan akun lain!");
        }

        DB::table('masyarakat')
            ->where('id_masyarakat', $id_masyarakat)
            ->update([
                'nik'             => $nik,
                'username'        => $nik,
                'nama_masyarakat' => $nama_masyarakat,
            ]);

        return redirect()->route('admin.masyarakat.index')
            ->with('success', 'Data masyarakat berhasil diperbarui!');
    }

    public function resetPassword($id)
    {
        $warga = DB::table('masyarakat')->where('id_masyarakat', (int) $id)->first();

        if ($warga) {
            $nik_target = $warga->nik ?? $warga->username;
            DB::table('masyarakat')
                ->where('id_masyarakat', (int) $id)
                ->update(['password_hash' => Hash::make($nik_target)]);
        }

        return redirect()->route('admin.masyarakat.index')
            ->with('success', 'Password masyarakat berhasil direset kembali sesuai NIK!');
    }
    public function destroy($id)
    {
        $id_masyarakat = (int) $id;

        try {
            $deleted = DB::table('masyarakat')
                ->where('id_masyarakat', $id_masyarakat)
                ->delete();

            if (!$deleted) {
                return back()->with('error', 'Data masyarakat tidak ditemukan.');
            }

            return redirect()->route('admin.masyarakat.index')
                ->with('success', 'Akun masyarakat berhasil dihapus permanen!');
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') {
                return back()->with('error', 'Gagal menghapus: Akun masyarakat ini sudah memiliki riwayat laporan bencana di sistem.');
            }
            return back()->with('error', 'Terjadi kesalahan saat menghapus: ' . $e->getMessage());
        }
    }
}