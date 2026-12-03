<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Masyarakat extends Model
{
    protected $table = 'masyarakat';

    protected $primaryKey = 'id_masyarakat';

    public $timestamps = false;

    protected $fillable = [
        'id_desa', 'nik', 'nama_masyarakat', 'no_hp', 'username', 'password_hash',
    ];
}
