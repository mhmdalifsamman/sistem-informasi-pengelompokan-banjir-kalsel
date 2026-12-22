<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KmeansHasilCluster extends Model
{
    protected $table = 'kmeans_hasil_clusters';

    protected $fillable = [
        'kmeans_proses_id',
        'wilayah_id',
        'kmeans_unit_analisis_id',
        'tahun',
        'cluster',
    ];

    protected $casts = [
        'kmeans_proses_id'        => 'integer',
        'wilayah_id'              => 'integer',
        'kmeans_unit_analisis_id' => 'integer',
        'tahun'                   => 'integer',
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
