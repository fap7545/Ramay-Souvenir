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
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('customer_name');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('status')->default('Menunggu Verifikasi'); // FSM States: Menunggu Verifikasi, Menunggu Pembayaran, Menunggu Konfirmasi Pembayaran, Dikemas, Diproses Penjahit, Diproses Finishing, Dikirim
            $table->string('resi_number')->nullable();
            $table->string('custom_name')->nullable(); // Kustomisasi: nama anak/tulisan di tas
            $table->string('design_reference')->nullable(); // Kustomisasi: file referensi gambar
            $table->string('bag_color')->nullable(); // Kustomisasi: warna tas pilihan
            $table->string('variation')->nullable(); // Kustomisasi: variasi yang dipilih (S, M, L dll)
            $table->text('notes')->nullable(); // Catatan tambahan kustomisasi
            $table->integer('shipping_cost')->default(0); // Ongkos kirim cargo
            $table->string('payment_status')->default('unpaid'); // unpaid, pending_dp, dp_paid, pending_lunas, lunas
            $table->string('payment_method')->nullable(); // transfer_manual
            $table->string('payment_type')->nullable(); // dp or full
            $table->string('bukti_transfer')->nullable(); // path to payment receipt
            $table->string('bukti_transfer_pelunasan')->nullable(); // path to final payment receipt
            $table->integer('total_price');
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
