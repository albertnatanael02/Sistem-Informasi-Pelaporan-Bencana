<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PengumumanService;
use App\Services\RiwayatKasusService;

class HomeController extends Controller
{
    public function index(
        PengumumanService $pengumumanService,
        RiwayatKasusService $riwayatKasusService
    ) {
        // Tampilkan 2 pengumuman terbaru di sidebar beranda.
        $pengumuman = $pengumumanService->latest(2);

        // Laporan terkini: sedang ditangani & selesai.
        $laporanTerkini = $riwayatKasusService->latest();

        return view('public.homepage', compact('pengumuman', 'laporanTerkini'));
    }
}
