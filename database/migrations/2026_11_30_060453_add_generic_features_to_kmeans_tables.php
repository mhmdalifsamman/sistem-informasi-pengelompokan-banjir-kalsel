<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan fitur generik pada tabel normalisasi
        Schema::table('kmeans_normalisasis', function (Blueprint $table) {
            $table->double('fitur_1_normal')->nullable();
            $table->double('fitur_2_normal')->nullable();
            $table->double('fitur_3_normal')->nullable();
        });

        // Menambahkan fitur generik pada tabel centroid awal
        Schema::table('kmeans_centroid_awals', function (Blueprint $table) {
            $table->double('fitur_1_normal')->nullable();
            $table->double('fitur_2_normal')->nullable();
            $table->double('fitur_3_normal')->nullable();
        });

        // Menambahkan fitur generik pada tabel riwayat iterasi
        Schema::table('kmeans_riwayat_iterasis', function (Blueprint $table) {
            $table->double('fitur_1_normal')->nullable();
            $table->double('fitur_2_normal')->nullable();
            $table->double('fitur_3_normal')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('kmeans_riwayat_iterasis', function (Blueprint $table) {
            $table->dropColumn([
                'fitur_1_normal',
                'fitur_2_normal',
                'fitur_3_normal',
            ]);
        });

        Schema::table('kmeans_centroid_awals', function (Blueprint $table) {
            $table->dropColumn([
                'fitur_1_normal',
                'fitur_2_normal',
                'fitur_3_normal',
            ]);
        });

        Schema::table('kmeans_normalisasis', function (Blueprint $table) {
            $table->dropColumn([
                'fitur_1_normal',
                'fitur_2_normal',
                'fitur_3_normal',
            ]);
        });
    }
};
