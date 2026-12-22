<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kmeans_unit_analisis', function (Blueprint $table) {
            $table->json('fitur_values')->nullable()->after('fitur_3');
            $table->json('fitur_names')->nullable()->after('fitur_values');
        });

        Schema::table('kmeans_normalisasis', function (Blueprint $table) {
            $table->json('fitur_values_normal')->nullable()->after('fitur_3_normal');
        });

        Schema::table('kmeans_centroid_awals', function (Blueprint $table) {
            $table->json('centroid_values')->nullable()->after('fitur_3_normal');
        });

        Schema::table('kmeans_riwayat_iterasis', function (Blueprint $table) {
            $table->json('centroid_values')->nullable()->after('fitur_3_normal');
        });

        Schema::table('kmeans_perhitungan_jaraks', function (Blueprint $table) {
            $table->json('jarak_values')->nullable()->after('jarak_c3');
        });

        Schema::table('kmeans_proses', function (Blueprint $table) {
            $table->json('fitur_digunakan')->nullable()->after('jenis_dataset');
            $table->unsignedInteger('jumlah_data_dikecualikan')->default(0)->after('jumlah_data');
            $table->double('silhouette_score')->nullable()->after('total_sse');
            $table->double('davies_bouldin_index')->nullable()->after('silhouette_score');
        });
    }

    public function down(): void
    {
        Schema::table('kmeans_proses', function (Blueprint $table) {
            $table->dropColumn(['fitur_digunakan', 'jumlah_data_dikecualikan', 'silhouette_score', 'davies_bouldin_index']);
        });
        Schema::table('kmeans_perhitungan_jaraks', fn (Blueprint $table) => $table->dropColumn('jarak_values'));
        Schema::table('kmeans_riwayat_iterasis', fn (Blueprint $table) => $table->dropColumn('centroid_values'));
        Schema::table('kmeans_centroid_awals', fn (Blueprint $table) => $table->dropColumn('centroid_values'));
        Schema::table('kmeans_normalisasis', fn (Blueprint $table) => $table->dropColumn('fitur_values_normal'));
        Schema::table('kmeans_unit_analisis', fn (Blueprint $table) => $table->dropColumn(['fitur_values', 'fitur_names']));
    }
};
