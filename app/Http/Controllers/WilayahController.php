<?php

namespace App\Http\Controllers;

use App\Models\DesaWilayah;
use App\Models\KabupatenKota;
use App\Models\Kecamatan;

class WilayahController extends Controller
{
    /**
     * Daftar kabupaten/kota berdasarkan provinsi.
     */
    public function kabupaten($idProvinsi)
    {
        return KabupatenKota::where('id_provinsi', $idProvinsi)
            ->orderBy('nama_kabupaten_kota')
            ->get()
            ->map(fn ($item) => [
                'id' => $item->id_kabupaten_kota,
                'nama' => str_starts_with($item->nama_kabupaten_kota, $item->jenis_wilayah)
                    ? $item->nama_kabupaten_kota
                    : $item->jenis_wilayah . ' ' . $item->nama_kabupaten_kota,
            ]);
    }

    /**
     * Daftar kecamatan berdasarkan kabupaten/kota.
     */
    public function kecamatan($idKabupatenKota)
    {
        return Kecamatan::where('id_kabupaten_kota', $idKabupatenKota)
            ->orderBy('nama_kecamatan')
            ->get()
            ->map(fn ($item) => [
                'id' => $item->id_kecamatan,
                'nama' => $item->nama_kecamatan,
            ]);
    }

    /**
     * Daftar desa/kelurahan berdasarkan kecamatan.
     */
    public function desa($idKecamatan)
    {
        return DesaWilayah::where('id_kecamatan', $idKecamatan)
            ->orderBy('nama_desa')
            ->get()
            ->map(fn ($item) => [
                'id' => $item->id_desa,
                'nama' => $item->nama_desa,
            ]);
    }
}
