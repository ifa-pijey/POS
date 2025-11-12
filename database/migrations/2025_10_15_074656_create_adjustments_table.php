<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('adjustment_number')->unique(); // nomor penyesuaian
            $table->date('adjustment_date'); // tanggal penyesuaian
            $table->text('description')->nullable(); // keterangan
            $table->decimal('total', 15, 2)->default(0); // total nilai penyesuaian
            $table->string('image')->nullable(); // bukti penyesuaian
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adjustments');
    }
};
