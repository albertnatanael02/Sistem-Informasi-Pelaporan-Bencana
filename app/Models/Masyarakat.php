<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Masyarakat extends Authenticatable
{
    protected $table = 'masyarakat';

    protected $primaryKey = 'id_masyarakat';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'id_desa',
        'nik',
        'nama_masyarakat',
        'no_hp',
        'username',
        'password_hash',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function getAuthPassword(): string
    {
        return (string) $this->password_hash;
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(
            DesaWilayah::class,
            'id_desa',
            'id_desa'
        );
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(
            Laporan::class,
            'id_masyarakat',
            'id_masyarakat'
        );
    }
}
