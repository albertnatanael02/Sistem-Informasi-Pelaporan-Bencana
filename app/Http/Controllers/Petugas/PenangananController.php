<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenangananController extends Controller
{
    // Menampilkan laporan yang sudah disetujui
    public function index()
    {
        $petugas = auth('petugas')->user();

        if (!$petugas) {
            abort(403, 'Data petugas tidak ditemukan.');
        }

        $laporan = DB::table('laporan')
            ->where('id_desa', $petugas->id_desa)
            ->where('status_verifikasi', 'Disetujui')
            ->orderByDesc('tanggal_laporan')
            ->orderByDesc('waktu_laporan')
            ->get();

        return view(
            'petugas.penanganan.penanganan',
            compact('laporan')
        );
    }

    // Memperbarui status penanganan
    public function update(Request $request, $id)
    {
        $petugas = auth('petugas')->user();

        if (!$petugas) {
            abort(403, 'Data petugas tidak ditemukan.');
        }

        $request->validate([
            'status_penanganan' => 'required|in:Sedang Ditangani,Selesai',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use (
            $request,
            $id,
            $petugas
        ) {
            // Ambil laporan sesuai wilayah Petugas
            $laporan = DB::table('laporan')
                ->where('id_laporan', $id)
                ->where('id_desa', $petugas->id_desa)
                ->where('status_verifikasi', 'Disetujui')
                ->lockForUpdate()
                ->first();

            if (!$laporan) {
                abort(404, 'Laporan tidak ditemukan.');
            }

            $statusLama = $laporan->status_penanganan;
            $statusBaru = $request->status_penanganan;

            // Validasi urutan perubahan status
            if (
                ($statusLama === 'Belum Ditangani'
                    && $statusBaru !== 'Sedang Ditangani')
                ||
                ($statusLama === 'Sedang Ditangani'
                    && $statusBaru !== 'Selesai')
                ||
                $statusLama === 'Selesai'
            ) {
                throw ValidationException::withMessages([
                    'status_penanganan' =>
                        'Perubahan status tidak sesuai urutan.',
                ]);
            }

            $waktu = now();

            // Jika baru mulai ditangani, buat data penanganan
            if ($statusLama === 'Belum Ditangani') {

                DB::table('penanganan')->insert([
                    'id_laporan' => $id,
                    'id_petugas' => $petugas->id_petugas,
                    'tindakan_penanganan' =>
                        $request->keterangan ?: 'Penanganan laporan dimulai.',
                    'tanggal_mulai' => $waktu->toDateString(),
                    'waktu_mulai' => $waktu->format('H:i:s'),
                    'tanggal_selesai' => null,
                    'waktu_selesai' => null,
                    'status_penanganan' => 'Sedang Ditangani',
                    'keterangan' => $request->keterangan,
                ]);

            } else {

                // Ambil catatan penanganan yang masih berjalan
                $penanganan = DB::table('penanganan')
                    ->where('id_laporan', $id)
                    ->where('id_petugas', $petugas->id_petugas)
                    ->where('status_penanganan', 'Sedang Ditangani')
                    ->lockForUpdate()
                    ->first();

                if (!$penanganan) {
                    throw ValidationException::withMessages([
                        'status_penanganan' =>
                            'Catatan penanganan aktif tidak ditemukan.',
                    ]);
                }

                // Perbarui catatan yang sama menjadi selesai
                DB::table('penanganan')
                    ->where('id_penanganan', $penanganan->id_penanganan)
                    ->update([
                        'tanggal_selesai' => $waktu->toDateString(),
                        'waktu_selesai' => $waktu->format('H:i:s'),
                        'status_penanganan' => 'Selesai',
                        'keterangan' => $request->keterangan,
                    ]);
            }

            // Perbarui status laporan
            DB::table('laporan')
                ->where('id_laporan', $id)
                ->update([
                    'status_penanganan' => $statusBaru,
                ]);

            // Simpan riwayat perubahan status
            DB::table('riwayat_status_laporan')->insert([
                'id_laporan' => $id,
                'id_masyarakat' => $laporan->id_masyarakat,
                'id_petugas' => $petugas->id_petugas,
                'status_lama' => $statusLama,
                'status_baru' => $statusBaru,
                'keterangan' => $request->keterangan,
                'tanggal_perubahan' => $waktu->toDateString(),
                'waktu_perubahan' => $waktu->format('H:i:s'),
            ]);

            // Buat notifikasi untuk masyarakat
            DB::table('notifikasi')->insert([
                'id_laporan' => $id,
                'id_masyarakat' => $laporan->id_masyarakat,
                'id_petugas' => null,
                'judul_notifikasi' => 'Pembaruan Status Penanganan',
                'isi_notifikasi' =>
                    'Laporan ' . $laporan->kode_unik .
                    ' sekarang berstatus ' . $statusBaru . '.',
                'jenis_notifikasi' => 'Penanganan',
                'status_dibaca' => false,
                'tanggal_notifikasi' => $waktu->toDateString(),
                'waktu_kirim' => $waktu->format('H:i:s'),
            ]);
        });

        return redirect()
            ->route('petugas.penanganan')
            ->with('success', 'Status penanganan berhasil diperbarui.');
    }
}
