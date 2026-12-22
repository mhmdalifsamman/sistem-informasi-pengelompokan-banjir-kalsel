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
    Schema::create('normalisasis', function (Blueprint $table) {

        $table->id();

        $table->unsignedBigInteger('wilayah_id');

        $table->double('tinggi_air_normal');

        $table->double('kk_normal');

        $table->double('jiwa_normal');

        $table->timestamps();

    });
}
};
