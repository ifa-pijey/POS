<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adjustment_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adjustment_id')
                ->constrained('adjustments')
                ->cascadeOnDelete(); // kalau Adjustment dihapus, detail ikut hilang
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('name'); // nama produk
            $table->string('product_code'); // kode produk
            $table->decimal('quantity', 15, 2)->default(0); // jumlah penyesuaian
            $table->text('reason')->nullable(); // alasan penyesuaian
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adjustment_details');
    }
};
