<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sekolah extends Model
{
    protected $table = 'sekolah';

    protected $primaryKey = 'id_sekolah';

    public $timestamps = false;

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'id_sekolah', 'id_sekolah');
    }
}
