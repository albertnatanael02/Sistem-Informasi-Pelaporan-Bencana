<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KoordinasiController extends Controller
{
    // Menampilkan daftar koordinasi petugas
    public function index()
    {
        $petugas = auth('petugas')->user();

        if (!$petugas) {
            abort(403, 'Data petugas tidak ditemukan.');
        }

        // Ambil koordinasi yang berasal dari wilayah petugas
        $koordinasi = DB::table('koordinasi_eksternal as k')
            ->join('penanganan as p', 'k.id_penanganan', '=', 'p.id_penanganan')
            ->join('laporan as l', 'p.id_laporan', '=', 'l.id_laporan')
            ->where('l.id_desa', $petugas->id_desa)
            ->select(
                'k.id_koordinasi',
                'k.id_penanganan',
                'k.nama_instansi',
                'k.peran_bantuan',
                'k.tanggal_koordinasi',
                'l.kode_unik',
                'l.judul_laporan'
            )
            ->orderByDesc('k.tanggal_koordinasi')
            ->get();

        // Ambil laporan yang sedang ditangani
        $laporan = DB::table('penanganan as p')
            ->join('laporan as l', 'p.id_laporan', '=', 'l.id_laporan')
            ->where('l.id_desa', $petugas->id_desa)
            ->where('p.id_petugas', $petugas->id_petugas)
            ->where('p.status_penanganan', 'Sedang Ditangani')
            ->select(
                'p.id_penanganan',
                'l.kode_unik',
                'l.judul_laporan'
            )
            ->get();

        return view('petugas.koordinasi.koordinasi', compact(
            'koordinasi',
            'laporan'
        ));
    }

    // Menyimpan koordinasi eksternal
    public function store(Request $request)
    {
        $petugas = auth('petugas')->user();

        if (!$petugas) {
            abort(403, 'Data petugas tidak ditemukan.');
        }

        $request->validate([
            'id_penanganan' => 'required|integer',
            'nama_instansi' => 'required|string|max:255',
            'peran_bantuan' => 'required|string',
            'tanggal_koordinasi' => 'required|date',
        ]);

        // Pastikan penanganan benar-benar milik wilayah dan petugas
        $penanganan = DB::table('penanganan as p')
            ->join('laporan as l', 'p.id_laporan', '=', 'l.id_laporan')
            ->where('p.id_penanganan', $request->id_penanganan)
            ->where('p.id_petugas', $petugas->id_petugas)
            ->where('l.id_desa', $petugas->id_desa)
            ->where('p.status_penanganan', 'Sedang Ditangani')
            ->first();

        if (!$penanganan) {
            return back()
                ->withErrors([
                    'id_penanganan' => 'Penanganan tidak ditemukan atau tidak aktif.'
                ])
                ->withInput();
        }

        DB::table('koordinasi_eksternal')->insert([
            'id_penanganan' => $request->id_penanganan,
            'nama_instansi' => $request->nama_instansi,
            'peran_bantuan' => $request->peran_bantuan,
            'tanggal_koordinasi' => $request->tanggal_koordinasi,
        ]);

        return redirect()
            ->route('petugas.koordinasi')
            ->with('success', 'Koordinasi berhasil disimpan.');
    }
}
