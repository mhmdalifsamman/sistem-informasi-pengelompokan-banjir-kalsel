<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel normalisasi
        Schema::table('kmeans_normalisasis', function (Blueprint $table) {
            $table->dropForeign(['wilayah_id']);
            $table->unsignedBigInteger('wilayah_id')->nullable()->change();

            $table->foreign('wilayah_id')
                ->references('id')
                ->on('wilayahs')
                ->restrictOnDelete();

            $table->unique(
                ['kmeans_proses_id', 'kmeans_unit_analisis_id'],
                'uk_normalisasi_proses_unit'
            );
        });

        // Tabel perhitungan jarak
        Schema::table('kmeans_perhitungan_jaraks', function (Blueprint $table) {
            $table->dropForeign(['wilayah_id']);
            $table->unsignedBigInteger('wilayah_id')->nullable()->change();

            $table->foreign('wilayah_id')
                ->references('id')
                ->on('wilayahs')
                ->restrictOnDelete();

            $table->unique(
                [
                    'kmeans_proses_id',
                    'tahun',
                    'iterasi',
                    'kmeans_unit_analisis_id',
                ],
                'uk_jarak_proses_tahun_iterasi_unit'
            );
        });

        // Tabel hasil cluster
        Schema::table('kmeans_hasil_clusters', function (Blueprint $table) {
            $table->dropForeign(['wilayah_id']);
            $table->unsignedBigInteger('wilayah_id')->nullable()->change();

            $table->foreign('wilayah_id')
                ->references('id')
                ->on('wilayahs')
                ->restrictOnDelete();

            $table->unique(
                ['kmeans_proses_id', 'kmeans_unit_analisis_id'],
                'uk_hasil_cluster_proses_unit'
            );
        });
    }

    public function down(): void
    {
        Schema::table('kmeans_hasil_clusters', function (Blueprint $table) {
            $table->dropUnique('uk_hasil_cluster_proses_unit');
        });

        Schema::table('kmeans_perhitungan_jaraks', function (Blueprint $table) {
            $table->dropUnique('uk_jarak_proses_tahun_iterasi_unit');
        });

        Schema::table('kmeans_normalisasis', function (Blueprint $table) {
            $table->dropUnique('uk_normalisasi_proses_unit');
        });
    }
};
