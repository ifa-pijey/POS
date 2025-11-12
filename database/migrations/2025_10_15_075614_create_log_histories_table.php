<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_histories', function (Blueprint $table) {
            $table->id();
            $table->string('table_name'); // nama tabel yang diubah
            $table->unsignedBigInteger('entity_id'); // id data yang diubah
            $table->string('action'); // aksi (create, update, delete)
            $table->string('user'); // user yang melakukan aksi
            $table->json('old_data')->nullable(); // data sebelum diubah
            $table->json('new_data')->nullable(); // data setelah diubah
            $table->timestamp('timestamp')->useCurrent(); // waktu aksi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_histories');
    }
};
