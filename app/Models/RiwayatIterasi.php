<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatIterasi extends Model
{
    protected $fillable = [
        'tahun',
        'iterasi',
        'cluster',
        'tinggi_air_normal',
        'kk_normal',
        'jiwa_normal',
    ];
}
