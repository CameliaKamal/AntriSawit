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
    Schema::table('pengirimans', function (Blueprint $table) {
        $table->string('lokasi_jemput')->nullable()->after('tanggal_pengiriman');
        $table->string('nama_sopir')->nullable()->change();
        $table->string('no_polisi')->nullable()->change();
        $table->string('jenis_kendaraan')->nullable()->change();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengirimans', function (Blueprint $table) {
            //
        });
    }
};
