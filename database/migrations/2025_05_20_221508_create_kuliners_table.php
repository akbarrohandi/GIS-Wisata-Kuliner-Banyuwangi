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
        Schema::create('kuliners', function (Blueprint $table) {
    $table->id();
    $table->string('foto')->nullable();
    $table->string('kategori');
    $table->string('nama');
    $table->string('alamat');
    $table->text('menu');
    $table->text('deskripsi');
    $table->integer('harga_min');
    $table->integer('harga_max');
    $table->string('latitude');
    $table->string('longitude');
    $table->time('jam_buka')->nullable();  
    $table->time('jam_tutup')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuliners');
    }
};
