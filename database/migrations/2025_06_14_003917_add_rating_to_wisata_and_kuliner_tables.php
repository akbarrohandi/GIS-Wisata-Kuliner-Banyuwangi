<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom rating dan rating_count ke tabel wisata dan kuliner.
     */
    public function up(): void
    {
        Schema::table('wisatas', function (Blueprint $table) {
            $table->float('rating')->default(0)->after('longitude');
            $table->integer('rating_count')->default(0)->after('rating');
        });

        Schema::table('kuliners', function (Blueprint $table) {
            $table->float('rating')->default(0)->after('longitude');
            $table->integer('rating_count')->default(0)->after('rating');
        });
    }

    /**
     * Menghapus kolom rating dan rating_count dari tabel wisata dan kuliner jika di-rollback.
     */
    public function down(): void
    {
        Schema::table('wisatas', function (Blueprint $table) {
            $table->dropColumn(['rating', 'rating_count']);
        });

        Schema::table('kuliners', function (Blueprint $table) {
            $table->dropColumn(['rating', 'rating_count']);
        });
    }
};
