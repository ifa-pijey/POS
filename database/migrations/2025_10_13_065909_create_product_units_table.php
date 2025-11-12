<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('unit_id')->constrained('units')->onDelete('cascade');
            $table->integer('conversion_factor')->default(1); // konversi ke base unit
            $table->decimal('purchase_price', 15, 2)->nullable(); // harga beli
            $table->decimal('cost_price', 15, 2)->nullable(); // harga modal
            $table->decimal('price_before_discount', 15, 2)->nullable(); // harga jual normal
            $table->boolean('is_base')->default(false); // apakah ini satuan utama
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_units');
    }
};
