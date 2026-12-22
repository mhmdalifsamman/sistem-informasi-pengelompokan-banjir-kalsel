<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilKmeans extends Model
{
    protected $table = 'hasil_kmeans';

    protected $fillable = [
        'tahun',
        'jumlah_data',
        'iterasi',
        'konvergen',
        'sse',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'jumlah_data' => 'integer',
        'iterasi' => 'integer',
        'konvergen' => 'boolean',
        'sse' => 'float',
    ];
}
