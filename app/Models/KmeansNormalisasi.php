<?php
    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class KmeansNormalisasi extends Model
    {
    protected $table = 'kmeans_normalisasis';

    protected $fillable = [
        'kmeans_proses_id',
        'wilayah_id',
        'kmeans_unit_analisis_id',
        'tahun',

        // Fitur normalisasi lama
        'tinggi_air_normal',
        'kk_normal',
        'jiwa_normal',

        // Fitur normalisasi generik
        'fitur_1_normal',
        'fitur_2_normal',
        'fitur_3_normal',
    ];

    protected $casts = [
        'kmeans_proses_id'        => 'integer',
        'wilayah_id'              => 'integer',
        'kmeans_unit_analisis_id' => 'integer',
        'tahun'                   => 'integer',

        'tinggi_air_normal'       => 'float',
        'kk_normal'               => 'float',
        'jiwa_normal'             => 'float',

        'fitur_1_normal'          => 'float',
        'fitur_2_normal'          => 'float',
        'fitur_3_normal'          => 'float',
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
