<?php

namespace Tests\Unit;

use App\Services\LaporanRuleService;
use PHPUnit\Framework\TestCase;

class VerifikasiLaporanTest extends TestCase
{
    private LaporanRuleService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LaporanRuleService();
    }

    public function test_petugas_ditolak_memverifikasi_laporan_di_luar_wilayah_tugas(): void
    {
        $hasil = $this->service->cekBolehVerifikasi(
            idDesaPetugas: 1,
            idDesaLaporan: 4,
            statusSaatIni: 'Menunggu Verifikasi',
            keputusan: 'Disetujui',
            alasan: null
        );

        $this->assertFalse($hasil['valid']);
        $this->assertEquals('Laporan berada di luar wilayah tugas petugas.', $hasil['pesan']);
    }

    public function test_gagal_verifikasi_ulang_laporan_yang_sudah_disetujui(): void
    {
        $hasil = $this->service->cekBolehVerifikasi(
            idDesaPetugas: 4,
            idDesaLaporan: 4,
            statusSaatIni: 'Disetujui',
            keputusan: 'Ditolak',
            alasan: 'Ubah keputusan'
        );

        $this->assertFalse($hasil['valid']);
        $this->assertEquals('Laporan ini sudah diverifikasi sebelumnya.', $hasil['pesan']);
    }

    public function test_gagal_verifikasi_dengan_keputusan_tidak_valid(): void
    {
        $hasil = $this->service->cekBolehVerifikasi(
            idDesaPetugas: 4,
            idDesaLaporan: 4,
            statusSaatIni: 'Menunggu Verifikasi',
            keputusan: 'Pending',
            alasan: null
        );

        $this->assertFalse($hasil['valid']);
        $this->assertEquals('Keputusan verifikasi tidak valid.', $hasil['pesan']);
    }

    public function test_gagal_menolak_laporan_tanpa_alasan(): void
    {
        $hasil = $this->service->cekBolehVerifikasi(
            idDesaPetugas: 4,
            idDesaLaporan: 4,
            statusSaatIni: 'Menunggu Verifikasi',
            keputusan: 'Ditolak',
            alasan: '   '
        );

        $this->assertFalse($hasil['valid']);
        $this->assertEquals('Alasan penolakan wajib diisi ketika menolak laporan.', $hasil['pesan']);
    }

    public function test_berhasil_menolak_laporan_dengan_alasan_valid(): void
    {
        $hasil = $this->service->cekBolehVerifikasi(
            idDesaPetugas: 4,
            idDesaLaporan: 4,
            statusSaatIni: 'Menunggu Verifikasi',
            keputusan: 'Ditolak',
            alasan: 'Bukti foto tidak sesuai dengan lokasi kejadian.'
        );

        $this->assertTrue($hasil['valid']);
        $this->assertEquals('Verifikasi dapat diproses.', $hasil['pesan']);
    }

    public function test_berhasil_menyetujui_laporan_di_wilayah_tugas(): void
    {
        $hasil = $this->service->cekBolehVerifikasi(
            idDesaPetugas: 4,
            idDesaLaporan: 4,
            statusSaatIni: 'Menunggu Verifikasi',
            keputusan: 'Disetujui',
            alasan: null
        );

        $this->assertTrue($hasil['valid']);
        $this->assertEquals('Verifikasi dapat diproses.', $hasil['pesan']);
    }
}