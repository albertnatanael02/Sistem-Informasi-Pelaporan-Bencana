<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\DesaWilayah;
use App\Models\FotoLaporan;
use App\Models\JenisBencana;
use App\Models\Laporan;
use App\Models\Masyarakat;
use App\Models\Notifikasi;
use App\Models\Sekolah;
use App\Models\UpdateLaporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MasyarakatController extends Controller
{
    public function dashboard()
    {
        $masyarakat = Masyarakat::find(Session::get('user_id'));

        $laporan = Laporan::where('id_masyarakat', $masyarakat->id_masyarakat)->get();

        $stats = $laporan->reduce(function ($carry, $item) {
            $carry['total'] = ($carry['total'] ?? 0) + 1;
            if ($item->status_verifikasi === 'Menunggu Verifikasi') {
                $carry['menunggu'] = ($carry['menunggu'] ?? 0) + 1;
            }
            if ($item->status_verifikasi === 'Disetujui') {
                $carry['disetujui'] = ($carry['disetujui'] ?? 0) + 1;
            }
            if ($item->status_verifikasi === 'Ditolak') {
                $carry['ditolak'] = ($carry['ditolak'] ?? 0) + 1;
            }

            return $carry;
        }, ['total' => 0, 'menunggu' => 0, 'disetujui' => 0, 'ditolak' => 0]);

        $laporan_list = Laporan::where('id_masyarakat', $masyarakat->id_masyarakat)
            ->with(['jenisBencana', 'desaWilayah'])
            ->orderBy('tanggal_laporan', 'desc')
            ->limit(5)
            ->get();

        $notif_list = Notifikasi::where('id_masyarakat', $masyarakat->id_masyarakat)
            ->with('laporan')
            ->orderBy('id_notifikasi', 'desc')
            ->limit(5)
            ->get();

        return view('masyarakat.dashboard', compact('masyarakat', 'stats', 'laporan_list', 'notif_list'));
    }

    public function laporan()
    {
        $masyarakat = Masyarakat::find(Session::get('user_id'));
        $per_page = 10;
        $laporan_list = Laporan::where('id_masyarakat', $masyarakat->id_masyarakat)
            ->with(['jenisBencana', 'desaWilayah'])
            ->orderBy('tanggal_laporan', 'desc')
            ->paginate($per_page);

        return view('masyarakat.laporan', compact('laporan_list'));
    }

    public function buatLaporan(Request $request)
    {
        $masyarakat = Masyarakat::find(Session::get('user_id'));

        if ($request->isMethod('POST')) {
            $validated = $request->validate([
                'nik' => 'required',
                'nama_lengkap' => 'required',
                'jenis_bencana' => 'required',
                'desa_id' => 'required',
                'judul_laporan' => 'required',
                'deskripsi' => 'required',
                'tanggal_kejadian' => 'required|date',
                'waktu_kejadian' => 'required',
                'alamat_lokasi' => 'required',
            ]);

            $kode_unik = 'LAPORAN_'.strtoupper(substr(uniqid(), -6));

            $laporan = Laporan::create([
                'kode_unik' => $kode_unik,
                'id_masyarakat' => $masyarakat->id_masyarakat,
                'id_jenis_bencana' => $request->jenis_bencana,
                'id_desa' => $request->desa_id,
                'id_sekolah' => $request->sekolah_id,
                'judul_laporan' => $request->judul_laporan,
                'deskripsi' => $request->deskripsi,
                'tanggal_kejadian' => $request->tanggal_kejadian,
                'waktu_kejadian' => $request->waktu_kejadian,
                'alamat_lokasi' => $request->alamat_lokasi,
                'status_verifikasi' => 'Menunggu Verifikasi',
                'status_penanganan' => 'Belum Ditangani',
                'tingkat_keparahan' => 'Sedang',
                'tanggal_laporan' => now()->toDateString(),
                'waktu_laporan' => now()->toTimeString(),
            ]);

            if ($request->hasFile('foto_bukti')) {
                foreach ($request->file('foto_bukti') as $file) {
                    $path = $file->store('uploads/laporan', 'public');
                    FotoLaporan::create([
                        'id_laporan' => $laporan->id_laporan,
                        'url_foto' => asset('storage/'.$path),
                        'tanggal_upload' => now()->toDateString(),
                        'waktu_upload' => now()->toTimeString(),
                    ]);
                }
            }

            Notifikasi::create([
                'id_laporan' => $laporan->id_laporan,
                'id_masyarakat' => $masyarakat->id_masyarakat,
                'judul_notifikasi' => 'Laporan Berhasil Diterima',
                'isi_notifikasi' => 'Laporan Anda dengan Kode '.$kode_unik.' berhasil dikirim. Status: Menunggu Verifikasi.',
                'jenis_notifikasi' => 'INFO',
                'status_dibaca' => false,
                'tanggal_notifikasi' => now()->toDateString(),
                'waktu_kirim' => now()->toTimeString(),
            ]);

            return redirect()->route('masyarakat.cek-status', ['kode' => $kode_unik])
                ->with('success', "Berhasil! Laporan terkirim dengan Kode Unik: $kode_unik.");
        }

        $jenisBencana = JenisBencana::all();
        $desaWilayah = DesaWilayah::all();
        $sekolah = Sekolah::all();

        return view('masyarakat.buat-laporan', compact('masyarakat', 'jenisBencana', 'desaWilayah', 'sekolah'));
    }

    public function cekStatus(Request $request)
    {
        $kode = $request->input('kode_unik') ?? $request->query('kode');
        $laporan = null;
        $error = null;

        if ($kode) {
            $laporan = Laporan::where('kode_unik', $kode)->with([
                'jenisBencana',
                'desaWilayah',
                'sekolah',
            ])->first();

            if (! $laporan) {
                $error = "Laporan dengan kode unik '$kode' tidak ditemukan.";
            }
        }

        return view('masyarakat.cek-status', compact('laporan', 'error', 'kode'));
    }

    public function detailLaporan(Request $request)
    {
        $id_laporan = $request->query('id');
        $masyarakat = Masyarakat::find(Session::get('user_id'));

        $laporan = Laporan::with([
            'jenisBencana',
            'desaWilayah',
            'sekolah',
            'fotoLaporan',
            'updateLaporan.masyarakat',
            'riwayatStatus.petugas',
        ])->where('id_laporan', $id_laporan)
            ->where('id_masyarakat', $masyarakat->id_masyarakat)
            ->first();

        if (! $laporan) {
            return redirect()->route('masyarakat.laporan')->with('error', 'Laporan tidak ditemukan atau tidak milik Anda.');
        }

        return view('masyarakat.detail-laporan', compact('laporan'));
    }

    public function notifikasi()
    {
        $masyarakat = Masyarakat::find(Session::get('user_id'));
        $notif_list = Notifikasi::where('id_masyarakat', $masyarakat->id_masyarakat)
            ->with('laporan')
            ->orderBy('id_notifikasi', 'desc')
            ->paginate(10);

        $unread_count = Notifikasi::where('id_masyarakat', $masyarakat->id_masyarakat)
            ->where('status_dibaca', false)
            ->count();

        return view('masyarakat.notifikasi', compact('notif_list', 'unread_count'));
    }

    public function profil()
    {
        $masyarakat = Masyarakat::find(Session::get('user_id'));

        return view('masyarakat.profil', compact('masyarakat'));
    }

    public function updateProfil(Request $request)
    {
        $masyarakat = Masyarakat::find(Session::get('user_id'));

        $validated = $request->validate([
            'nik' => 'required',
            'nama_masyarakat' => 'required',
            'no_hp' => 'nullable',
            'username' => 'required',
        ]);

        try {
            Masyarakat::where('id_masyarakat', $masyarakat->id_masyarakat)->update($validated);

            return redirect()->route('masyarakat.profil')->with('success', 'Profil berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('masyarakat.profil')->with('error', 'Gagal update profil: '.$e->getMessage());
        }
    }

    public function registrasi()
    {
        return view('masyarakat.registrasi');
    }

    public function tambahUpdate(Request $request)
    {
        $id_laporan = $request->query('id');
        $masyarakat = Masyarakat::find(Session::get('user_id'));

        $laporan = Laporan::find($id_laporan);

        if (! $laporan || $laporan->id_masyarakat != $masyarakat->id_masyarakat) {
            return redirect()->route('masyarakat.laporan')->with('error', 'Laporan tidak ditemukan atau tidak milik Anda.');
        }

        if ($laporan->status_verifikasi !== 'Disetujui' || in_array($laporan->status_penanganan, ['Selesai', 'Ditutup'])) {
            return redirect()->route('masyarakat.detail-laporan', ['id' => $laporan->id_laporan])
                ->with('error', 'Tidak dapat update. Status laporan tidak sesuai.');
        }

        if ($request->isMethod('POST')) {
            $deskripsi = $request->input('deskripsi_update');
            $foto_update = null;

            if (empty($deskripsi)) {
                return back()->with('error', 'Deskripsi update wajib diisi.');
            }

            if ($request->hasFile('foto_update')) {
                $file = $request->file('foto_update');
                if ($file->getSize() <= 5 * 1024 * 1024) {
                    $path = $file->store('uploads/update', 'public');
                    $foto_update = asset('storage/'.$path);
                }
            }

            try {
                UpdateLaporan::create([
                    'id_laporan' => $id_laporan,
                    'id_masyarakat' => $masyarakat->id_masyarakat,
                    'deskripsi_update' => $deskripsi,
                    'foto_update' => $foto_update,
                    'tanggal_update' => now()->toDateString(),
                    'waktu_update' => now()->toTimeString(),
                ]);

                return redirect()->route('masyarakat.detail-laporan', ['id' => $laporan->id_laporan])->with('success', 'Update berhasil ditambahkan.');
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal menyimpan update: '.$e->getMessage());
            }
        }

        return view('masyarakat.tambah-update', compact('laporan'));
    }
}
