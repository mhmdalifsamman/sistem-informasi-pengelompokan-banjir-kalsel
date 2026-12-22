<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KmeansUnitAnalisisSumber extends Model
{
    protected $table = 'kmeans_unit_analisis_sumber';

    protected $fillable = [
        'kmeans_unit_analisis_id',
        'id_data',
    ];

    protected $casts = [
        'kmeans_unit_analisis_id' => 'integer',
        'id_data' => 'integer',
    ];

    public function unitAnalisis(): BelongsTo
    {
        return $this->belongsTo(
            KmeansUnitAnalisis::class,
            'kmeans_unit_analisis_id'
        );
    }
}
