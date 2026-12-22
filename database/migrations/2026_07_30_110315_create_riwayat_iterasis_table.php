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
    Schema::create('riwayat_iterasis', function (Blueprint $table) {
        $table->id();

        $table->integer('iterasi');

        $table->unsignedTinyInteger('cluster');

        $table->double('tinggi_air_normal');

        $table->double('kk_normal');

        $table->double('jiwa_normal');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_iterasis');
    }
};
