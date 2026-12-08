<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WilayahController extends Controller
{
    public function index(Request $request)
    {
        $stat_prov = DB::table('provinsi')->count();
        $stat_kab  = DB::table('kabupaten_kota')->count();
        $stat_kec  = DB::table('kecamatan')->count();
        $stat_desa = DB::table('desa_wilayah')->count();

        $provinsi_list = DB::table('provinsi')
            ->selectRaw('MIN(id_provinsi) AS id_provinsi, nama_provinsi')
            ->groupBy('nama_provinsi')
            ->orderBy('nama_provinsi', 'ASC')
            ->get();

        $cari = trim($request->query('cari', ''));

        $query = DB::table('desa_wilayah as d')
            ->join('kecamatan as kec', 'd.id_kecamatan', '=', 'kec.id_kecamatan')
            ->join('kabupaten_kota as kab', 'kec.id_kabupaten_kota', '=', 'kab.id_kabupaten_kota')
            ->join('provinsi as prov', 'kab.id_provinsi', '=', 'prov.id_provinsi')
            ->leftJoin('petugas as p', function ($join) {
                $join->on('p.id_desa', '=', 'd.id_desa')
                     ->where('p.status_aktif', '=', true);
            })
            ->select(
                'd.id_desa',
                'd.nama_desa',
                'kec.nama_kecamatan',
                'kab.jenis_wilayah',
                'kab.nama_kabupaten_kota',
                'prov.nama_provinsi',
                DB::raw('COUNT(p.id_petugas) AS jumlah_petugas')
            )
            ->groupBy(
                'd.id_desa',
                'd.nama_desa',
                'kec.nama_kecamatan',
                'kab.jenis_wilayah',
                'kab.nama_kabupaten_kota',
                'prov.nama_provinsi'
            );

        if ($cari !== '') {
            $like = '%' . $cari . '%';
            $query->where(function ($q) use ($like) {
                $q->where('d.nama_desa', 'ILIKE', $like)
                  ->orWhere('kec.nama_kecamatan', 'ILIKE', $like)
                  ->orWhere('kab.nama_kabupaten_kota', 'ILIKE', $like)
                  ->orWhere('prov.nama_provinsi', 'ILIKE', $like);
            })
            ->orderBy('d.id_desa', 'DESC')
            ->limit(50);
        } else {
            $query->orderByRaw('COUNT(p.id_petugas) DESC')
                  ->orderBy('d.id_desa', 'DESC')
                  ->limit(25);
        }

        $daftar_wilayah = $query->get();

        return view('admin.wilayah.index', compact(
            'stat_prov',
            'stat_kab',
            'stat_kec',
            'stat_desa',
            'provinsi_list',
            'daftar_wilayah',
            'cari'
        ));
    }

    public function storeProvinsi(Request $request)
    {
        $nama_provinsi = trim($request->input('nama_provinsi', ''));

        if ($nama_provinsi === '') {
            return back()->with('error', 'Nama provinsi tidak boleh kosong!');
        }

        $exists = DB::table('provinsi')
            ->where('nama_provinsi', 'ILIKE', $nama_provinsi)
            ->exists();

        if ($exists) {
            return back()->with('warning', "Provinsi {$nama_provinsi} sudah terdaftar!");
        }

        DB::table('provinsi')->insert(['nama_provinsi' => $nama_provinsi]);

        return redirect()->route('admin.wilayah.index')
            ->with('success', 'Provinsi baru berhasil ditambahkan ke database!');
    }

    public function storeKabupaten(Request $request)
    {
        $id_provinsi   = (int) $request->input('id_provinsi', 0);
        $jenis_wilayah = trim($request->input('jenis_wilayah', ''));
        $nama_kab      = trim($request->input('nama_kabupaten_kota', ''));

        if ($id_provinsi <= 0 || !in_array($jenis_wilayah, ['Kabupaten', 'Kota']) || $nama_kab === '') {
            return back()->with('error', 'Harap lengkapi Provinsi, Jenis Wilayah, dan Nama Kabupaten/Kota!');
        }

        $exists = DB::table('kabupaten_kota')
            ->where('id_provinsi', $id_provinsi)
            ->where('jenis_wilayah', $jenis_wilayah)
            ->where('nama_kabupaten_kota', 'ILIKE', $nama_kab)
            ->exists();

        if ($exists) {
            return back()->with('warning', "{$jenis_wilayah} {$nama_kab} sudah terdaftar di provinsi tersebut!");
        }

        DB::table('kabupaten_kota')->insert([
            'id_provinsi'         => $id_provinsi,
            'jenis_wilayah'       => $jenis_wilayah,
            'nama_kabupaten_kota' => $nama_kab,
        ]);

        return redirect()->route('admin.wilayah.index')
            ->with('success', 'Kabupaten/Kota baru berhasil ditambahkan ke database!');
    }

    public function storeKecamatan(Request $request)
    {
        $id_kabupaten_kota = (int) $request->input('id_kabupaten_kota', 0);
        $nama_kecamatan    = trim($request->input('nama_kecamatan', ''));

        if ($id_kabupaten_kota <= 0 || $nama_kecamatan === '') {
            return back()->with('error', 'Harap pilih Kabupaten/Kota dan isi Nama Kecamatan!');
        }

        $exists = DB::table('kecamatan')
            ->where('id_kabupaten_kota', $id_kabupaten_kota)
            ->where('nama_kecamatan', 'ILIKE', $nama_kecamatan)
            ->exists();

        if ($exists) {
            return back()->with('warning', "Kecamatan {$nama_kecamatan} sudah terdaftar di Kab/Kota tersebut!");
        }

        DB::table('kecamatan')->insert([
            'id_kabupaten_kota' => $id_kabupaten_kota,
            'nama_kecamatan'    => $nama_kecamatan,
        ]);

        return redirect()->route('admin.wilayah.index')
            ->with('success', 'Kecamatan baru berhasil ditambahkan ke database!');
    }

    public function storeDesa(Request $request)
    {
        $id_kecamatan = (int) $request->input('id_kecamatan', 0);
        $nama_desa    = trim($request->input('nama_desa', ''));

        if ($id_kecamatan <= 0 || $nama_desa === '') {
            return back()->with('error', 'Harap pilih Kecamatan dan isi Nama Desa/Kelurahan!');
        }

        $exists = DB::table('desa_wilayah')
            ->where('id_kecamatan', $id_kecamatan)
            ->where('nama_desa', 'ILIKE', $nama_desa)
            ->exists();

        if ($exists) {
            return back()->with('warning', "Desa/Kelurahan {$nama_desa} sudah terdaftar di Kecamatan tersebut!");
        }

        DB::table('desa_wilayah')->insert([
            'id_kecamatan' => $id_kecamatan,
            'nama_desa'    => $nama_desa,
        ]);

        return redirect()->route('admin.wilayah.index')
            ->with('success', 'Desa/Kelurahan baru berhasil ditambahkan ke database!');
    }
}