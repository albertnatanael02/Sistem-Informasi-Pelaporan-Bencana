<?php

namespace Tests\Unit;

use App\Services\LaporanRuleService;
use PHPUnit\Framework\TestCase;

class PenangananStatusTest extends TestCase
{
    private LaporanRuleService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LaporanRuleService();
    }

    public function test_gagal_ubah_status_penanganan_jika_belum_disetujui(): void
    {
        $hasil = $this->service->validasiTransisiStatusPenanganan(
            'Menunggu Verifikasi',
            'Belum Ditangani',
            'Sedang Ditangani'
        );

        $this->assertFalse($hasil['valid']);
        $this->assertEquals('Status penanganan hanya dapat diubah untuk laporan yang sudah disetujui.', $hasil['pesan']);
    }

    public function test_berhasil_transisi_belum_ditangani_ke_sedang_ditangani(): void
    {
        $hasil = $this->service->validasiTransisiStatusPenanganan(
            'Disetujui',
            'Belum Ditangani',
            'Sedang Ditangani'
        );

        $this->assertTrue($hasil['valid']);
        $this->assertEquals('Transisi status penanganan valid.', $hasil['pesan']);
    }

    public function test_berhasil_transisi_sedang_ditangani_ke_selesai(): void
    {
        $hasil = $this->service->validasiTransisiStatusPenanganan(
            'Disetujui',
            'Sedang Ditangani',
            'Selesai'
        );

        $this->assertTrue($hasil['valid']);
        $this->assertEquals('Transisi status penanganan valid.', $hasil['pesan']);
    }

    public function test_gagal_melompati_status_langsung_ke_selesai(): void
    {
        $hasil = $this->service->validasiTransisiStatusPenanganan(
            'Disetujui',
            'Belum Ditangani',
            'Selesai'
        );

        $this->assertFalse($hasil['valid']);
    }

    public function test_gagal_mengubah_status_laporan_yang_sudah_selesai(): void
    {
        $hasil = $this->service->validasiTransisiStatusPenanganan(
            'Disetujui',
            'Selesai',
            'Sedang Ditangani'
        );

        $this->assertFalse($hasil['valid']);
    }

    public function test_validasi_nilai_tingkat_keparahan(): void
    {
        $this->assertTrue($this->service->bolehUbahTingkatKeparahan('Disetujui', 'Tinggi'));
        $this->assertFalse($this->service->bolehUbahTingkatKeparahan('Disetujui', 'Kritis'));
        $this->assertFalse($this->service->bolehUbahTingkatKeparahan('Ditolak', 'Rendah'));
    }

    public function test_aturan_update_warga_pada_laporan_aktif_dan_selesai(): void
    {
        $this->assertTrue($this->service->bolehTambahUpdateWarga('Disetujui', 'Sedang Ditangani'));
        $this->assertFalse($this->service->bolehTambahUpdateWarga('Disetujui', 'Selesai'));
        $this->assertFalse($this->service->bolehTambahUpdateWarga('Ditolak', 'Belum Ditangani'));
    }
}