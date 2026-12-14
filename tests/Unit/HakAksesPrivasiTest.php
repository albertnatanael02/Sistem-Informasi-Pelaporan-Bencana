<?php

namespace Tests\Unit;

use App\Services\LaporanRuleService;
use PHPUnit\Framework\TestCase;

class HakAksesPrivasiTest extends TestCase
{
    private LaporanRuleService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LaporanRuleService();
    }

    public function test_data_publik_tidak_menampilkan_nik_dan_identitas_pelapor(): void
    {
        $dataAsli = [
            'kode_unik' => 'LAP-2026-0001',
            'judul_laporan' => 'Dugaan Keracunan MBG',
            'nik' => '3204080101990001',
            'nama_masyarakat' => 'Siti Aminah',
            'no_hp' => '081234567890',
            'status_penanganan' => 'Sedang Ditangani',
        ];

        $hasil = $this->service->filterDataPublik($dataAsli);

        $this->assertArrayNotHasKey('nik', $hasil);
        $this->assertArrayNotHasKey('nama_masyarakat', $hasil);
        $this->assertArrayNotHasKey('no_hp', $hasil);
        $this->assertArrayHasKey('kode_unik', $hasil);
    }

    public function test_hanya_admin_boleh_mengelola_akun_petugas(): void
    {
        $this->assertTrue($this->service->cekHakAksesFitur('admin', 'kelola_petugas'));
        $this->assertFalse($this->service->cekHakAksesFitur('petugas', 'kelola_petugas'));
        $this->assertFalse($this->service->cekHakAksesFitur('masyarakat', 'kelola_petugas'));
    }

    public function test_hanya_petugas_boleh_memverifikasi_laporan(): void
    {
        $this->assertTrue($this->service->cekHakAksesFitur('petugas', 'verifikasi_laporan'));
        $this->assertFalse($this->service->cekHakAksesFitur('masyarakat', 'verifikasi_laporan'));
        $this->assertFalse($this->service->cekHakAksesFitur('guest', 'verifikasi_laporan'));
    }

    public function test_guest_boleh_lapor_dan_lacak_kode_unik(): void
    {
        $this->assertTrue($this->service->cekHakAksesFitur('guest', 'buat_laporan'));
        $this->assertTrue($this->service->cekHakAksesFitur('guest', 'lacak_kode_unik'));
        $this->assertFalse($this->service->cekHakAksesFitur('guest', 'update_laporan_sendiri'));
    }

    public function test_masyarakat_tidak_bisa_mengakses_laporan_pengguna_lain(): void
    {
        $this->assertTrue($this->service->bolehAksesLaporanPribadi('masyarakat', 1, 1));
        $this->assertFalse($this->service->bolehAksesLaporanPribadi('masyarakat', 1, 2));
        $this->assertTrue($this->service->bolehAksesLaporanPribadi('petugas', 10, 2));
    }
}