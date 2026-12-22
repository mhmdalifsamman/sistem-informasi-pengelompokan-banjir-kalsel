<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerhitunganJarak extends Model
{
    protected $fillable = [
        'tahun',
        'iterasi',
        'wilayah_id',
        'jarak_c1',
        'jarak_c2',
        'jarak_c3',
        'cluster',
    ];
}
