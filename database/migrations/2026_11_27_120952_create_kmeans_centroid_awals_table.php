<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kmeans_centroid_awals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kmeans_proses_id')
                ->constrained('kmeans_proses')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('tahun');

            $table->unsignedTinyInteger('cluster');

            $table->double('tinggi_air_normal');

            $table->double('kk_normal');

            $table->double('jiwa_normal');

            $table->timestamps();

            $table->unique(
                ['kmeans_proses_id', 'tahun', 'cluster'],
                'kmeans_centroid_proses_tahun_cluster_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kmeans_centroid_awals');
    }
};
