<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kmeans_riwayat_iterasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kmeans_proses_id')
                ->constrained('kmeans_proses')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('tahun');

            $table->unsignedInteger('iterasi');

            $table->unsignedTinyInteger('cluster');

            $table->double('tinggi_air_normal');

            $table->double('kk_normal');

            $table->double('jiwa_normal');

            $table->timestamps();

            $table->unique(
                ['kmeans_proses_id', 'tahun', 'iterasi', 'cluster'],
                'kmeans_riwayat_proses_tahun_iterasi_cluster_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kmeans_riwayat_iterasis');
    }
};
