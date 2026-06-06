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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('price'); // Harga dalam Rupiah
            $table->string('image_url')->nullable();
            $table->string('category'); // 'Tas Anak' atau 'Tas Custom Souvenir'
            $table->enum('stock_type', ['ready', 'preorder'])->default('ready'); // Jenis stok
            $table->integer('stock')->default(0); // Jumlah stok (untuk ready stock)
            $table->integer('min_order')->default(1); // Minimal order
            $table->json('colors')->nullable(); // Pilihan warna
            $table->json('variations')->nullable(); // Pilihan variasi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
