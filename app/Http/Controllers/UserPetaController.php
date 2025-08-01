<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wisata;
use App\Models\Kuliner;

class UserPetaController extends Controller
{
    public function index()
    {
        // Ambil data + hitung rata-rata rating
        $wisata = Wisata::withAvg('reviews', 'rating')->get();
        $kuliner = Kuliner::withAvg('reviews', 'rating')->get();

        // Ambil kategori unik
        $kategoriWisata = $wisata->pluck('kategori')->unique();
        $kategoriKuliner = $kuliner->pluck('kategori')->unique();

        return view('user.peta.peta', compact('wisata', 'kuliner', 'kategoriWisata', 'kategoriKuliner'));
    }
}
