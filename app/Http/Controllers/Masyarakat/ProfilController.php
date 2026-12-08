<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Masyarakat;

class ProfilController extends Controller
{
    public function index()
    {
        $masyarakat = Auth::guard('masyarakat')->user();
        return view('masyarakat.profil', compact('masyarakat'));
    }

    public function update(Request $request)
    {
        $masyarakat = Auth::guard('masyarakat')->user();

        $request->validate([
            'nama_masyarakat' => 'required|string|max:255',
            'nik' => 'required|string|size:16',
            'no_hp' => 'nullable|string|max:20',
            'username' => 'required|string|max:100|unique:masyarakat,username,' . $masyarakat->id_masyarakat . ',id_masyarakat',
            'password' => 'nullable|min:8',
        ], [
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $masyarakat->nama_masyarakat = $request->nama_masyarakat;
        $masyarakat->nik = $request->nik;
        $masyarakat->no_hp = $request->no_hp;
        $masyarakat->username = $request->username;

        if ($request->filled('password')) {
            $masyarakat->password_hash = Hash::make($request->password);
        }

        $masyarakat->save();

        return redirect()->route('profil.index')->with('success', 'Profil berhasil diperbarui.');
    }
}
