<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Laporan;
use App\Models\JenisBencana;
use App\Models\Provinsi;
use App\Models\Sekolah;

class UpdateLaporanController extends Controller
{
    /**
     * Display the update form for a specific report.
     */
    public function show($id_laporan)
    {
        $laporan = Laporan::where('id_laporan', $id_laporan)
            ->where('id_masyarakat', Auth::guard('masyarakat')->id())
            ->with(['jenisBencana', 'desa.kecamatan.kabupatenKota.provinsi'])
            ->firstOrFail();

        if ($laporan->status_verifikasi === 'Selesai') {
            return redirect()->route('laporan.saya')->withErrors(['status' => 'Laporan sudah selesai dan tidak dapat diupdate.']);
        }

        $jenisBencana = JenisBencana::orderBy('nama_bencana')->get();
        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();
        $provinsis = Provinsi::orderBy('nama_provinsi')->get();

        return view('masyarakat.update-laporan.update-laporan', compact(
            'laporan', 'jenisBencana', 'sekolahs', 'provinsis'
        ));
    }

    /**
     * Update the report with new data.
     */
    public function update(Request $request, $id_laporan)
    {
        $laporan = Laporan::where('id_masyarakat', Auth::guard('masyarakat')->id())
            ->findOrFail($id_laporan);

        // Validasi hanya field yang bisa diedit di form: deskripsi, tingkat_keparahan, waktu_kejadian
        $request->validate([
            'tingkat_keparahan' => 'nullable|in:Rendah,Sedang,Tinggi',
            'waktu_kejadian' => 'required|date',
            'deskripsi' => 'required|string',
        ]);

        $laporan->update([
            'deskripsi' => $request->deskripsi,
            'tanggal_kejadian' => date('Y-m-d', strtotime($request->waktu_kejadian)),
            'waktu_kejadian' => date('H:i:s', strtotime($request->waktu_kejadian)),
            'tingkat_keparahan' => $request->filled('tingkat_keparahan') ? $request->tingkat_keparahan : $laporan->tingkat_keparahan,
        ]);

        return redirect()->route('laporan.saya')->with('success', 'Laporan berhasil diperbarui.');
    }
}