<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wilayahs', function (Blueprint $table) {

            // Identitas dan cakupan data
            $table->unsignedBigInteger('id_data')->nullable()->index();
            $table->string('periode_data')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kabupaten_kota')->nullable();

            // Informasi kejadian
            $table->string('jenis_bencana')->nullable();
            $table->unsignedInteger('jumlah_kejadian')->nullable();

            // Kerusakan fasilitas
            $table->unsignedInteger('fasilitas_pendidikan_rusak')->nullable();
            $table->unsignedInteger('rumah_ibadat_rusak')->nullable();
            $table->unsignedInteger('fasilitas_kesehatan_rusak')->nullable();
            $table->unsignedInteger('kantor_rusak')->nullable();
            $table->unsignedInteger('jembatan_rusak')->nullable();

            // Identitas master data
            $table->unsignedBigInteger('id_sumber')->nullable();
            $table->unsignedBigInteger('id_jenis_bencana')->nullable();
            $table->unsignedBigInteger('id_provinsi')->nullable();
            $table->unsignedBigInteger('id_kabupaten_kota')->nullable();
            $table->unsignedBigInteger('id_kecamatan')->nullable();
            $table->unsignedBigInteger('id_kelurahan')->nullable();

            // Informasi clustering
            $table->string('cluster_model')->nullable();
            $table->unsignedTinyInteger('cluster_kmeans')->nullable();
            $table->string('cluster_label')->nullable();
            $table->unsignedBigInteger('id_model_kmeans')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('wilayahs', function (Blueprint $table) {

            $table->dropColumn([
                'id_data',
                'periode_data',
                'provinsi',
                'kabupaten_kota',
                'jenis_bencana',
                'jumlah_kejadian',
                'fasilitas_pendidikan_rusak',
                'rumah_ibadat_rusak',
                'fasilitas_kesehatan_rusak',
                'kantor_rusak',
                'jembatan_rusak',
                'id_sumber',
                'id_jenis_bencana',
                'id_provinsi',
                'id_kabupaten_kota',
                'id_kecamatan',
                'id_kelurahan',
                'cluster_model',
                'cluster_kmeans',
                'cluster_label',
                'id_model_kmeans',
            ]);

        });
    }
};
