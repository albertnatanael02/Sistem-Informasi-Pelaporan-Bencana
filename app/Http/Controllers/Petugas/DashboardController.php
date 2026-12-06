<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil akun Petugas yang sedang login
        $petugas = auth('petugas')->user();

        // Mengambil wilayah tugas Petugas
        $wilayah = $petugas->desa()
            ->with('kecamatan.kabupatenKota')
            ->first();

        // Mengambil ID desa Petugas
        $idDesa = $petugas->id_desa;

        // Menghitung laporan yang menunggu verifikasi
        $menunggu = DB::table('laporan')
            ->where('id_desa', $idDesa)
            ->where('status_verifikasi', 'Menunggu Verifikasi')
            ->count();

        // Menghitung laporan yang sedang ditangani
        $diproses = DB::table('laporan')
            ->where('id_desa', $idDesa)
            ->where('status_penanganan', 'Sedang Ditangani')
            ->count();

        // Menghitung laporan selesai bulan ini
        $selesai = DB::table('laporan')
            ->where('id_desa', $idDesa)
            ->where('status_penanganan', 'Selesai')
            ->whereMonth('tanggal_laporan', now()->month)
            ->whereYear('tanggal_laporan', now()->year)
            ->count();

        // Menghitung laporan darurat yang belum selesai
        $darurat = DB::table('laporan')
            ->where('id_desa', $idDesa)
            ->where('tingkat_keparahan', 'Tinggi')
            ->where('status_penanganan', '!=', 'Selesai')
            ->count();

        // Menyimpan statistik ke dalam array
        $stats = [
            'menunggu' => $menunggu,
            'diproses' => $diproses,
            'selesai' => $selesai,
            'darurat' => $darurat,
        ];

        // Mengambil 5 laporan terbaru dari desa Petugas
        $laporan = DB::table('laporan as l')
            ->leftJoin(
                'jenis_bencana as jb',
                'l.id_jenis_bencana',
                '=',
                'jb.id_jenis_bencana'
            )
            ->where('l.id_desa', $idDesa)
            ->select(
                'l.kode_unik as kode',
                'l.judul_laporan as judul',
                'jb.nama_bencana as jenis',
                'l.tingkat_keparahan as tingkat',
                'l.status_verifikasi',
                'l.status_penanganan'
            )
            ->orderByDesc('l.id_laporan')
            ->limit(5)
            ->get();

        // Menggabungkan status verifikasi dan penanganan
        // agar sesuai dengan kolom Status di dashboard
        foreach ($laporan as $item) {
            if ($item->status_verifikasi === 'Menunggu Verifikasi') {
                $item->status = 'Menunggu Verifikasi';
            } elseif ($item->status_verifikasi === 'Ditolak') {
                $item->status = 'Ditolak';
            } else {
                $item->status = $item->status_penanganan;
            }
        }

        // Mengirim data ke halaman dashboard
        return view('petugas.dashboard', compact(
            'petugas',
            'wilayah',
            'stats',
            'laporan'
        ));
    }
}
