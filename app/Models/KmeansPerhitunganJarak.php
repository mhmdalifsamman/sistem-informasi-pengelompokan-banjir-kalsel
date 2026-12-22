<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KmeansPerhitunganJarak extends Model
{
    protected $table = 'kmeans_perhitungan_jaraks';

    protected $fillable = [
        'kmeans_proses_id',
        'wilayah_id',
        'kmeans_unit_analisis_id',
        'tahun',
        'iterasi',
        'jarak_c1',
        'jarak_c2',
        'jarak_c3',
        'cluster',
    ];

    protected $casts = [
        'kmeans_proses_id'        => 'integer',
        'wilayah_id'              => 'integer',
        'kmeans_unit_analisis_id' => 'integer',
        'tahun'                   => 'integer',
        'iterasi'                 => 'integer',
        'jarak_c1'                => 'float',
        'jarak_c2'                => 'float',
        'jarak_c3'                => 'float',
        'cluster'                 => 'integer',
    ];

    public function proses(): BelongsTo
    {
        return $this->belongsTo(
            KmeansProses::class,
            'kmeans_proses_id'
        );
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(
            Wilayah::class,
            'wilayah_id'
        );
    }

    public function unitAnalisis(): BelongsTo
    {
        return $this->belongsTo(
            KmeansUnitAnalisis::class,
            'kmeans_unit_analisis_id'
        );
    }
}
