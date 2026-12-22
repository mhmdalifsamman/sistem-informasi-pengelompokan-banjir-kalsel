<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('m_kabupaten_kota', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kabupaten_kota')->primary();
            $table->string('nama_kabupaten_kota', 150)->unique();
            $table->string('jenis_wilayah', 30);
            $table->timestamps();
        });

        Schema::create('m_kecamatan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kecamatan')->primary();
            $table->unsignedBigInteger('id_kabupaten_kota');
            $table->string('nama_kecamatan', 150);
            $table->timestamps();
            $table->foreign('id_kabupaten_kota')->references('id_kabupaten_kota')->on('m_kabupaten_kota')->restrictOnDelete();
            $table->unique(['id_kabupaten_kota', 'nama_kecamatan']);
        });

        Schema::create('m_kelurahan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kelurahan')->primary();
            $table->unsignedBigInteger('id_kecamatan');
            $table->string('nama_kelurahan', 150);
            $table->timestamps();
            $table->foreign('id_kecamatan')->references('id_kecamatan')->on('m_kecamatan')->restrictOnDelete();
            $table->unique(['id_kecamatan', 'nama_kelurahan']);
        });

        Schema::create('m_jenis_bencana', function (Blueprint $table) {
            $table->unsignedBigInteger('id_jenis_bencana')->primary();
            $table->string('nama_jenis_asli', 180)->unique();
            $table->string('kategori_baku', 180)->nullable();
            $table->timestamps();
        });

        Schema::create('m_sumber_data', function (Blueprint $table) {
            $table->unsignedBigInteger('id_sumber')->primary();
            $table->string('nama_sumber', 255);
            $table->text('periode_data')->nullable();
            $table->string('is_simulasi', 10)->default('Tidak');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('m_model_cluster', function (Blueprint $table) {
            $table->unsignedBigInteger('id_model_cluster')->primary();
            $table->unsignedBigInteger('id_sumber');
            $table->string('nama_model', 255);
            $table->string('label_cluster', 100);
            $table->unsignedInteger('nomor_cluster')->nullable();
            $table->timestamps();
            $table->foreign('id_sumber')->references('id_sumber')->on('m_sumber_data')->restrictOnDelete();
            $table->unique(['id_sumber', 'nama_model', 'nomor_cluster'], 'm_model_cluster_unique');
        });

        Schema::create('m_tahun', function (Blueprint $table) {
            $table->unsignedBigInteger('id_tahun')->primary();
            $table->unsignedSmallInteger('tahun')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('m_model_cluster');
        Schema::dropIfExists('m_tahun');
        Schema::dropIfExists('m_sumber_data');
        Schema::dropIfExists('m_jenis_bencana');
        Schema::dropIfExists('m_kelurahan');
        Schema::dropIfExists('m_kecamatan');
        Schema::dropIfExists('m_kabupaten_kota');
    }
};
