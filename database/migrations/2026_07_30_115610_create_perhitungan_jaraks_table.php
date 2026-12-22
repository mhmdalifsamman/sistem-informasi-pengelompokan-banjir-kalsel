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
    Schema::create('perhitungan_jaraks', function (Blueprint $table) {

        $table->id();

        $table->integer('iterasi');

        $table->unsignedBigInteger('wilayah_id');

        $table->double('jarak_c1');

        $table->double('jarak_c2');

        $table->double('jarak_c3');

        $table->integer('cluster');

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perhitungan_jaraks');
    }
};
