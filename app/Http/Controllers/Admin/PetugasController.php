<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use Illuminate\Database\QueryException;

class PetugasController extends Controller
{
    public function index(Request $request)
    {
        $provinsi_list = DB::table('provinsi')
            ->selectRaw('MIN(id_provinsi) AS id_provinsi, nama_provinsi')
            ->groupBy('nama_provinsi')
            ->orderBy('nama_provinsi', 'ASC')
            ->get();

        $cari = trim($request->query('cari', ''));

        $query = DB::table('petugas as p')
            ->join('desa_wilayah as d', 'p.id_desa', '=', 'd.id_desa')
            ->join('kecamatan as kec', 'd.id_kecamatan', '=', 'kec.id_kecamatan')
            ->join('kabupaten_kota as kab', 'kec.id_kabupaten_kota', '=', 'kab.id_kabupaten_kota')
            ->join('provinsi as prov', 'kab.id_provinsi', '=', 'prov.id_provinsi')
            ->select(
                'p.*',
                'd.nama_desa',
                'd.id_kecamatan',
                'kec.nama_kecamatan',
                'kec.id_kabupaten_kota',
                'kab.nama_kabupaten_kota',
                'kab.jenis_wilayah',
                'kab.id_provinsi',
                'prov.nama_provinsi'
            );

        if ($cari !== '') {
            $like = '%' . $cari . '%';
            $query->where(function ($q) use ($like) {
                $q->where('p.nama_petugas', 'ILIKE', $like)
                  ->orWhere('p.username', 'ILIKE', $like)
                  ->orWhere('d.nama_desa', 'ILIKE', $like)
                  ->orWhere('kec.nama_kecamatan', 'ILIKE', $like)
                  ->orWhere('kab.nama_kabupaten_kota', 'ILIKE', $like)
                  ->orWhere('prov.nama_provinsi', 'ILIKE', $like);
            });
        }

        $daftar_petugas = $query->orderBy('p.id_petugas', 'DESC')->get();

        return view('admin.petugas.index', compact('provinsi_list', 'daftar_petugas', 'cari'));
    }

    public function store(Request $request)
    {
        $username_petugas = trim($request->input('username', ''));
        $nama_petugas     = trim($request->input('nama_petugas', ''));
        $id_desa          = (int) $request->input('id_desa', 0);

        if ($username_petugas === '' || $nama_petugas === '' || $id_desa <= 0) {
            return back()->withInput()->with('error', 'Harap lengkapi semua data dan pilih wilayah hingga tingkat Desa/Kelurahan!');
        }

        $exists = DB::table('petugas')->where('username', $username_petugas)->exists();
        if ($exists) {
            return back()->withInput()->with('error', "Gagal: Username / NIP {$username_petugas} sudah terdaftar!");
        }

        DB::table('petugas')->insert([
            'id_desa'       => $id_desa,
            'nama_petugas'  => $nama_petugas,
            'username'      => $username_petugas,
            'password_hash' => Hash::make($username_petugas),
            'status_aktif'  => true,
        ]);

        return redirect()->route('admin.petugas.index')->with('success', 'Petugas baru berhasil didaftarkan!');
    }

    public function update(Request $request, $id)
    {
        $id_petugas       = (int) $id;
        $username_petugas = trim($request->input('username', ''));
        $nama_petugas     = trim($request->input('nama_petugas', ''));
        $id_desa          = (int) $request->input('id_desa', 0);
        $status_aktif     = $request->input('status_aktif') === '1';

        if ($id_petugas <= 0 || $username_petugas === '' || $nama_petugas === '' || $id_desa <= 0) {
            return back()->with('error', 'Data perubahan tidak valid. Pastikan wilayah hingga Desa terisi!');
        }

        $exists = DB::table('petugas')
            ->where('username', $username_petugas)
            ->where('id_petugas', '!=', $id_petugas)
            ->exists();

        if ($exists) {
            return back()->with('error', "Gagal: Username / NIP {$username_petugas} sudah dipakai petugas lain!");
        }

        DB::table('petugas')
            ->where('id_petugas', $id_petugas)
            ->update([
                'username'     => $username_petugas,
                'nama_petugas' => $nama_petugas,
                'id_desa'      => $id_desa,
                'status_aktif' => $status_aktif,
            ]);

        return redirect()->route('admin.petugas.index')->with('success', 'Data dan penempatan petugas berhasil diperbarui!');
    }

    public function toggleStatus(Request $request, $id)
    {
        $status_baru = $request->input('status_baru') === '1';

        DB::table('petugas')
            ->where('id_petugas', (int) $id)
            ->update(['status_aktif' => $status_baru]);

        return redirect()->route('admin.petugas.index')->with('success', 'Status keaktifan petugas berhasil diubah!');
    }

    public function resetPassword($id)
    {
        $petugas = DB::table('petugas')->where('id_petugas', (int) $id)->first();

        if ($petugas) {
            DB::table('petugas')
                ->where('id_petugas', (int) $id)
                ->update(['password_hash' => Hash::make($petugas->username)]);
        }

        return redirect()->route('admin.petugas.index')->with('success', 'Password petugas berhasil direset menjadi sama dengan Username/NIP-nya!');
    }
    // Tambahkan method ini di dalam class PetugasController (misalnya di bawah resetPassword):
    public function destroy($id)
    {
        $id_petugas = (int) $id;

        try {
            $deleted = DB::table('petugas')
                ->where('id_petugas', $id_petugas)
                ->delete();

            if (!$deleted) {
                return back()->with('error', 'Data petugas tidak ditemukan.');
            }

            return redirect()->route('admin.petugas.index')
                ->with('success', 'Akun petugas berhasil dihapus permanen!');
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') {
                return back()->with('error', 'Gagal menghapus: Petugas ini sudah tercatat menangani laporan bencana. Ubah statusnya menjadi Nonaktif saja.');
            }
            return back()->with('error', 'Terjadi kesalahan saat menghapus: ' . $e->getMessage());
        }
    }

    public function ajaxWilayah(Request $request)
    {
        $tipe = $request->query('tipe');
        $id   = (int) $request->query('id', 0);

        if ($tipe === 'kabupaten') {
            $prov = DB::table('provinsi')->where('id_provinsi', $id)->first();
            if (!$prov) {
                return response()->json([]);
            }
            $provIds = DB::table('provinsi')->where('nama_provinsi', $prov->nama_provinsi)->pluck('id_provinsi');
            $data = DB::table('kabupaten_kota')
                ->whereIn('id_provinsi', $provIds)
                ->orderBy('nama_kabupaten_kota', 'ASC')
                ->get(['id_kabupaten_kota', 'nama_kabupaten_kota', 'jenis_wilayah']);
            return response()->json($data);
        }

        if ($tipe === 'kecamatan') {
            $data = DB::table('kecamatan')
                ->where('id_kabupaten_kota', $id)
                ->orderBy('nama_kecamatan', 'ASC')
                ->get(['id_kecamatan', 'nama_kecamatan']);
            return response()->json($data);
        }

        if ($tipe === 'desa') {
            $data = DB::table('desa_wilayah')
                ->where('id_kecamatan', $id)
                ->orderBy('nama_desa', 'ASC')
                ->get(['id_desa', 'nama_desa']);
            return response()->json($data);
        }

        return response()->json([]);
    }
}