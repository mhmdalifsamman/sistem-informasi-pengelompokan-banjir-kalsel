<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tidak menambahkan relasi unit analisis.
        // Centroid disimpan berdasarkan proses, tahun, dan cluster.
    }

    public function down(): void
    {
        // Tidak ada perubahan skema yang perlu dibatalkan.
    }
};
