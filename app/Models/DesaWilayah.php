<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DesaWilayah extends Model
{
    protected $table = 'desa_wilayah';

    protected $primaryKey = 'id_desa';

    public $timestamps = false;

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_desa', 'id_desa');
    }
}
