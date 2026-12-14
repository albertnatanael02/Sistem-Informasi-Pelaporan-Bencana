<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JenisBencanaController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim($request->query('cari', ''));

        $kategori_list = DB::table('kategori_bencana')
            ->orderBy('id_kategori', 'ASC')
            ->get();

        $query = DB::table('jenis_bencana as jb')
            ->join('kategori_bencana as kb', 'jb.id_kategori', '=', 'kb.id_kategori')
            ->select(
                'jb.id_jenis_bencana',
                'jb.id_kategori',
                'jb.nama_bencana',
                'jb.jika_mbg',
                'kb.nama_kategori'
            );

        if ($cari !== '') {
            $like = '%' . $cari . '%';
            $query->where(function ($q) use ($like) {
                $q->where('jb.nama_bencana', 'ILIKE', $like)
                  ->orWhere('kb.nama_kategori', 'ILIKE', $like);
            });
        }

        $daftar_jenis = $query->orderBy('jb.id_jenis_bencana', 'ASC')->get();

        return view('admin.jenis_bencana.index', compact('kategori_list', 'daftar_jenis', 'cari'));
    }

    public function store(Request $request)
    {
        $id_kategori  = (int) $request->input('id_kategori', 0);
        $nama_bencana = trim($request->input('nama_bencana', ''));
        $jika_mbg     = $request->has('jika_mbg');

        if ($id_kategori <= 0 || $nama_bencana === '') {
            return back()->withInput()->with('error', 'Harap pilih kategori dan isi nama jenis bencana!');
        }

        $exists = DB::table('jenis_bencana')
            ->whereRaw('LOWER(nama_bencana) = ?', [mb_strtolower($nama_bencana)])
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', "Gagal: Jenis bencana \"{$nama_bencana}\" sudah terdaftar!");
        }

        DB::table('jenis_bencana')->insert([
            'id_kategori'  => $id_kategori,
            'nama_bencana' => $nama_bencana,
            'jika_mbg'     => $jika_mbg,
        ]);

        return redirect()->route('admin.jenis-bencana.index')
            ->with('success', 'Jenis bencana baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $id_jenis_bencana = (int) $id;
        $id_kategori      = (int) $request->input('id_kategori', 0);
        $nama_bencana     = trim($request->input('nama_bencana', ''));
        $jika_mbg         = $request->has('jika_mbg');

        if ($id_jenis_bencana <= 0 || $id_kategori <= 0 || $nama_bencana === '') {
            return back()->with('error', 'Data perubahan tidak lengkap!');
        }

        $exists = DB::table('jenis_bencana')
            ->where('id_jenis_bencana', '!=', $id_jenis_bencana)
            ->whereRaw('LOWER(nama_bencana) = ?', [mb_strtolower($nama_bencana)])
            ->exists();

        if ($exists) {
            return back()->with('error', "Gagal update: Nama bencana \"{$nama_bencana}\" sudah digunakan!");
        }

        DB::table('jenis_bencana')
            ->where('id_jenis_bencana', $id_jenis_bencana)
            ->update([
                'id_kategori'  => $id_kategori,
                'nama_bencana' => $nama_bencana,
                'jika_mbg'     => $jika_mbg,
            ]);

        return redirect()->route('admin.jenis-bencana.index')
            ->with('success', 'Data jenis bencana berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $id_jenis_bencana = (int) $id;

        try {
            $deleted = DB::table('jenis_bencana')
                ->where('id_jenis_bencana', $id_jenis_bencana)
                ->delete();

            if (!$deleted) {
                return back()->with('error', 'Data jenis bencana tidak ditemukan.');
            }

            return redirect()->route('admin.jenis-bencana.index')
                ->with('success', 'Jenis bencana berhasil dihapus!');
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') {
                return back()->with('error', 'Gagal menghapus: Jenis bencana ini sudah dipakai pada riwayat laporan bencana.');
            }
            return back()->with('error', 'Terjadi kesalahan saat menghapus: ' . $e->getMessage());
        }
    }
}