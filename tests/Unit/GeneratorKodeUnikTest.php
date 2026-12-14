<?php

namespace Tests\Unit;

use App\Services\LaporanRuleService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class GeneratorKodeUnikTest extends TestCase
{
    private LaporanRuleService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LaporanRuleService();
    }

    public function test_generate_kode_unik_dengan_padding_empat_digit(): void
    {
        $this->assertEquals('LAP-2026-0001', $this->service->buatKodeUnik(2026, 1));
        $this->assertEquals('LAP-2026-0042', $this->service->buatKodeUnik(2026, 42));
        $this->assertEquals('LAP-2026-0999', $this->service->buatKodeUnik(2026, 999));
    }

    public function test_generate_kode_unik_urutan_lebih_dari_empat_digit(): void
    {
        $this->assertEquals('LAP-2026-10000', $this->service->buatKodeUnik(2026, 10000));
    }

    public function test_gagal_generate_jika_urutan_nol_atau_negatif(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nomor urutan laporan harus lebih besar dari nol.');

        $this->service->buatKodeUnik(2026, 0);
    }

    public function test_gagal_generate_jika_tahun_tidak_valid(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Tahun tidak valid untuk pembuatan kode unik.');

        $this->service->buatKodeUnik(1999, 5);
    }

    public function test_validasi_format_kode_unik_yang_benar_dan_salah(): void
    {
        $this->assertTrue($this->service->validasiFormatKodeUnik('LAP-2026-0001'));
        $this->assertTrue($this->service->validasiFormatKodeUnik('  lap-2026-10005  '));
        $this->assertFalse($this->service->validasiFormatKodeUnik('SIPB-2026-001'));
        $this->assertFalse($this->service->validasiFormatKodeUnik('LAP-26-0001'));
        $this->assertFalse($this->service->validasiFormatKodeUnik(''));
    }
}