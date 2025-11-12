<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade'); // relasi ke orders
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); // relasi ke products
            $table->integer('quantity')->default(1); // jumlah produk dibeli
            $table->decimal('order_price', 15, 2)->default(0); // harga per item (bisa harga saat pemesanan)
            $table->decimal('total_price', 15, 2)->default(0); // total harga = qty * order_price
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
