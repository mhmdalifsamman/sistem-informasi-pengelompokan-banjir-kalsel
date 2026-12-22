<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kabupaten_kotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provinsi_id')
                ->constrained('provinsis')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('kode', 20)->nullable();
            $table->string('nama');
            $table->string('tipe', 30)->nullable();
            $table->timestamps();

            $table->unique(['provinsi_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kabupaten_kotas');
    }
};
