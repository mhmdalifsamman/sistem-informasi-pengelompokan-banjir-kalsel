
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wilayahs', function (Blueprint $table) {

            $table->unsignedSmallInteger('nomor_excel')->nullable();
            $table->date('tanggal_kejadian')->nullable();
            $table->unsignedSmallInteger('tahun')->nullable();
            $table->unsignedTinyInteger('bulan')->nullable();

            $table->decimal('latitude', 12, 8)->nullable();
            $table->decimal('longitude', 12, 8)->nullable();

            $table->text('penyebab')->nullable();

            $table->unsignedInteger('meninggal')->nullable();
            $table->unsignedInteger('hilang')->nullable();
            $table->unsignedInteger('luka')->nullable();
            $table->unsignedInteger('mengungsi')->nullable();

            $table->unsignedInteger('rumah_terendam')->nullable();
            $table->unsignedInteger('rusak_ringan')->nullable();
            $table->unsignedInteger('rusak_sedang')->nullable();
            $table->unsignedInteger('rusak_berat')->nullable();

            $table->decimal('sawah_terendam', 12, 2)->nullable();

            $table->string('durasi_genangan')->nullable();
            $table->string('durasi_air_pasang')->nullable();

            $table->text('dampak_lingkungan')->nullable();
            $table->text('usulan_penanganan')->nullable();
            $table->text('sumber_data')->nullable();
            $table->text('keterangan')->nullable();

            $table->string('status_data')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('wilayahs', function (Blueprint $table) {

            $table->dropColumn([
                'nomor_excel',
                'tanggal_kejadian',
                'tahun',
                'bulan',
                'latitude',
                'longitude',
                'penyebab',
                'meninggal',
                'hilang',
                'luka',
                'mengungsi',
                'rumah_terendam',
                'rusak_ringan',
                'rusak_sedang',
                'rusak_berat',
                'sawah_terendam',
                'durasi_genangan',
                'durasi_air_pasang',
                'dampak_lingkungan',
                'usulan_penanganan',
                'sumber_data',
                'keterangan',
                'status_data',
            ]);
        });
    }
};
