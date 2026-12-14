<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class VerifikasiController extends Controller
{
    // Menampilkan laporan yang menunggu verifikasi
    public function index()
    {
        $petugas = auth('petugas')->user();

        $laporan = DB::table('laporan')
            ->where('id_desa', $petugas->id_desa)
            ->where('status_verifikasi', 'Menunggu Verifikasi')
            ->orderByDesc('tanggal_laporan')
            ->orderByDesc('waktu_laporan')
            ->get();

        return view(
            'petugas.verifikasi.verifikasi',
            compact('laporan')
        );
    }

    // Menampilkan detail laporan
    public function show($id)
    {
        $petugas = auth('petugas')->user();

        $laporan = DB::table('laporan')
            ->where('id_laporan', $id)
            ->where('id_desa', $petugas->id_desa)
            ->first();

        if (!$laporan) {
            return redirect()
                ->route('petugas.verifikasi')
                ->with('error', 'Laporan tidak ditemukan.');
        }

        return view(
            'petugas.verifikasi.detail',
            compact('laporan')
        );
    }

    // Menyetujui laporan
    public function setujui(Request $request, $id)
    {
        $validated = $request->validate([
            'tingkat_keparahan' => 'required|in:Rendah,Sedang,Tinggi',
        ], [
            'tingkat_keparahan.required' =>
                'Tingkat keparahan wajib ditentukan saat menyetujui laporan.',
            'tingkat_keparahan.in' =>
                'Tingkat keparahan tidak valid.',
        ]);

        return $this->prosesVerifikasi(
            $id,
            'Disetujui',
            null,
            $validated['tingkat_keparahan']
        );
    }

    // Menolak laporan
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:1000',
        ], [
            'alasan_penolakan.required' =>
                'Alasan penolakan wajib diisi.',
            'alasan_penolakan.max' =>
                'Alasan penolakan maksimal 1000 karakter.',
        ]);

        return $this->prosesVerifikasi(
            $id,
            'Ditolak',
            $request->alasan_penolakan
        );
    }

    // Proses utama verifikasi
    private function prosesVerifikasi(
        $id,
        $keputusan,
        $alasan = null,
        $tingkatKeparahan = null
    ) {
        $petugas = auth('petugas')->user();

        try {
            $hasil = DB::transaction(function () use (
                $id,
                $keputusan,
                $alasan,
                $tingkatKeparahan,
                $petugas
            ) {
                // Ambil laporan sesuai wilayah tugas
                $laporan = DB::table('laporan')
                    ->where('id_laporan', $id)
                    ->where('id_desa', $petugas->id_desa)
                    ->lockForUpdate()
                    ->first();

                if (!$laporan) {
                    return 'tidak_ditemukan';
                }

                // Pastikan belum pernah diverifikasi
                if (
                    $laporan->status_verifikasi
                    !== 'Menunggu Verifikasi'
                ) {
                    return 'sudah_diproses';
                }

                $waktu = now();

                // Update status laporan
                // Catat bahwa kode terbaru sudah dijalankan
                Log::info('DEBUG VERIFIKASI: sebelum update', [
                    'id_laporan' => $id,
                    'keputusan' => $keputusan,
                    'tipe_keputusan' => get_debug_type($keputusan),
                ]);

                $dataUpdate = [
                    'status_verifikasi' => $keputusan,
                ];

                // Petugas menetapkan tingkat keparahan saat menyetujui laporan.
                if ($keputusan === 'Disetujui' && $tingkatKeparahan !== null) {
                    $dataUpdate['tingkat_keparahan'] = $tingkatKeparahan;
                }

                Log::info('DEBUG DATA UPDATE', [
                    'data' => $dataUpdate,
                    'tipe_data' => get_debug_type($dataUpdate),
                    'tipe_keputusan' => get_debug_type($keputusan),
                ]);
                // Update status laporan
                $jumlahUpdate = DB::table('laporan')
                    ->where('id_laporan', $id)
                    ->where('id_desa', $petugas->id_desa)
                    ->where('status_verifikasi', 'Menunggu Verifikasi')
                    ->update($dataUpdate);

                if ($jumlahUpdate !== 1) {
                    throw new \RuntimeException(
                        'Gagal memperbarui status laporan.'
                    );
                }

                // Catat hasil update
                Log::info('DEBUG VERIFIKASI: sesudah update', [
                    'jumlah_update' => $jumlahUpdate,
                ]);

                // Simpan data verifikasi
                DB::table('verifikasi_laporan')->insert([
                    'id_laporan' => $id,
                    'id_petugas' => $petugas->id_petugas,
                    'keputusan' => $keputusan,
                    'alasan_penolakan' => $alasan,
                    'tanggal_verifikasi' => $waktu->toDateString(),
                    'waktu_verifikasi' => $waktu->format('H:i:s'),
                ]);

                // Simpan riwayat perubahan status
                DB::table('riwayat_status_laporan')->insert([
                    'id_laporan' => $id,
                    'id_masyarakat' => $laporan->id_masyarakat,
                    'id_petugas' => $petugas->id_petugas,
                    'status_lama' => $laporan->status_verifikasi,
                    'status_baru' => $keputusan,
                    'keterangan' => $alasan,
                    'tanggal_perubahan' => $waktu->toDateString(),
                    'waktu_perubahan' => $waktu->format('H:i:s'),
                ]);

                // Buat notifikasi untuk masyarakat
                if ($keputusan === 'Disetujui') {
                    $judul = 'Laporan Disetujui';
                    $isi = 'Laporan ' . $laporan->kode_unik
                        . ' telah disetujui oleh Petugas.';
                } else {
                    $judul = 'Laporan Ditolak';
                    $isi = 'Laporan ' . $laporan->kode_unik
                        . ' ditolak. Alasan: ' . $alasan;
                }

                DB::table('notifikasi')->insert([
                    'id_laporan' => $id,
                    'id_masyarakat' => $laporan->id_masyarakat,
                    'id_petugas' => null,
                    'judul_notifikasi' => $judul,
                    'isi_notifikasi' => $isi,
                    'jenis_notifikasi' => 'Verifikasi',
                    'status_dibaca' => false,
                    'tanggal_notifikasi' => $waktu->toDateString(),
                    'waktu_kirim' => $waktu->format('H:i:s'),
                ]);

                return 'berhasil';
            });

        } catch (Throwable $e) {
            // Catat error asli, bukan hanya error lanjutan 25P02
            Log::error('Gagal memproses verifikasi laporan', [
                'id_laporan' => $id,
                'keputusan' => $keputusan,
                'error' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            throw $e;
        }

        if ($hasil === 'tidak_ditemukan') {
            return redirect()
                ->route('petugas.verifikasi')
                ->with(
                    'error',
                    'Laporan tidak ditemukan atau bukan wilayah tugas Anda.'
                );
        }

        if ($hasil === 'sudah_diproses') {
            return redirect()
                ->route('petugas.verifikasi')
                ->with(
                    'error',
                    'Laporan ini sudah pernah diverifikasi.'
                );
        }

        return redirect()
            ->route('petugas.verifikasi')
            ->with(
                'success',
                $keputusan === 'Disetujui'
                    ? 'Laporan berhasil disetujui.'
                    : 'Laporan berhasil ditolak.'
            );
    }
}
