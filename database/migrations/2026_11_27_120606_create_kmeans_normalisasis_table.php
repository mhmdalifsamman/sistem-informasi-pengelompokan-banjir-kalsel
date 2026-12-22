<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kmeans_normalisasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kmeans_proses_id')
                ->constrained('kmeans_proses')
                ->cascadeOnDelete();

            $table->foreignId('wilayah_id')
                ->constrained('wilayahs')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('tahun');

            $table->double('tinggi_air_normal');

            $table->double('kk_normal');

            $table->double('jiwa_normal');

            $table->timestamps();

            $table->unique(
                ['kmeans_proses_id', 'wilayah_id'],
                'kmeans_normalisasi_proses_wilayah_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kmeans_normalisasis');
    }
};
