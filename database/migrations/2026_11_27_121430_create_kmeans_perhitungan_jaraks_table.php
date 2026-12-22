<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kmeans_perhitungan_jaraks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kmeans_proses_id')
                ->constrained('kmeans_proses')
                ->cascadeOnDelete();

            $table->foreignId('wilayah_id')
                ->constrained('wilayahs')
                ->restrictOnDelete();

            $table->unsignedSmallInteger('tahun');

            $table->unsignedInteger('iterasi');

            $table->double('jarak_c1');

            $table->double('jarak_c2');

            $table->double('jarak_c3');

            $table->unsignedTinyInteger('cluster');

            $table->timestamps();

            $table->unique(
                ['kmeans_proses_id', 'tahun', 'iterasi', 'wilayah_id'],
                'kmeans_jarak_proses_tahun_iterasi_wilayah_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kmeans_perhitungan_jaraks');
    }
};
