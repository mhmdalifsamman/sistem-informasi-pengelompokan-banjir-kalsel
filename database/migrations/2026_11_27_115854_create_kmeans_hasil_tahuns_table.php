<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kmeans_hasil_tahuns', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kmeans_proses_id')
                ->constrained('kmeans_proses')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('tahun');

            $table->unsignedInteger('jumlah_data');

            $table->unsignedInteger('iterasi');

            $table->boolean('konvergen')->default(false);

            $table->double('sse');

            $table->timestamps();

            $table->unique(
                ['kmeans_proses_id', 'tahun'],
                'kmeans_hasil_tahun_proses_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kmeans_hasil_tahuns');
    }
};
