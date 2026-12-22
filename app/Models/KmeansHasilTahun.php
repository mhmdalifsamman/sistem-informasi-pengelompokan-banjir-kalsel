<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KmeansHasilTahun extends Model
{
    protected $table = 'kmeans_hasil_tahuns';

    protected $fillable = [
        'kmeans_proses_id',
        'tahun',
        'jumlah_data',
        'iterasi',
        'konvergen',
        'sse',
    ];

    protected $casts = [
        'kmeans_proses_id' => 'integer',
        'tahun'            => 'integer',
        'jumlah_data'      => 'integer',
        'iterasi'          => 'integer',
        'konvergen'        => 'boolean',
        'sse'              => 'float',
    ];

    public function proses(): BelongsTo
    {
        return $this->belongsTo(
            KmeansProses::class,
            'kmeans_proses_id'
        );
    }
}
