<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KabupatenKota extends Model
{
    protected $table = 'kabupaten_kota';
    protected $primaryKey = 'id_kabupaten_kota';
    public $timestamps = false;

    protected $fillable = [
        'id_provinsi',
        'nama_kabupaten_kota',
        'jenis_wilayah',
    ];

    public function provinsi(): BelongsTo
    {
        return $this->belongsTo(Provinsi::class, 'id_provinsi', 'id_provinsi');
    }

    public function kecamatan(): HasMany
    {
        return $this->hasMany(Kecamatan::class, 'id_kabupaten_kota', 'id_kabupaten_kota');
    }
}
