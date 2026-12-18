<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruang_bacas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ruang');
            $table->string('lokasi');
            $table->integer('kapasitas');
            $table->text('fasilitas')->nullable();
            $table->string('status')->default('Tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruang_bacas');
    }
};
