<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KmeansProses extends Model
{
    protected $table = 'kmeans_proses';

    protected $fillable = [
        'versi',
        'nama_proses',
        'jenis_dataset',
        'status',
        'jumlah_data',
        'total_iterasi',
        'total_sse',
        'tanggal_mulai',
        'tanggal_selesai',
    ];
    protected $casts = [
        'versi'           => 'integer',
        'jumlah_data'     => 'integer',
        'total_iterasi'   => 'integer',
        'total_sse'       => 'float',
        'tanggal_mulai'   => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function hasilTahuns(): HasMany
    {
        return $this->hasMany(KmeansHasilTahun::class, 'kmeans_proses_id');
    }

    public function normalisasis(): HasMany
    {
        return $this->hasMany(KmeansNormalisasi::class, 'kmeans_proses_id');
    }

    public function centroidAwals(): HasMany
    {
        return $this->hasMany(KmeansCentroidAwal::class, 'kmeans_proses_id');
    }

    public function riwayatIterasis(): HasMany
    {
        return $this->hasMany(KmeansRiwayatIterasi::class, 'kmeans_proses_id');
    }

    public function perhitunganJaraks(): HasMany
    {
        return $this->hasMany(KmeansPerhitunganJarak::class, 'kmeans_proses_id');
    }
    public function hasilClusters(): HasMany
    {
        return $this->hasMany(
            KmeansHasilCluster::class,
            'kmeans_proses_id'
        );
    }
}
