<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->timestamp('order_date')->useCurrent(); // tanggal transaksi
            $table->string('order_number')->unique(); // nomor order unik
            $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('set null');
            $table->foreignId('cash_id')->nullable()->constrained('cashes')->onDelete('set null');
            
            $table->decimal('total_cost_before', 15, 2)->default(0); // total sebelum diskon
            $table->decimal('percent_discount', 5, 2)->default(0); // persen diskon
            $table->decimal('amount_discount', 15, 2)->default(0); // nominal diskon
            $table->decimal('input_payment', 15, 2)->default(0); // jumlah uang dibayar
            $table->decimal('return_payment', 15, 2)->default(0); // kembalian
            $table->decimal('total_cost', 15, 2)->default(0); // total akhir setelah diskon

            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending'); // status transaksi
            $table->string('image')->nullable(); // bukti pembayaran (opsional)
            $table->text('description')->nullable(); // keterangan tambahan
            $table->enum('type_payment', ['cash', 'transfer', 'ewallet'])->default('cash'); // metode pembayaran
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
