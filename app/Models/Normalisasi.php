<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Normalisasi extends Model
{
    protected $fillable = [
        'wilayah_id',
        'tahun',
        'tinggi_air_normal',
        'kk_normal',
        'jiwa_normal',
    ];
}
