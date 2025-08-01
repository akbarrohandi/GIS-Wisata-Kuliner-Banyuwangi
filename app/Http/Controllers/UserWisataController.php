<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;

class UserWisataController extends Controller
{
    /**
     * Menampilkan daftar semua data wisata untuk user (frontend).
     */
    public function index()
    {
        $wisata = Wisata::all();
        return view('user.wisata.index', compact('wisata'));
    }

    /**
     * Menampilkan detail data wisata berdasarkan slug.
     */
    public function showBySlug($slug)
    {
        $wisata = Wisata::where('slug', $slug)->firstOrFail();
        return view('user.wisata.show', compact('wisata'));
    }

    /**
     * Menyimpan rating dari pengguna untuk wisata.
     */
    public function rating(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $wisata = Wisata::findOrFail($id);

        // Hitung rata-rata baru
        $newRating = ($wisata->rating * $wisata->rating_count + $request->rating) / ($wisata->rating_count + 1);
        $wisata->rating = $newRating;
        $wisata->rating_count += 1;
        $wisata->save();

        return redirect()->back()->with('success', 'Terima kasih atas rating Anda!');
    }

    /**
     * Menyimpan ulasan dari user.
     */
    public function submitReview(Request $request, $id)
    {
        $request->validate([
            'nama'     => 'nullable|string|max:100',
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:255',
        ]);

        $wisata = Wisata::findOrFail($id);

        $wisata->reviews()->create([
            'nama'     => $request->nama,
            'rating'   => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil dikirim.');
    }
}
