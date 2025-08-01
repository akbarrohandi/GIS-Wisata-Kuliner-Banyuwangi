@extends('template.main')
@section('title', 'Tambah Data Wisata')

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
        justify-content: flex-start; /* dorong ke kiri */
    }

    .form-wrapper {
        background-color: #ffffff;
        padding: 40px;
        border-radius: 16px;
        width: 800px; /* Lebar form */
        margin-left: 30px; /* Geser ke kanan dari sidebar */
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .form-wrapper h5 {
        font-size: 24px;
        font-weight: bold;
        color: #333;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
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

    .btn-simpan {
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

    .btn-simpan:hover {
        background-color: #002d6f;
    }

    @media (max-width: 768px) {
        .form-wrapper {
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
    <div class="form-wrapper">
        <h5>Tambah Data Wisata</h5>
        <form action="{{ route('wisata.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Foto</label>
                <input type="file" name="foto" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Nama Wisata</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label>Jam Buka</label>
                <input type="time" name="jam_buka" class="form-control" required>
            </div>

             <div class="form-group">
                <label>Jam Tutup</label>
                <input type="time" name="jam_tutup" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Harga Tiket Hari Biasa</label>
                <input type="number" name="harga_weekday" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Harga Tiket Akhir Pekan</label>
                <input type="number" name="harga_weekend" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Latitude</label>
                <input type="text" name="latitude" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Longitude</label>
                <input type="text" name="longitude" class="form-control" required>
            </div>

            <button type="submit" class="btn-simpan">Simpan</button>
        </form>
    </div>
</div>
@endsection
