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
    Schema::create('pengirimans', function (Blueprint $table) {
        $table->id();
        $table->string('nomor_antrean')->unique(); // Contoh: A-001
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Pemasok
        $table->foreignId('sopir_id')->nullable()->constrained('sopirs')->onDelete('set null'); // Opsional jika minta jemput
        $table->date('tanggal_pengiriman');
        $table->string('lokasi_jemput')->nullable(); // Diisi jika minta penjemputan
        $table->integer('perkiraan_berat'); // Dalam satuan Kg
        $table->enum('status', ['menunggu', 'dipanggil', 'diproses', 'selesai'])->default('menunggu');
        $table->timestamps();
        
        // Data Penimbangan (Diisi oleh Admin)
        $table->decimal('berat_bermuatan', 10, 2)->nullable();
        $table->decimal('berat_kosong', 10, 2)->nullable();
        $table->decimal('berat_bersih', 10, 2)->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengirimen');
    }
};
