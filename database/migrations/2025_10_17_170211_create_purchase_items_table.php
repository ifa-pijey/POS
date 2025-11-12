purchase item
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade'); // relasi ke purchases
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); // relasi ke products
            $table->integer('quantity')->default(1); // jumlah barang dibeli
            $table->decimal('purchase_price', 15, 2)->default(0); // harga beli per item
            $table->decimal('subtotal', 15, 2)->default(0); // quantity * purchase_price
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
