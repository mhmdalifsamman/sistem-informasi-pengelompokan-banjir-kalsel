<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kmeans_proses', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('versi');

            $table->string('nama_proses');

            $table->enum('status', [
                'berjalan',
                'berhasil',
                'gagal'
            ])->default('berjalan');

            $table->unsignedInteger('jumlah_data')->default(0);

            $table->unsignedInteger('total_iterasi')->default(0);

            $table->double('total_sse')->nullable();

            $table->dateTime('tanggal_mulai')->nullable();

            $table->dateTime('tanggal_selesai')->nullable();

            $table->timestamps();

            $table->unique('versi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kmeans_proses');
    }
};
