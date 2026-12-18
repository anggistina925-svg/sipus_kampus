<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->unsignedBigInteger('jumlah_denda')->default(0);
            $table->string('status_denda')->default('Belum Ada');
            $table->date('tanggal_bayar_denda')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn([
                'jumlah_denda',
                'status_denda',
                'tanggal_bayar_denda',
            ]);
        });
    }
};
