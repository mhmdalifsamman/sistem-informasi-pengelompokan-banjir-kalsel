<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('normalisasis', function (Blueprint $table) {
            $table->unsignedSmallInteger('tahun')->nullable()->index();
        });

        Schema::table('centroid_awals', function (Blueprint $table) {
            $table->unsignedSmallInteger('tahun')->nullable()->index();
        });

        Schema::table('riwayat_iterasis', function (Blueprint $table) {
            $table->unsignedSmallInteger('tahun')->nullable()->index();
        });

        Schema::table('perhitungan_jaraks', function (Blueprint $table) {
            $table->unsignedSmallInteger('tahun')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('normalisasis', function (Blueprint $table) {
            $table->dropIndex(['tahun']);
            $table->dropColumn('tahun');
        });

        Schema::table('centroid_awals', function (Blueprint $table) {
            $table->dropIndex(['tahun']);
            $table->dropColumn('tahun');
        });

        Schema::table('riwayat_iterasis', function (Blueprint $table) {
            $table->dropIndex(['tahun']);
            $table->dropColumn('tahun');
        });

        Schema::table('perhitungan_jaraks', function (Blueprint $table) {
            $table->dropIndex(['tahun']);
            $table->dropColumn('tahun');
        });
    }
};
