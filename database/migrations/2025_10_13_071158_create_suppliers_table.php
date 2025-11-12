<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama supplier
            $table->string('email')->nullable(); // Email supplier
            $table->string('phone')->nullable(); // Nomor telepon
            $table->text('address')->nullable(); // Alamat supplier
            $table->string('company_name')->nullable(); // Nama perusahaan (opsional)
            $table->timestamps();
        });
    }

    /**
     * Balikkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
