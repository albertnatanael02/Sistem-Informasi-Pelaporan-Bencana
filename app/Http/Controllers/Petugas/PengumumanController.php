<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengumumanController extends Controller
{
    // Menampilkan daftar pengumuman sesuai wilayah Petugas
    public function index()
    {
        $petugas = auth('petugas')->user();

        if (!$petugas) {
            abort(403, 'Data petugas tidak ditemukan.');
        }

        $pengumuman = DB::table('pengumuman_wilayah as p')
            ->leftJoin('laporan as l', 'p.id_laporan', '=', 'l.id_laporan')
            ->where('p.id_desa_wilayah', $petugas->id_desa)
            ->select(
                'p.*',
                'l.kode_unik'
            )
            ->orderByDesc('p.tanggal_terbit')
            ->orderByDesc('p.waktu_terbit')
            ->get();


        $daftarLaporan = DB::table('laporan')
            ->where('id_desa', $petugas->id_desa)
            ->orderByDesc('tanggal_laporan')
            ->get(['id_laporan', 'kode_unik', 'judul_laporan']);

        return view(
            'petugas.pengumuman.pengumuman',
            compact('pengumuman', 'daftarLaporan')
        );
    }

    // Menyimpan pengumuman baru
    public function store(Request $request)
    {
        $petugas = auth('petugas')->user();

        if (!$petugas) {
            abort(403, 'Data petugas tidak ditemukan.');
        }

        $request->validate([
            'judul_pengumuman' => 'required|string|max:255',
            'isi_pengumuman' => 'required|string',
            'id_laporan' => 'nullable|integer',
        ]);

        // Jika laporan dipilih, pastikan berasal dari wilayah Petugas
        $idLaporan = null;

        if ($request->filled('id_laporan')) {
            $laporan = DB::table('laporan')
                ->where('id_laporan', $request->id_laporan)
                ->where('id_desa', $petugas->id_desa)
                ->first();

            if (!$laporan) {
                return back()->withErrors([
                    'id_laporan' => 'Laporan tidak ditemukan di wilayah tugas Anda.'
                ])->withInput();
            }

            $idLaporan = $laporan->id_laporan;
        }

        $waktu = now();

        $idPengumuman = DB::table('pengumuman_wilayah')->insertGetId([
            'id_desa_wilayah' => $petugas->id_desa,
            'id_laporan' => $idLaporan,
            'id_petugas' => $petugas->id_petugas,
            'judul_pengumuman' => $request->judul_pengumuman,
            'isi_pengumuman' => $request->isi_pengumuman,
            'tanggal_terbit' => $waktu->toDateString(),
            'waktu_terbit' => $waktu->format('H:i:s'),
            'status_aktif' => true,
        ], 'id_pengumuman');

        // Kirim notifikasi pengumuman ke seluruh warga di desa tersebut.
        $penerima = DB::table('masyarakat')
            ->where('id_desa', $petugas->id_desa)
            ->pluck('id_masyarakat');

        if ($penerima->isNotEmpty()) {
            $barisNotifikasi = $penerima
                ->map(fn ($idMasyarakat) => [
                    'id_laporan' => $idLaporan,
                    'id_pengumuman' => $idPengumuman,
                    'id_masyarakat' => $idMasyarakat,
                    'id_petugas' => $petugas->id_petugas,
                    'judul_notifikasi' => $request->judul_pengumuman,
                    'isi_notifikasi' => $request->isi_pengumuman,
                    'jenis_notifikasi' => 'Pengumuman',
                    'status_dibaca' => false,
                    'tanggal_notifikasi' => $waktu->toDateString(),
                    'waktu_kirim' => $waktu->format('H:i:s'),
                ])
                ->all();

            DB::table('notifikasi')->insertOrIgnore($barisNotifikasi);
        }

        return redirect()
            ->route('petugas.pengumuman')
            ->with('success', 'Pengumuman berhasil diterbitkan.');
    }

    // Mengaktifkan atau menonaktifkan pengumuman
    public function toggle($id)
    {
        $petugas = auth('petugas')->user();

        if (!$petugas) {
            abort(403, 'Data petugas tidak ditemukan.');
        }

        $pengumuman = DB::table('pengumuman_wilayah')
            ->where('id_pengumuman', $id)
            ->where('id_desa_wilayah', $petugas->id_desa)
            ->lockForUpdate()
            ->first();

        if (!$pengumuman) {
            abort(404, 'Pengumuman tidak ditemukan.');
        }

        DB::table('pengumuman_wilayah')
            ->where('id_pengumuman', $id)
            ->where('id_desa_wilayah', $petugas->id_desa)
            ->update([
                'status_aktif' => !$pengumuman->status_aktif,
            ]);

        return redirect()
            ->route('petugas.pengumuman')
            ->with('success', 'Status pengumuman berhasil diperbarui.');
    }
}
