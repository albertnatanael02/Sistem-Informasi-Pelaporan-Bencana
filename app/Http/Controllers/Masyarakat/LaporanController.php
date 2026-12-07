<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Laporan;
use App\Models\Masyarakat;
use App\Models\JenisBencana;
use App\Models\FotoLaporan;
use App\Models\DesaWilayah;
use App\Models\Sekolah;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman formulir pembuatan laporan.
     */
    public function buatLaporan()
    {
        return view('masyarakat.laporan.buat-laporan');
    }

    /**
     * Menampilkan daftar laporan milik masyarakat yang sedang login.
     */
    public function laporanSaya()
    {
        $masyarakat = Auth::guard('masyarakat')->user();
        
        $laporans = Laporan::with([
            'jenisBencana',
            'desa',
            'sekolah',
            'fotoLaporan'
        ])
        ->where('id_masyarakat', $masyarakat->id_masyarakat)
        ->orderBy('tanggal_laporan', 'desc')
        ->get();

        return view('masyarakat.laporan.laporan-saya', compact('laporans'));
    }

    /**
     * Menyimpan data laporan dari masyarakat ke database.
     */
    public function submitLaporan(Request $request)
    {
        // Validasi input server-side
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/'],
            'jenis_bencana' => 'required|string',
            'sekolah_id' => 'nullable|required_if:jenis_bencana,keracunan-mbg|string',
            'wilayah' => 'required|string|max:255',
            'waktu_kejadian' => 'required|date',
            'deskripsi' => 'required|string',
            'foto_bukti' => 'required|image|mimes:jpeg,png,jpg|max:5120', // Maks. 5 MB
        ], [
            'nik.size' => 'NIK harus tepat 16 digit.',
            'nik.regex' => 'NIK harus berupa angka.',
            'foto_bukti.max' => 'Ukuran foto bukti maksimal adalah 5 MB.',
            'sekolah_id.required_if' => 'Sekolah wajib dipilih khusus untuk kasus Keracunan MBG.',
        ]);

        // Proses unggah foto bukti
        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/laporan'), $filename);
            $fotoPath = 'uploads/laporan/' . $filename;
        }

        // Ambil data masyarakat yang sedang login
        $masyarakat = Auth::guard('masyarakat')->user();
        
        // Update nama/nik jika diperlukan atau pastikan ter-record
        if ($masyarakat) {
            $masyarakat->update([
                'nama_masyarakat' => $validatedData['nama'],
                'nik' => $validatedData['nik'],
            ]);
        } else {
            $masyarakat = Masyarakat::firstOrCreate(
                ['nik' => $validatedData['nik']],
                [
                    'nama_masyarakat' => $validatedData['nama'],
                    'id_desa' => null,
                ]
            );
        }

        // Pencocokan JenisBencana dengan database menggunakan mapping & fallback pencarian
        $jenisBencanaInput = $validatedData['jenis_bencana'];
        
        $mappingBencana = [
            'Keracunan Makan Bergizi Gratis (MBG)' => 'Keracunan MBG',
            'keracunan-mbg' => 'Keracunan MBG',
            'Banjir' => 'Banjir',
            'Tanah Longsor' => 'Tanah Longsor',
            'Gempa Bumi' => 'Gempa Bumi',
            'Angin Puting Beliung' => 'Angin Puting Beliung',
            'Kebakaran' => 'Kebakaran',
            'Wabah Penyakit' => 'Wabah Penyakit',
            'Konflik Sosial' => 'Konflik Sosial',
        ];

        $namaBencanaDb = $mappingBencana[$jenisBencanaInput] ?? $jenisBencanaInput;

        $jenisBencana = JenisBencana::where('nama_bencana', $namaBencanaDb)
            ->orWhereRaw('LOWER(nama_bencana) = ?', [strtolower($jenisBencanaInput)])
            ->first();

        if (!$jenisBencana) {
            return back()->withErrors(['jenis_bencana' => 'Jenis bencana tidak ditemukan di database.'])->withInput();
        }

        // Parse waktu kejadian
        $waktuKejadian = Carbon::parse($validatedData['waktu_kejadian']);
        $tanggalKejadian = $waktuKejadian->format('Y-m-d');
        $waktuKejadianTime = $waktuKejadian->format('H:i:s');

        // Cari id_desa dari wilayah (coba match nama_desa dari input wilayah)
        $desa = DesaWilayah::where('nama_desa', 'like', '%' . $validatedData['wilayah'] . '%')->first();
        $idDesa = $desa?->id_desa ?? 1; // fallback ke 1 jika tidak ketemu

        // Cari id_sekolah jika kategori MBG / jika_mbg true
        $idSekolah = null;
        if ($jenisBencana->jika_mbg || str_contains(strtolower($jenisBencana->nama_bencana), 'mbg')) {
            if (!empty($validatedData['sekolah_id'])) {
                $sekolah = Sekolah::where('id_sekolah', $validatedData['sekolah_id'])->first();
                $idSekolah = $sekolah?->id_sekolah;
            }
        }

        // Generate kode_unik
        $kodeUnik = 'LPR-' . date('Ymd') . '-' . str_pad(Laporan::count() + 1, 4, '0', STR_PAD_LEFT);

        // Simpan Laporan
        $laporan = Laporan::create([
            'kode_unik' => $kodeUnik,
            'id_masyarakat' => $masyarakat->id_masyarakat,
            'id_jenis_bencana' => $jenisBencana->id_jenis_bencana,
            'id_desa' => $idDesa,
            'id_sekolah' => $idSekolah,
            'judul_laporan' => $validatedData['jenis_bencana'] . ' di ' . $validatedData['wilayah'],
            'deskripsi' => $validatedData['deskripsi'],
            'tanggal_kejadian' => $tanggalKejadian,
            'waktu_kejadian' => $waktuKejadianTime,
            'tanggal_laporan' => Carbon::today(),
            'waktu_laporan' => Carbon::now()->format('H:i:s'),
            'alamat_lokasi' => $validatedData['wilayah'],
            'status_verifikasi' => 'Menunggu Verifikasi',
            'status_penanganan' => 'Belum Ditangani',
            'tingkat_keparahan' => null,
        ]);

        // Simpan FotoLaporan
        if ($fotoPath) {
            FotoLaporan::create([
                'id_laporan' => $laporan->id_laporan,
                'url_foto' => $fotoPath,
                'keterangan_foto' => 'Foto bukti laporan ' . $laporan->kode_unik,
                'tanggal_upload' => Carbon::today(),
                'waktu_upload' => Carbon::now()->format('H:i:s'),
            ]);
        }

        return redirect()->route('laporan.buat')->with('success', 'Laporan darurat berhasil dikirim dan menunggu verifikasi. Kode laporan: ' . $kodeUnik);
    }
}
