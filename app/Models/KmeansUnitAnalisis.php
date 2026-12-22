<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KmeansUnitAnalisis extends Model
{
    protected $table = 'kmeans_unit_analisis';

    protected $fillable = [
        'jenis_dataset',
        'kode_unit',
        'tahun',
        'kabupaten_kota',
        'kecamatan',
        'kelurahan',
        'fitur_1',
        'fitur_2',
        'fitur_3',
        'jumlah_data_sumber',
        'status_validasi',
        'keterangan_validasi',
    ];

    protected $casts = [
        'tahun'              => 'integer',
        'fitur_1'            => 'float',
        'fitur_2'            => 'float',
        'fitur_3'            => 'float',
        'jumlah_data_sumber' => 'integer',
    ];

    public function sumber(): HasMany
    {
        return $this->hasMany(
            KmeansUnitAnalisisSumber::class,
            'kmeans_unit_analisis_id'
        );
    }
}
