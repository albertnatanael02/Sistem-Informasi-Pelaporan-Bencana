<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\Laporan;
use App\Models\Masyarakat;
use App\Models\JenisBencana;
use App\Models\KategoriBencana;
use App\Models\FotoLaporan;
use App\Models\DesaWilayah;
use App\Models\Provinsi;
use App\Models\Sekolah;
use Illuminate\Support\Str;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman formulir pembuatan laporan.
     */
    public function buatLaporan()
    {
        // Kategori dan jenis bencana dikirim berkelompok agar pilihan jenis
        // bisa difilter setelah pengguna memilih kategori.
        $kategoriBencana = KategoriBencana::with([
                'jenisBencana' => fn ($query) => $query->orderBy('nama_bencana'),
            ])
            ->orderBy('nama_kategori')
            ->get();

        $kategoriBencanaData = $kategoriBencana->map(function ($kategori) {
            return [
                'id' => $kategori->id_kategori,
                'nama' => $kategori->nama_kategori,
                'jenis' => $kategori->jenisBencana->map(function ($jenis) {
                    return [
                        'nama' => $jenis->nama_bencana,
                        'label' => $jenis->nama_bencana === 'Keracunan MBG'
                            ? 'Keracunan Makan Bergizi Gratis (MBG)'
                            : $jenis->nama_bencana,
                        'jika_mbg' => (bool) $jenis->jika_mbg,
                    ];
                })->values(),
            ];
        })->values();

        $sekolahs = Sekolah::orderBy('nama_sekolah')->get();
        $provinsis = Provinsi::orderBy('nama_provinsi')->get();

        return view('masyarakat.laporan.buat-laporan', compact(
            'kategoriBencana',
            'kategoriBencanaData',
            'sekolahs',
            'provinsis'
        ));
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
     * Menampilkan detail satu laporan milik masyarakat yang sedang login.
     */
    public function detailLaporanSaya($id_laporan)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $laporan = Laporan::with([
            'jenisBencana.kategori',
            'desa.kecamatan.kabupatenKota.provinsi',
            'sekolah',
            'fotoLaporan',
            'penanganan.petugas',
            'verifikasiLaporan.petugas',
            'masyarakat',
        ])
        ->where('id_laporan', $id_laporan)
        ->where('id_masyarakat', $masyarakat->id_masyarakat)
        ->firstOrFail();

        return view('masyarakat.laporan.detail-laporan', compact('laporan'));
    }

    /**
     * Menyimpan data laporan dari masyarakat ke database.
     */
    public function submitLaporan(Request $request)
    {
        // Cari jenis bencana dari nama input untuk mendapatkan id_jenis_bencana
        $jenisBencanaInput = $request->input('jenis_bencana');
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
        $jenisBencanaModel = JenisBencana::where('nama_bencana', $namaBencanaDb)
            ->orWhereRaw('LOWER(nama_bencana) = ?', [strtolower($jenisBencanaInput)])
            ->first();

        // Cek duplikat hanya untuk kejadian pada tanggal, jenis bencana, dan desa yang sama.
        // Laporan yang sudah ditolak atau penanganannya selesai tidak dianggap duplikat
        // agar masyarakat tetap bisa melaporkan kejadian baru.
        $tanggalKejadianCek = null;
        if ($request->filled('waktu_kejadian')) {
            try {
                $tanggalKejadianCek = Carbon::parse($request->input('waktu_kejadian'))->toDateString();
            } catch (\Throwable $e) {
                // Format tanggal tidak valid akan ditangani oleh validasi di bawah.
            }
        }

        if ($jenisBencanaModel && $request->filled('desa_id') && $tanggalKejadianCek) {
            $laporanLama = Laporan::where('id_jenis_bencana', $jenisBencanaModel->id_jenis_bencana)
                ->where('id_desa', $request->input('desa_id'))
                ->whereDate('tanggal_kejadian', $tanggalKejadianCek)
                ->whereIn('status_verifikasi', ['Menunggu Verifikasi', 'Disetujui'])
                ->where(function ($query) {
                    $query->whereNull('status_penanganan')
                        ->orWhere('status_penanganan', '!=', 'Selesai');
                })
                ->exists();

            if ($laporanLama) {
                return back()->withErrors(['duplikat' => 'Laporan bencana serupa sudah ada dan sedang ditangani oleh petugas.'])->withInput();
            }
        }

        // Validasi input server-side
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'nik' => ['required', 'string', 'size:16', 'regex:/^\d{16}$/'],
            'kategori_id' => 'required|integer|exists:kategori_bencana,id_kategori',
            'jenis_bencana' => 'required|string',
            'sekolah_id' => 'nullable|integer|exists:sekolah,id_sekolah',
            'provinsi_id' => 'required|integer|exists:provinsi,id_provinsi',
            'kabupaten_kota_id' => 'required|integer|exists:kabupaten_kota,id_kabupaten_kota',
            'kecamatan_id' => 'required|integer|exists:kecamatan,id_kecamatan',
            'desa_id' => 'required|integer|exists:desa_wilayah,id_desa',
            'wilayah' => 'required|string|max:255',
            'waktu_kejadian' => 'required|date',
            'timezone_offset' => 'nullable|integer|between:-840,840',
            'deskripsi' => 'required|string',
            'foto_bukti' => 'required|file|image|mimes:jpeg,png,jpg,webp|max:10240', // Maks. 10 MB
        ], [
            'nik.size' => 'NIK harus tepat 16 digit.',
            'nik.regex' => 'NIK harus berupa angka.',
            'kategori_id.required' => 'Kategori bencana wajib dipilih.',
            'kategori_id.exists' => 'Kategori bencana tidak valid.',
            'jenis_bencana.required' => 'Jenis bencana wajib dipilih.',
            'foto_bukti.required' => 'Foto bukti wajib diunggah.',
            'foto_bukti.image' => 'File harus berupa gambar.',
            'foto_bukti.max' => 'Ukuran foto bukti maksimal adalah 10 MB.',
            'foto_bukti.uploaded' => 'Gagal mengunggah foto. Periksa koneksi atau coba file yang lebih kecil (Maks. 10MB).',
            'waktu_kejadian.date' => 'Format waktu kejadian tidak valid.',
        ]);

        // Pastikan waktu kejadian tidak melewati waktu saat ini.
        // timezone_offset dikirim browser dalam menit (UTC - waktu lokal).
        $validator->after(function ($validator) use ($request) {
            // Beri pesan yang lebih tepat jika file gagal diproses PHP
            // (mis. folder temporer unggahan tidak ada / tidak bisa ditulis).
            $uploadedFile = $request->file('foto_bukti');

            if (
                $uploadedFile &&
                in_array($uploadedFile->getError(), [
                    \UPLOAD_ERR_NO_TMP_DIR,
                    \UPLOAD_ERR_CANT_WRITE,
                ], true)
            ) {
                $validator->errors()->forget('foto_bukti');
                $validator->errors()->add(
                    'foto_bukti',
                    'Server tidak dapat menyimpan file sementara. Silakan coba lagi beberapa saat lagi.'
                );
            }

            if ($validator->errors()->has('waktu_kejadian') || !$request->filled('waktu_kejadian')) {
                return;
            }

            try {
                $offset = $request->filled('timezone_offset')
                    ? (int) $request->input('timezone_offset')
                    : null;

                $waktuKejadian = Carbon::parse(
                    $request->input('waktu_kejadian'),
                    $offset !== null ? 'UTC' : config('app.timezone')
                );

                if ($offset !== null) {
                    // Ubah waktu lokal browser menjadi UTC agar bisa dibandingkan dengan now().
                    $waktuKejadian->addMinutes($offset);
                } else {
                    $waktuKejadian->utc();
                }

                if ($waktuKejadian->gt(now())) {
                    $validator->errors()->add(
                        'waktu_kejadian',
                        'Waktu kejadian tidak boleh melebihi waktu saat ini.'
                    );
                }
            } catch (\Throwable $e) {
                // Format tanggal tidak valid sudah ditangani oleh rule date.
            }
        });

        if ($validator->fails()) {
            $uploaded = $request->files->get('foto_bukti');

            Log::warning('Submit laporan gagal validasi', [
                'id_masyarakat' => Auth::guard('masyarakat')->id(),
                'errors' => $validator->errors()->toArray(),
                'foto' => $uploaded ? [
                    'client_name' => $uploaded->getClientOriginalName(),
                    'upload_error' => $uploaded->getError(),
                    'size' => $uploaded->isValid() ? $uploaded->getSize() : null,
                ] : null,
                'upload_max_filesize' => ini_get('upload_max_filesize'),
                'post_max_size' => ini_get('post_max_size'),
                'upload_tmp_dir' => ini_get('upload_tmp_dir'),
                'upload_tmp_dir_exists' => is_dir((string) ini_get('upload_tmp_dir')),
                'upload_tmp_dir_writable' => is_writable((string) ini_get('upload_tmp_dir')),
            ]);

            return back()->withErrors($validator)->withInput();
        }

        $validatedData = $validator->validated();

        // Proses unggah foto bukti
        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $uploadDir = public_path('uploads/laporan');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $file = $request->file('foto_bukti');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . Str::random(10) . '.' . $extension;
            $file->move($uploadDir, $filename);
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

        // Pastikan jenis bencana yang dipilih memang berada di kategori yang dipilih.
        if ((int) $jenisBencana->id_kategori !== (int) $validatedData['kategori_id']) {
            return back()->withErrors(['jenis_bencana' => 'Jenis bencana tidak sesuai dengan kategori yang dipilih.'])->withInput();
        }

        // Kasus MBG wajib memilih sekolah (berdasarkan flag jika_mbg di database).
        if ($jenisBencana->jika_mbg && empty($validatedData['sekolah_id'])) {
            return back()->withErrors(['sekolah_id' => 'Sekolah wajib dipilih khusus untuk kasus MBG.'])->withInput();
        }

        // Parse waktu kejadian
        $waktuKejadian = Carbon::parse($validatedData['waktu_kejadian']);
        $tanggalKejadian = $waktuKejadian->format('Y-m-d');
        $waktuKejadianTime = $waktuKejadian->format('H:i:s');

        // Ambil desa beserta rantai wilayahnya, lalu pastikan pilihan bertingkat konsisten.
        $desa = DesaWilayah::with(['kecamatan.kabupatenKota.provinsi'])->find($validatedData['desa_id']);
        $kecamatan = $desa?->kecamatan;
        $kabupaten = $kecamatan?->kabupatenKota;
        $provinsi = $kabupaten?->provinsi;

        if (
            !$desa || !$kecamatan || !$kabupaten || !$provinsi ||
            (int) $kecamatan->id_kecamatan !== (int) $validatedData['kecamatan_id'] ||
            (int) $kabupaten->id_kabupaten_kota !== (int) $validatedData['kabupaten_kota_id'] ||
            (int) $provinsi->id_provinsi !== (int) $validatedData['provinsi_id']
        ) {
            return back()->withErrors(['desa_id' => 'Kombinasi provinsi/kabupaten/kecamatan/desa tidak valid.'])->withInput();
        }

        // Susun alamat lengkap (dibatasi agar aman untuk kolom VARCHAR(255)).
        $namaKabupaten = str_starts_with($kabupaten->nama_kabupaten_kota, $kabupaten->jenis_wilayah)
            ? $kabupaten->nama_kabupaten_kota
            : $kabupaten->jenis_wilayah . ' ' . $kabupaten->nama_kabupaten_kota;

        $alamatLengkap = Str::limit(
            trim($validatedData['wilayah'])
                . ', ' . $desa->nama_desa
                . ', Kec. ' . $kecamatan->nama_kecamatan
                . ', ' . $namaKabupaten
                . ', ' . $provinsi->nama_provinsi,
            250,
            ''
        );

        // Cari id_sekolah jika kategori MBG / jika_mbg true
        $idSekolah = null;
        if ($jenisBencana->jika_mbg || str_contains(strtolower($jenisBencana->nama_bencana), 'mbg')) {
            if (!empty($validatedData['sekolah_id'])) {
                $sekolah = Sekolah::where('id_sekolah', $validatedData['sekolah_id'])->first();
                $idSekolah = $sekolah?->id_sekolah;
            }
        }

        // Simpan laporan, lalu bentuk kode_unik dari id_laporan yang benar-benar
        // dibuat database. Cara ini aman ketika id/sequence tidak berurutan
        // (mis. ada data uji yang diimpor dengan id manual) dan menghindari
        // bentrok kode saat ada dua laporan dikirim bersamaan.
        try {
            $laporan = DB::transaction(function () use (
                $validatedData,
                $masyarakat,
                $jenisBencana,
                $desa,
                $idSekolah,
                $tanggalKejadian,
                $waktuKejadianTime,
                $alamatLengkap
            ) {
                $laporan = Laporan::create([
                    // Kode sementara (unik) sampai id_laporan terbentuk.
                    'kode_unik' => 'TMP-' . Str::random(20),
                    'id_masyarakat' => $masyarakat->id_masyarakat,
                    'id_jenis_bencana' => $jenisBencana->id_jenis_bencana,
                    'id_desa' => $desa->id_desa,
                    'id_sekolah' => $idSekolah,
                    'judul_laporan' => Str::limit($jenisBencana->nama_bencana . ' di ' . $desa->nama_desa, 150, ''),
                    'deskripsi' => $validatedData['deskripsi'],
                    'tanggal_kejadian' => $tanggalKejadian,
                    'waktu_kejadian' => $waktuKejadianTime,
                    'tanggal_laporan' => Carbon::today(),
                    'waktu_laporan' => Carbon::now()->format('H:i:s'),
                    'alamat_lokasi' => $alamatLengkap,
                    'status_verifikasi' => 'Menunggu Verifikasi',
                    'status_penanganan' => 'Belum Ditangani',
                    // Tingkat keparahan ditetapkan oleh petugas saat verifikasi.
                    'tingkat_keparahan' => null,
                ]);

                $laporan->kode_unik = 'LPR-'
                    . $laporan->tanggal_laporan->format('Ymd')
                    . '-'
                    . str_pad((string) $laporan->id_laporan, 4, '0', STR_PAD_LEFT);
                $laporan->save();

                return $laporan;
            });
        } catch (\Throwable $e) {
            // Jangan tinggalkan file foto yatim jika penyimpanan laporan gagal.
            if ($fotoPath && is_file(public_path($fotoPath))) {
                @unlink(public_path($fotoPath));
            }

            throw $e;
        }

        $kodeUnik = $laporan->kode_unik;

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

        Log::info('Laporan baru dibuat', [
            'id_laporan' => $laporan->id_laporan,
            'kode_unik' => $kodeUnik,
            'id_masyarakat' => $masyarakat->id_masyarakat,
            'jenis_bencana' => $jenisBencana->nama_bencana,
        ]);

        return redirect()->route('laporan.buat')->with('success', 'Laporan darurat berhasil dikirim dan menunggu verifikasi. Kode laporan: ' . $kodeUnik);
    }
}
