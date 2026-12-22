<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kmeans_hasil_clusters', function (Blueprint $table) {
            $table->foreignId('kmeans_unit_analisis_id')
                ->nullable()
                ->after('wilayah_id')
                ->constrained('kmeans_unit_analisis')
                ->nullOnDelete();

            $table->index(
                ['kmeans_unit_analisis_id', 'tahun'],
                'idx_hasil_cluster_unit_tahun'
            );
        });
    }

    public function down(): void
    {
        Schema::table('kmeans_hasil_clusters', function (Blueprint $table) {
            $table->dropIndex('idx_hasil_cluster_unit_tahun');
            $table->dropForeign(['kmeans_unit_analisis_id']);
            $table->dropColumn('kmeans_unit_analisis_id');
        });
    }
};
