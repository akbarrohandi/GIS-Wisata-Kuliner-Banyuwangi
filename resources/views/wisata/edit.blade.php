@extends('template.main')
@section('title', 'Edit Data Wisata')

@section('content')
<style>
    body {
        background-color: #f4ebf2;
    }

    .content-wrapper {
        padding: 40px;
        background-color: #f4ebf2;
        min-height: 100vh;
        display: flex;
        justify-content: flex-start;
    }

    .edit-container {
        background-color: #fff;
        padding: 35px 40px;
        border-radius: 16px;
        width: 800px;
        margin-left: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .edit-container h4 {
        font-size: 24px;
        font-weight: bold;
        color: #003f88;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        font-weight: 600;
        font-size: 14px;
        display: block;
        margin-bottom: 8px;
        color: #222;
    }

    .form-control {
        width: 100%;
        padding: 10px 15px;
        font-size: 14px;
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #003f88;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 63, 136, 0.15);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .form-inline-img {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .form-inline-img img {
        max-width: 80px;
        border-radius: 6px;
        object-fit: cover;
        border: 1px solid #ddd;
    }

    .btn-primary {
        background-color: #003f88;
        color: white;
        border: none;
        padding: 12px 30px;
        font-size: 14px;
        font-weight: bold;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        display: inline-block;
        margin-top: 20px;
    }

    .btn-primary:hover {
        background-color: #002d6f;
    }

    @media (max-width: 768px) {
        .edit-container {
            width: 100%;
            margin-left: 0;
            padding: 25px;
        }

        .content-wrapper {
            padding: 20px;
            justify-content: center;
        }
    }
</style>

<div class="content-wrapper">
    <div class="edit-container">
        <h4>Edit Data Wisata</h4>

        {{-- Menampilkan error validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 20px;">
                <ul style="padding-left: 20px; margin: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('wisata.update', $wisata->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Foto (Kosongkan jika tidak diubah)</label>
                <div class="form-inline-img">
                    <input type="file" name="foto" class="form-control" style="flex: 1">
                    @if($wisata->foto)
                        <img src="{{ asset('storage/wisata/' . $wisata->foto) }}" alt="Foto saat ini">
                    @else
                        <img src="{{ asset('images/placeholder.png') }}" alt="Tidak ada foto">
                    @endif
                </div>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $wisata->kategori) }}" required>
            </div>

            <div class="form-group">
                <label>Nama Wisata</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $wisata->nama) }}" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $wisata->alamat) }}" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" required>{{ old('deskripsi', $wisata->deskripsi) }}</textarea>
            </div>

            <div class="form-group">
                <label>Jam Buka</label>
                <input type="time" name="jam_buka" class="form-control" value="{{ old('jam_buka', $wisata->jam_buka) }}" required>
            </div>

            <div class="form-group">
                <label>Jam Tutup</label>
                <input type="time" name="jam_tutup" class="form-control" value="{{ old('jam_tutup', $wisata->jam_tutup) }}" required>
            </div>

            <div class="form-group">
                <label>Harga Tiket Hari Biasa</label>
                <input type="number" name="harga_weekday" class="form-control" value="{{ old('harga_weekday', $wisata->harga_weekday) }}" required>
            </div>

            <div class="form-group">
                <label>Harga Tiket Akhir Pekan</label>
                <input type="number" name="harga_weekend" class="form-control" value="{{ old('harga_weekend', $wisata->harga_weekend) }}" required>
            </div>

            <div class="form-group">
                <label>Latitude</label>
                <input type="text" name="latitude" class="form-control" value="{{ old('latitude', $wisata->latitude) }}" required>
            </div>

            <div class="form-group">
                <label>Longitude</label>
                <input type="text" name="longitude" class="form-control" value="{{ old('longitude', $wisata->longitude) }}" required>
            </div>

            <button type="submit" class="btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
