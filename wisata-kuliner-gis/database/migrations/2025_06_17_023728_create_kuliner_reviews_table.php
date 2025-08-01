<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kuliner_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kuliner_id');
            $table->string('nama');
            $table->tinyInteger('rating'); // nilai bintang 1–5
            $table->text('komentar')->nullable();
            $table->timestamps();

            $table->foreign('kuliner_id')->references('id')->on('kuliners')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuliner_reviews');
    }
};
