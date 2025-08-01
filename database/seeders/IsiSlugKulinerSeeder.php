<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kuliner;
use Illuminate\Support\Str;

class IsiSlugKulinerSeeder extends Seeder
{
    public function run()
    {
        $data = Kuliner::all();

        foreach ($data as $kuliner) {
            if (empty($kuliner->slug)) {
                $slug = Str::slug($kuliner->nama);

                // Cek duplikat slug
                $original = $slug;
                $counter = 1;
                while (Kuliner::where('slug', $slug)->where('id', '!=', $kuliner->id)->exists()) {
                    $slug = $original . '-' . $counter++;
                }

                $kuliner->slug = $slug;
                $kuliner->save();
            }
        }
    }
}
