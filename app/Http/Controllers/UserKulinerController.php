<?php

namespace App\Http\Controllers;

use App\Models\Kuliner;
use Illuminate\Http\Request;

class UserKulinerController extends Controller
{
    /**
     * Menampilkan daftar semua data kuliner untuk user (frontend).
     */
    public function index()
    {
        $kuliner = Kuliner::all();
        return view('user.kuliner.index', compact('kuliner'));
    }

    /**
     * Menampilkan detail data kuliner berdasarkan slug (bukan ID).
     */
    public function showBySlug($slug)
    {
        $kuliner = Kuliner::where('slug', $slug)->firstOrFail();
        return view('user.kuliner.show', compact('kuliner'));
    }

    /**
     * Simpan rating dari user ke kuliner.
     */
    public function rating(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $kuliner = Kuliner::findOrFail($id);

        // Hitung rata-rata baru
        $newRating = ($kuliner->rating * $kuliner->rating_count + $request->rating) / ($kuliner->rating_count + 1);
        $kuliner->rating = $newRating;
        $kuliner->rating_count += 1;
        $kuliner->save();

        return redirect()->back()->with('success', 'Terima kasih atas rating Anda!');
    }

    /**
     * Simpan ulasan dari user.
     */
    public function submitReview(Request $request, $id)
    {
        $request->validate([
            'nama'     => 'nullable|string|max:100',
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:255',
        ]);

        $kuliner = Kuliner::findOrFail($id);
        $kuliner->reviews()->create([
            'nama'     => $request->nama,
            'rating'   => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil dikirim.');
    }
}
