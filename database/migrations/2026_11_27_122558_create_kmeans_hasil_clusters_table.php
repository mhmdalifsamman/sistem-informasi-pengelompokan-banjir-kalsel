<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kmeans_hasil_clusters', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kmeans_proses_id')
                ->constrained('kmeans_proses')
                ->cascadeOnDelete();

            $table->foreignId('wilayah_id')
                ->constrained('wilayahs')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('tahun');
            $table->unsignedTinyInteger('cluster');

            $table->timestamps();

            $table->unique(
                ['kmeans_proses_id', 'wilayah_id'],
                'kmeans_hasil_cluster_proses_wilayah_unique'
            );

            $table->index(
                ['kmeans_proses_id', 'tahun'],
                'kmeans_hasil_cluster_proses_tahun_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kmeans_hasil_clusters');
    }
};