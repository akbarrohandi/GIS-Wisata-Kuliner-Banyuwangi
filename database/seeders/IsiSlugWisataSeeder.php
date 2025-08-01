<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wisata;
use Illuminate\Support\Str;

class IsiSlugWisataSeeder extends Seeder
{
    public function run()
    {
        foreach (Wisata::all() as $w) {
            if (empty($w->slug)) {
                $w->slug = Str::slug($w->nama);
                $w->save();
            }
        }
    }
}
