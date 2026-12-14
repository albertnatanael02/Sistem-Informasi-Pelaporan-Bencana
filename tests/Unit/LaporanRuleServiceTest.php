<?php

namespace Tests\Unit;

use App\Services\LaporanRuleService;
use PHPUnit\Framework\TestCase;

class LaporanRuleServiceTest extends TestCase
{
    private LaporanRuleService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LaporanRuleService();
    }

    public function test_tolak_laporan_tanpa_alasan_gagal(): void
    {
        $hasil = $this->service->validasiKeputusanVerifikasi('Menunggu Verifikasi', 'Ditolak', '');
        $this->assertFalse($hasil);
    }

    public function test_tolak_laporan_dengan_alasan_berhasil(): void
    {
        $hasil = $this->service->validasiKeputusanVerifikasi('Menunggu Verifikasi', 'Ditolak', 'Data duplikat');
        $this->assertTrue($hasil);
    }

    public function test_tidak_bisa_verifikasi_ulang_laporan_yang_sudah_diproses(): void
    {
        $hasil = $this->service->validasiKeputusanVerifikasi('Disetujui', 'Ditolak', 'Alasan apapun');
        $this->assertFalse($hasil);
    }

    public function test_keracunan_mbg_wajib_pilih_sekolah(): void
    {
        $this->assertFalse($this->service->validasiSekolahUntukMbg(true, null));
        $this->assertTrue($this->service->validasiSekolahUntukMbg(true, 1));
        $this->assertTrue($this->service->validasiSekolahUntukMbg(false, null));
    }

    public function test_hanya_laporan_disetujui_boleh_beri_tingkat_keparahan(): void
    {
        $this->assertTrue($this->service->bolehUbahTingkatKeparahan('Disetujui'));
        $this->assertFalse($this->service->bolehUbahTingkatKeparahan('Menunggu Verifikasi'));
        $this->assertFalse($this->service->bolehUbahTingkatKeparahan('Ditolak'));
    }

    public function test_format_kode_unik_laporan(): void
    {
        $kode = $this->service->buatKodeUnik(2026, 12);
        $this->assertEquals('LAP-2026-0012', $kode);
    }
}