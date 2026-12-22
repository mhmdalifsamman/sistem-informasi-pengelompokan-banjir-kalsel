<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    protected $fillable = [
        'kecamatan',
        'kelurahan',
        'alamat',
        'jenis_banjir',
        'tinggi_air',
        'kk_terdampak',
        'jiwa_terdampak',
        'cluster',
        'tahun',
        'bulan',
        'latitude',
        'longitude',
        'nomor_excel',
        'tanggal_kejadian',
        'penyebab',
        'meninggal',
        'hilang',
        'luka',
        'mengungsi',
        'rumah_terendam',
        'rusak_ringan',
        'rusak_sedang',
        'rusak_berat',
        'sawah_terendam',
        'durasi_genangan',
        'durasi_air_pasang',
        'dampak_lingkungan',
        'usulan_penanganan',
        'sumber_data',
        'keterangan',
        'status_data',
    ];
}
