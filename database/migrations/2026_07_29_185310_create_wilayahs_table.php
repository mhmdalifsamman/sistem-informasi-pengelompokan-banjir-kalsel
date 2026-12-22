<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wilayahs', function (Blueprint $table) {
            $table->id();

            $table->string('kecamatan');
            $table->string('kelurahan');
            $table->text('alamat')->nullable();
            $table->string('jenis_banjir')->nullable();

            $table->integer('tinggi_air')->nullable();
            $table->integer('kk_terdampak')->nullable();
            $table->integer('jiwa_terdampak')->nullable();

            $table->integer('cluster')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wilayahs');
    }
};