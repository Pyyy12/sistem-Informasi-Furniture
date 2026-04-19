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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        // Relasi ke user yang membeli
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        // Relasi ke barang yang dibeli
        $table->foreignId('furniture_id')->constrained('furnitures')->onDelete('cascade');
        $table->integer('jumlah');
        $table->integer('total_harga');
        $table->enum('status', ['pending', 'diproses', 'dikirim', 'selesai'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
