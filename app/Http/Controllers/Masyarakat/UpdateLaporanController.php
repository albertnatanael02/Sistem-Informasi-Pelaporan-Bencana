<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Laporan;
use App\Models\FotoLaporan;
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
            ->with(['jenisBencana', 'desa.kecamatan.kabupatenKota.provinsi', 'fotoLaporan'])
            ->firstOrFail();

        if ($laporan->status_penanganan === 'Selesai') {
            return redirect()->route('laporan.saya')->withErrors(['status' => 'Laporan sudah selesai ditangani dan tidak dapat diupdate.']);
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
     *
     * Setiap perubahan yang disimpan masyarakat akan mengembalikan status
     * verifikasi menjadi "Menunggu Verifikasi" agar petugas memverifikasi ulang.
     * Foto bukti lama akan diganti dengan foto baru jika pengguna mengunggahnya.
     */
    public function update(Request $request, $id_laporan)
    {
        $laporan = Laporan::where('id_masyarakat', Auth::guard('masyarakat')->id())
            ->with('fotoLaporan')
            ->findOrFail($id_laporan);

        // Laporan yang penanganannya sudah selesai bersifat final.
        if ($laporan->status_penanganan === 'Selesai') {
            return redirect()->route('laporan.saya')->withErrors(['status' => 'Laporan sudah selesai ditangani dan tidak dapat diupdate.']);
        }

        // Tingkat keparahan tidak dapat diubah masyarakat; hanya petugas
        // yang menetapkannya saat proses verifikasi.
        $request->validate([
            'waktu_kejadian' => 'required|date',
            'deskripsi' => 'required|string',
            'foto_bukti' => 'nullable|file|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'foto_bukti.image' => 'File harus berupa gambar.',
            'foto_bukti.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_bukti.max' => 'Ukuran foto bukti maksimal adalah 10 MB.',
            'foto_bukti.uploaded' => 'Gagal mengunggah foto. Periksa koneksi atau coba file yang lebih kecil (Maks. 10MB).',
        ]);

        // Simpan file foto baru terlebih dahulu (jika ada) agar data lama
        // tidak hilang saat proses penyimpanan gagal.
        $fotoBaruPath = null;
        if ($request->hasFile('foto_bukti')) {
            $uploadDir = public_path('uploads/laporan');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $file = $request->file('foto_bukti');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . Str::random(10) . '.' . $extension;
            $file->move($uploadDir, $filename);
            $fotoBaruPath = 'uploads/laporan/' . $filename;
        }

        $statusLama = $laporan->status_verifikasi;

        try {
            DB::transaction(function () use ($laporan, $request, $fotoBaruPath, $statusLama) {
                $dataUpdate = [
                    'deskripsi' => $request->deskripsi,
                    'tanggal_kejadian' => Carbon::parse($request->waktu_kejadian)->toDateString(),
                    'waktu_kejadian' => Carbon::parse($request->waktu_kejadian)->format('H:i:s'),
                    // Perubahan dari masyarakat membuat laporan harus
                    // diverifikasi ulang oleh petugas.
                    'status_verifikasi' => 'Menunggu Verifikasi',
                ];

                // Tingkat keparahan sebelumnya ditetapkan petugas saat
                // verifikasi, jadi dikosongkan agar petugas menetapkannya ulang.
                if ($statusLama !== 'Menunggu Verifikasi') {
                    $dataUpdate['tingkat_keparahan'] = null;
                }

                $laporan->update($dataUpdate);

                // Ganti foto bukti: hapus semua foto lama (beserta file fisiknya)
                // lalu simpan foto baru.
                if ($fotoBaruPath) {
                    $fotoLama = $laporan->fotoLaporan()->get();

                    foreach ($fotoLama as $foto) {
                        $pathLama = public_path($foto->url_foto);
                        if (is_file($pathLama)) {
                            @unlink($pathLama);
                        }
                        $foto->delete();
                    }

                    FotoLaporan::create([
                        'id_laporan' => $laporan->id_laporan,
                        'url_foto' => $fotoBaruPath,
                        'keterangan_foto' => 'Foto bukti laporan ' . $laporan->kode_unik,
                        'tanggal_upload' => Carbon::today(),
                        'waktu_upload' => Carbon::now()->format('H:i:s'),
                    ]);
                }

                if ($statusLama !== 'Menunggu Verifikasi') {
                    $waktu = Carbon::now();

                    // Hapus hasil verifikasi lama supaya petugas bisa
                    // memverifikasi laporan ini kembali (id_laporan unik).
                    DB::table('verifikasi_laporan')
                        ->where('id_laporan', $laporan->id_laporan)
                        ->delete();

                    // Catat perubahan status di riwayat laporan.
                    DB::table('riwayat_status_laporan')->insert([
                        'id_laporan' => $laporan->id_laporan,
                        'id_masyarakat' => $laporan->id_masyarakat,
                        'id_petugas' => null,
                        'status_lama' => $statusLama,
                        'status_baru' => 'Menunggu Verifikasi',
                        'keterangan' => 'Laporan diperbarui oleh masyarakat',
                        'tanggal_perubahan' => $waktu->toDateString(),
                        'waktu_perubahan' => $waktu->format('H:i:s'),
                    ]);
                }
            });
        } catch (\Throwable $e) {
            // Jangan tinggalkan file foto yatim jika penyimpanan gagal.
            if ($fotoBaruPath && is_file(public_path($fotoBaruPath))) {
                @unlink(public_path($fotoBaruPath));
            }

            Log::error('Gagal memperbarui laporan', [
                'id_laporan' => $laporan->id_laporan,
                'id_masyarakat' => Auth::guard('masyarakat')->id(),
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }

        return redirect()->route('laporan.saya')->with(
            'success',
            $fotoBaruPath
                ? 'Laporan dan foto bukti berhasil diperbarui. Laporan menunggu verifikasi ulang petugas.'
                : 'Laporan berhasil diperbarui. Laporan menunggu verifikasi ulang petugas.'
        );
    }
}
