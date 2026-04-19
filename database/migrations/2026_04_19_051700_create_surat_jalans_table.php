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
    Schema::create('surat_jalans', function (Blueprint $table) {
        $table->id();
        $table->string('no_surat_jalan')->unique();
        // Berelasi dengan order yang sedang dikirim
        $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
        $table->date('tanggal_kirim');
        $table->string('kurir')->nullable();
        $table->string('plat_nomor')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_jalans');
    }
};
