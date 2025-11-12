<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_opname_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_opname_id')
                ->constrained('stock_opnames')
                ->cascadeOnDelete(); // jika StockOpname dihapus, detail ikut hilang
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete(); // jika produk dihapus, detail ikut hilang
            $table->decimal('system_stock', 15, 2)->default(0); // stok sistem
            $table->decimal('physical_stock', 15, 2)->default(0); // stok fisik
            $table->decimal('difference', 15, 2)->default(0); // selisih fisik vs sistem
            $table->text('description_detail')->nullable(); // catatan per item
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_opname_details');
    }
};
