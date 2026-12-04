<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Laporan extends Model
{
    protected $table = 'laporan';
    protected $primaryKey = 'id_laporan';
    public $timestamps = false;

    protected $fillable = [
        'kode_unik',
        'id_masyarakat',
        'id_jenis_bencana',
        'id_desa',
        'id_sekolah',
        'judul_laporan',
        'deskripsi',
        'tanggal_kejadian',
        'waktu_kejadian',
        'tanggal_laporan',
        'waktu_laporan',
        'alamat_lokasi',
        'status_verifikasi',
        'status_penanganan',
        'tingkat_keparahan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kejadian' => 'date',
            'tanggal_laporan' => 'date',
        ];
    }

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(Masyarakat::class, 'id_masyarakat', 'id_masyarakat');
    }

    public function jenisBencana(): BelongsTo
    {
        return $this->belongsTo(JenisBencana::class, 'id_jenis_bencana', 'id_jenis_bencana');
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(DesaWilayah::class, 'id_desa', 'id_desa');
    }

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class, 'id_sekolah', 'id_sekolah');
    }

    public function fotoLaporan(): HasMany
    {
        return $this->hasMany(FotoLaporan::class, 'id_laporan', 'id_laporan');
    }

    public function updateLaporan(): HasMany
    {
        return $this->hasMany(UpdateLaporan::class, 'id_laporan', 'id_laporan');
    }

    public function verifikasiLaporan(): HasOne
    {
        return $this->hasOne(VerifikasiLaporan::class, 'id_laporan', 'id_laporan');
    }

    public function penanganan(): HasMany
    {
        return $this->hasMany(Penanganan::class, 'id_laporan', 'id_laporan');
    }

    public function riwayatStatusLaporan(): HasMany
    {
        return $this->hasMany(RiwayatStatusLaporan::class, 'id_laporan', 'id_laporan');
    }

    public function pengumumanWilayah(): HasMany
    {
        return $this->hasMany(PengumumanWilayah::class, 'id_laporan', 'id_laporan');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_laporan', 'id_laporan');
    }
}
