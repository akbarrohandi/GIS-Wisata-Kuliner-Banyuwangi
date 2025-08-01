<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('wisata_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wisata_id')->constrained()->onDelete('cascade');
            $table->string('nama')->nullable(); // nama pemberi ulasan
            $table->tinyInteger('rating'); // nilai 1–5
            $table->text('komentar')->nullable(); // komentar opsional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wisata_reviews');
    }
};
