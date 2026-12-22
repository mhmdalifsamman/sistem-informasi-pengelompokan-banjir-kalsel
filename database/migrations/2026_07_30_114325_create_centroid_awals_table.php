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
    
    Schema::create('centroid_awals', function (Blueprint $table) {

        $table->id();

        $table->integer('cluster');

        $table->double('tinggi_air_normal');

        $table->double('kk_normal');

        $table->double('jiwa_normal');

        $table->timestamps();

    });
}
public function down(): void
{
    Schema::dropIfExists('centroid_awals');
}
};
