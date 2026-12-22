<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kelurahan;

class Kecamatan extends Model
{
    protected $table = 'kecamatans';

    protected $fillable = [
        'nama'
    ];

    // Relasi Kecamatan memiliki banyak Kelurahan
    public function kelurahan()
    {
        return $this->hasMany(Kelurahan::class);
    }
}
