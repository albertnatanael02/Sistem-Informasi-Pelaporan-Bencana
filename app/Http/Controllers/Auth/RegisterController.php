<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\DesaWilayah;
use App\Models\Masyarakat;
use App\Models\Provinsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman registrasi masyarakat.
     */
    public function showRegistrationForm()
    {
        $provinsis = Provinsi::orderBy('nama_provinsi')->get();

        return view('auth.register', compact('provinsis'));
    }

    /**
     * Memproses registrasi masyarakat.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nik' => [
                'required',
                'digits:16',
                'unique:masyarakat,nik',
            ],

            'nama_masyarakat' => [
                'required',
                'string',
                'max:255',
            ],

            'username' => [
                'required',
                'string',
                'min:4',
                'max:50',
                'alpha_dash',
                Rule::unique('masyarakat', 'username'),
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'no_hp' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[0-9]+$/',
            ],

            'id_desa' => [
                'required',
                'exists:desa_wilayah,id_desa',
            ],

            'provinsi_id' => [
                'required',
                'integer',
                'exists:provinsi,id_provinsi',
            ],

            'kabupaten_kota_id' => [
                'required',
                'integer',
                'exists:kabupaten_kota,id_kabupaten_kota',
            ],

            'kecamatan_id' => [
                'required',
                'integer',
                'exists:kecamatan,id_kecamatan',
            ],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 angka.',
            'nik.unique' => 'NIK sudah terdaftar.',

            'nama_masyarakat.required' => 'Nama lengkap wajib diisi.',

            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 4 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',

            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka.',
            'no_hp.max' => 'Nomor HP maksimal 20 angka.',
            'id_desa.required' => 'Desa / Kelurahan wajib dipilih.',
            'id_desa.exists' => 'Desa yang dipilih tidak valid.',
            'provinsi_id.required' => 'Provinsi wajib dipilih.',
            'provinsi_id.exists' => 'Provinsi yang dipilih tidak valid.',
            'kabupaten_kota_id.required' => 'Kabupaten / Kota wajib dipilih.',
            'kabupaten_kota_id.exists' => 'Kabupaten / Kota yang dipilih tidak valid.',
            'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
            'kecamatan_id.exists' => 'Kecamatan yang dipilih tidak valid.',
        ]);

        // Pastikan pilihan wilayah bertingkat konsisten (desa benar-benar
        // berada di kecamatan, kabupaten, dan provinsi yang dipilih).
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

        // Buat akun masyarakat.
        Masyarakat::create([
            'nik' => $validated['nik'],
            'nama_masyarakat' => $validated['nama_masyarakat'],
            'username' => $validated['username'],
            'password_hash' => Hash::make($validated['password']),
            'id_desa' => $validated['id_desa'],
            'no_hp' => $validated['no_hp'] ?? null,
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login menggunakan akun Anda.');
    }
}
