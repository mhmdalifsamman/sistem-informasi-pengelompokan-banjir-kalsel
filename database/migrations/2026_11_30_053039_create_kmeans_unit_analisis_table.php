<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kmeans_unit_analisis', function (Blueprint $table) {
            $table->id();

            // Identitas dataset dan periode
            $table->string('jenis_dataset', 30);
            $table->string('kode_unit', 64)->unique();
            $table->unsignedSmallInteger('tahun');

            // Identitas wilayah
            $table->string('kabupaten_kota', 150);
            $table->string('kecamatan', 150)->nullable();
            $table->string('kelurahan', 150)->nullable();

            // Tiga fitur numerik untuk K-Means
            $table->double('fitur_1')->nullable();
            $table->double('fitur_2')->nullable();
            $table->double('fitur_3')->nullable();

            // Informasi sumber dan validasi
            $table->unsignedInteger('jumlah_data_sumber')->default(0);
            $table->string('status_validasi', 30)->default('belum_diperiksa');
            $table->text('keterangan_validasi')->nullable();

            $table->timestamps();

            // Indeks pencarian dataset dan wilayah
            $table->index(
                ['jenis_dataset', 'tahun'],
                'idx_unit_dataset_tahun'
            );

            $table->index(
                ['kabupaten_kota', 'tahun'],
                'idx_unit_kabupaten_tahun'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kmeans_unit_analisis');
    }
};
