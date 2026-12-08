<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengirimen', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_antrean')->unique();
            $table->string('nama_sopir');
            $table->string('no_polisi');
            $table->string('jenis_kendaraan');
            $table->decimal('perkiraan_berat', 8, 1);
            $table->string('status')->default('terdaftar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengirimen');
    }
};