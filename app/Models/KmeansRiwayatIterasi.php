<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KmeansRiwayatIterasi extends Model
{
    protected $table = 'kmeans_riwayat_iterasis';

    protected $fillable = [
        'kmeans_proses_id',
        'tahun',
        'iterasi',
        'cluster',

        // Fitur lama
        'tinggi_air_normal',
        'kk_normal',
        'jiwa_normal',

        // Fitur generik untuk dataset baru
        'fitur_1_normal',
        'fitur_2_normal',
        'fitur_3_normal',
    ];

    protected $casts = [
        'kmeans_proses_id'  => 'integer',
        'tahun'             => 'integer',
        'iterasi'           => 'integer',
        'cluster'           => 'integer',

        'tinggi_air_normal' => 'float',
        'kk_normal'         => 'float',
        'jiwa_normal'       => 'float',

        'fitur_1_normal'    => 'float',
        'fitur_2_normal'    => 'float',
        'fitur_3_normal'    => 'float',
    ];

    public function proses(): BelongsTo
    {
        return $this->belongsTo(
            KmeansProses::class,
            'kmeans_proses_id'
        );
    }
}
