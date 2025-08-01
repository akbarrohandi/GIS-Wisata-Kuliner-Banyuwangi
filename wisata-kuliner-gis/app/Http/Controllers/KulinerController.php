<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kuliner;
use App\Models\KulinerReview;

class KulinerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $kuliner = Kuliner::when($search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('kategori', 'like', "%{$search}%")
                      ->orWhere('alamat', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('kuliner.index', compact('kuliner'));
    }

    public function create()
    {
        return view('kuliner.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori'     => 'required',
            'nama'         => 'required',
            'alamat'       => 'required',
            'menu'         => 'required',
            'deskripsi'    => 'required',
            'harga_min'    => 'required|numeric|min:0',
            'harga_max'    => 'required|numeric|min:0|gte:harga_min',
            'jam_buka'     => 'required|date_format:H:i',
            'jam_tutup'    => 'required|date_format:H:i',
            'latitude'     => 'required',
            'longitude'    => 'required',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $kuliner = new Kuliner();

        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->foto->extension();
            $request->foto->storeAs('public/kuliner', $filename);
            $kuliner->foto = $filename;
        }

        $kuliner->kategori     = $request->kategori;
        $kuliner->nama         = $request->nama;
        $kuliner->alamat       = $request->alamat;
        $kuliner->menu         = $request->menu;
        $kuliner->deskripsi    = $request->deskripsi;
        $kuliner->harga_min    = $request->harga_min;
        $kuliner->harga_max    = $request->harga_max;
        $kuliner->jam_buka     = $request->jam_buka;
        $kuliner->jam_tutup    = $request->jam_tutup;
        $kuliner->latitude     = $request->latitude;
        $kuliner->longitude    = $request->longitude;
        $kuliner->rating       = 0;
        $kuliner->rating_count = 0;

        $kuliner->save();

        return redirect()->route('kuliner.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show($id)
    {
        $kuliner = Kuliner::with('reviews')->findOrFail($id);
        return view('user.kuliner.show', compact('kuliner'));
    }

    public function edit($id)
    {
        $kuliner = Kuliner::findOrFail($id);
        return view('kuliner.edit', compact('kuliner'));
    }

    public function update(Request $request, $id)
    {
        $kuliner = Kuliner::findOrFail($id);

        $request->validate([
            'kategori'     => 'required',
            'nama'         => 'required',
            'alamat'       => 'required',
            'menu'         => 'required',
            'deskripsi'    => 'required',
            'harga_min'    => 'required|numeric|min:0',
            'harga_max'    => 'required|numeric|min:0|gte:harga_min',
            'jam_buka'     => 'required',
            'jam_tutup'    => 'required',
            'latitude'     => 'required',
            'longitude'    => 'required',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $filename = time() . '.' . $request->foto->extension();
            $request->foto->storeAs('public/kuliner', $filename);
            $kuliner->foto = $filename;
        }

        $kuliner->update([
            'kategori'     => $request->kategori,
            'nama'         => $request->nama,
            'alamat'       => $request->alamat,
            'menu'         => $request->menu,
            'deskripsi'    => $request->deskripsi,
            'harga_min'    => $request->harga_min,
            'harga_max'    => $request->harga_max,
            'jam_buka'     => $request->jam_buka,
            'jam_tutup'    => $request->jam_tutup,
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
        ]);

        return redirect()->route('kuliner.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Kuliner::destroy($id);
        return redirect()->route('kuliner.index')->with('success', 'Data berhasil dihapus.');
    }

    public function storeRating(Request $request, $id)
    {
        $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500',
            'nama'     => 'nullable|string|max:100'
        ]);

        $kuliner = Kuliner::with('reviews')->findOrFail($id);

        KulinerReview::create([
            'kuliner_id' => $id,
            'nama'       => $request->nama ?? 'Anonim',
            'rating'     => $request->rating,
            'komentar'   => $request->komentar,
        ]);

        $totalRating = $kuliner->reviews()->sum('rating');
        $ratingCount = $kuliner->reviews()->count();

        $kuliner->rating = $ratingCount > 0 ? $totalRating / $ratingCount : 0;
        $kuliner->rating_count = $ratingCount;
        $kuliner->save();

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
