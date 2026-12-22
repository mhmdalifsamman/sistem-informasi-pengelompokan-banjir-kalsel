<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kmeans_unit_analisis_sumber', function (Blueprint $table) {
            $table->id();

            // Relasi ke unit analisis
            $table->foreignId('kmeans_unit_analisis_id')
                ->constrained('kmeans_unit_analisis')
                ->cascadeOnDelete();

            // ID data asli dari wilayahs_import_raw
            // BIGINT UNSIGNED, tanpa foreign key langsung
            $table->bigInteger('id_data');

            $table->timestamps();

            // Mencegah satu data sumber tercatat dua kali
            $table->unique(
                ['kmeans_unit_analisis_id', 'id_data'],
                'uk_unit_sumber'
            );

            // Mempermudah pencarian berdasarkan data sumber
            $table->index('id_data');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kmeans_unit_analisis_sumber');
    }
};
