<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_medias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')->constrained('profiles')->cascadeOnDelete();
            $table->string('name'); // nama media sosial (misal: Instagram, Facebook)
            $table->text('description')->nullable(); // deskripsi atau info tambahan
            $table->string('link'); // link akun media sosial
            $table->string('image')->nullable(); // logo/icon media sosial
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_medias');
    }
};
