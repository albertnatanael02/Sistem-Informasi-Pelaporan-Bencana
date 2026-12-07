<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Masyarakat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    /**
     * Menampilkan halaman registrasi masyarakat.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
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
                'regex:/^[0-9+]+$/',
            ],

            'id_desa' => [
                'nullable',
                'exists:desa_wilayah,id_desa',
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

            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka dan tanda plus (+).',
            'id_desa.exists' => 'Desa yang dipilih tidak valid.',
        ]);

        // Buat akun masyarakat.
        Masyarakat::create([
            'nik' => $validated['nik'],
            'nama_masyarakat' => $validated['nama_masyarakat'],
            'username' => $validated['username'],
            'password_hash' => Hash::make($validated['password']),
            'id_desa' => $validated['id_desa'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login menggunakan akun Anda.');
    }
}
