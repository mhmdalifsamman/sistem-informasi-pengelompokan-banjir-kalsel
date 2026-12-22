<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CentroidAwal extends Model
{
    protected $fillable = [
        'tahun',
        'cluster',
        'tinggi_air_normal',
        'kk_normal',
        'jiwa_normal',
    ];
}
