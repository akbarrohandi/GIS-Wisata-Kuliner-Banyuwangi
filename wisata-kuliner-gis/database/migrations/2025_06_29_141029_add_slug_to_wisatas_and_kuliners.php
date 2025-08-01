<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSlugToWisatasAndKuliners extends Migration
{
    public function up()
    {
        Schema::table('wisatas', function (Blueprint $table) {
            // Tambahkan kolom slug tanpa UNIQUE terlebih dahulu
            if (!Schema::hasColumn('wisatas', 'slug')) {
                $table->string('slug')->nullable()->after('nama');
            }
        });

        Schema::table('kuliners', function (Blueprint $table) {
            if (!Schema::hasColumn('kuliners', 'slug')) {
                $table->string('slug')->nullable()->after('nama');
            }
        });
    }

    public function down()
    {
        Schema::table('wisatas', function (Blueprint $table) {
            $table->dropColumn('slug');
        });

        Schema::table('kuliners', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
}
