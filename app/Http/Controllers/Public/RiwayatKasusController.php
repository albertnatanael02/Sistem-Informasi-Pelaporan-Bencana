<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Services\RiwayatKasusService;

class RiwayatKasusController extends Controller
{
    public function index(RiwayatKasusService $riwayatKasusService)
    {
        $riwayat = $riwayatKasusService->latest();

        return view('public.riwayat_kasus.riwayat-kasus', compact('riwayat'));
    }

    /**
     * Menampilkan detail laporan pada daftar riwayat kasus publik.
     * Hanya laporan yang sudah disetujui dan ditangani/selesai yang
     * boleh diakses melalui halaman publik ini.
     */
    public function show($id_laporan)
    {
        $laporan = Laporan::with([
            'jenisBencana.kategori',
            'desa.kecamatan.kabupatenKota.provinsi',
            'sekolah',
            'fotoLaporan',
            'penanganan.petugas',
        ])
        ->where('id_laporan', $id_laporan)
        ->where('status_verifikasi', 'Disetujui')
        ->whereIn('status_penanganan', ['Sedang Ditangani', 'Selesai'])
        ->firstOrFail();

        return view('public.riwayat_kasus.detail-riwayat', compact('laporan'));
    }
}
