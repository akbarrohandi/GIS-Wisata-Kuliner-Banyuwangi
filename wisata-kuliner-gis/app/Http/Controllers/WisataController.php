<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Wisata;
use App\Models\WisataReview;

class WisataController extends Controller
{
    public function index(Request $request)
    {
        $query = Wisata::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                  ->orWhere('kategori', 'like', "%$search%")
                  ->orWhere('alamat', 'like', "%$search%");
            });
        }

        $wisata = $query->orderBy('created_at', 'desc')->paginate(10);
        $wisata->appends($request->only('search'));

        return view('wisata.index', compact('wisata'));
    }

    public function create()
    {
        return view('wisata.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
            'nama' => 'required',
            'alamat' => 'required',
            'deskripsi' => 'required',
            'jam_buka' => 'required|date_format:H:i',
            'jam_tutup' => 'required|date_format:H:i',
            'harga_weekday' => 'required|numeric',
            'harga_weekend' => 'required|numeric',
            'latitude' => 'required',
            'longitude' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $wisata = new Wisata();

        if ($request->hasFile('foto')) {
            $filename = time().'.'.$request->foto->extension();
            $request->foto->storeAs('public/wisata', $filename);
            $wisata->foto = $filename;
        }

        $wisata->kategori = $request->kategori;
        $wisata->nama = $request->nama;
        $wisata->alamat = $request->alamat;
        $wisata->deskripsi = $request->deskripsi;
        $wisata->jam_buka = $request->jam_buka;
        $wisata->jam_tutup = $request->jam_tutup;
        $wisata->harga_weekday = $request->harga_weekday;
        $wisata->harga_weekend = $request->harga_weekend;
        $wisata->latitude = $request->latitude;
        $wisata->longitude = $request->longitude;
        $wisata->save();

        return redirect()->route('wisata.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $wisata = Wisata::findOrFail($id);
        return view('wisata.edit', compact('wisata'));
    }

    public function update(Request $request, $id)
    {
        $wisata = Wisata::findOrFail($id);

        $request->validate([
            'kategori' => 'required',
            'nama' => 'required',
            'alamat' => 'required',
            'deskripsi' => 'required',
            'jam_buka' => 'required',
            'jam_tutup' => 'required',
            'harga_weekday' => 'required|numeric',
            'harga_weekend' => 'required|numeric',
            'latitude' => 'required',
            'longitude' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = [
            'kategori' => $request->kategori,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
            'jam_buka' => $request->jam_buka,
            'jam_tutup' => $request->jam_tutup,
            'harga_weekday' => $request->harga_weekday,
            'harga_weekend' => $request->harga_weekend,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ];

        if ($request->hasFile('foto')) {
            $filename = time().'.'.$request->foto->extension();
            $request->foto->storeAs('public/wisata', $filename);

            if ($wisata->foto && Storage::exists('public/wisata/' . $wisata->foto)) {
                Storage::delete('public/wisata/' . $wisata->foto);
            }

            $data['foto'] = $filename;
        }

        $wisata->update($data);

        return redirect()->route('wisata.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Wisata::destroy($id);
        return redirect()->route('wisata.index')->with('success', 'Data berhasil dihapus.');
    }

    public function show($id)
    {
        $wisata = Wisata::with('reviews')->findOrFail($id);
        return view('user.wisata.show', compact('wisata'));
    }

    public function storeRating(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500',
            'nama' => 'nullable|string|max:100'
        ]);

        $wisata = Wisata::with('reviews')->findOrFail($id);

        WisataReview::create([
            'wisata_id' => $id,
            'nama' => $request->nama ?? 'Anonim',
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        $totalRating = $wisata->reviews()->sum('rating');
        $ratingCount = $wisata->reviews()->count();

        $wisata->rating = $ratingCount > 0 ? $totalRating / $ratingCount : 0;
        $wisata->rating_count = $ratingCount;
        $wisata->save();

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}