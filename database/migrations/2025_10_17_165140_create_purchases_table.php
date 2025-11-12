<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->date('purchase_date');
            $table->string('purchase_number')->unique(); // nomor pembelian unik
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('cash_id')->nullable()->constrained('cashes')->nullOnDelete();
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->string('status')->default('pending'); // pending, completed, cancelled
            $table->string('image')->nullable(); // bukti nota atau invoice
            $table->text('description')->nullable(); // keterangan tambahan
            $table->string('type_payment')->nullable(); // tunai / transfer / kredit
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
