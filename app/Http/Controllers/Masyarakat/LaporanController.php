<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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

        // Proses unggah foto bukti jika ada
        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/laporan'), $filename);
            $validatedData['foto_bukti'] = 'uploads/laporan/' . $filename;
        }

        // TODO: Simpan ke database (Model Laporan)
        // Laporan::create($validatedData);

        return redirect()->route('laporan.buat')->with('success', 'Laporan darurat berhasil dikirim dan menunggu verifikasi.');
    }
}
