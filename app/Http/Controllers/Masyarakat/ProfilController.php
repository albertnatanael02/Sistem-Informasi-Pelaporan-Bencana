<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\DesaWilayah;
use App\Models\Provinsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfilController extends Controller
{
    public function index()
    {
        $masyarakat = Auth::guard('masyarakat')->user();
        $masyarakat->load('desa.kecamatan.kabupatenKota.provinsi');

        $provinsis = Provinsi::orderBy('nama_provinsi')->get();

        return view('masyarakat.profil', compact('masyarakat', 'provinsis'));
    }

    public function update(Request $request)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $validated = $request->validate([
            'nama_masyarakat' => 'required|string|max:255',
            'nik' => 'required|string|size:16',
            'no_hp' => 'nullable|string|max:20',
            'username' => 'required|string|max:100|unique:masyarakat,username,' . $masyarakat->id_masyarakat . ',id_masyarakat',
            'password' => 'nullable|min:8',
            'provinsi_id' => 'required|integer|exists:provinsi,id_provinsi',
            'kabupaten_kota_id' => 'required|integer|exists:kabupaten_kota,id_kabupaten_kota',
            'kecamatan_id' => 'required|integer|exists:kecamatan,id_kecamatan',
            'id_desa' => 'required|integer|exists:desa_wilayah,id_desa',
        ], [
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'provinsi_id.required' => 'Provinsi wajib dipilih.',
            'kabupaten_kota_id.required' => 'Kabupaten / Kota wajib dipilih.',
            'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
            'id_desa.required' => 'Desa / Kelurahan wajib dipilih.',
            'id_desa.exists' => 'Desa yang dipilih tidak valid.',
        ]);

        // Pastikan pilihan wilayah bertingkat konsisten dengan urutan
        // provinsi -> kabupaten/kota -> kecamatan -> desa.
        $desa = DesaWilayah::with(['kecamatan.kabupatenKota.provinsi'])
            ->find($validated['id_desa']);

        $kecamatan = $desa?->kecamatan;
        $kabupaten = $kecamatan?->kabupatenKota;
        $provinsi = $kabupaten?->provinsi;

        if (
            !$desa || !$kecamatan || !$kabupaten || !$provinsi ||
            (int) $kecamatan->id_kecamatan !== (int) $validated['kecamatan_id'] ||
            (int) $kabupaten->id_kabupaten_kota !== (int) $validated['kabupaten_kota_id'] ||
            (int) $provinsi->id_provinsi !== (int) $validated['provinsi_id']
        ) {
            throw ValidationException::withMessages([
                'id_desa' => 'Kombinasi provinsi, kabupaten/kota, kecamatan, dan desa tidak valid.',
            ]);
        }

        $masyarakat->nama_masyarakat = $validated['nama_masyarakat'];
        $masyarakat->nik = $validated['nik'];
        $masyarakat->no_hp = $validated['no_hp'] ?? null;
        $masyarakat->username = $validated['username'];
        $masyarakat->id_desa = $validated['id_desa'];

        if ($request->filled('password')) {
            $masyarakat->password_hash = Hash::make($validated['password']);
        }

        $masyarakat->save();

        return redirect()->route('profil.index')->with('success', 'Profil berhasil diperbarui.');
    }
}
