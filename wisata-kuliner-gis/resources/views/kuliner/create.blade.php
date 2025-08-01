@extends('template.main')
@section('title', 'Tambah Data Kuliner')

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

    .form-container {
        background-color: #fff;
        padding: 35px 40px;
        border-radius: 16px;
        width: 100%;
        max-width: 900px;
        margin-left: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .form-container h5 {
        font-size: 22px;
        font-weight: bold;
        color: #003f88;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #333;
        display: block;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-bottom: 0;
        background-color: #fff;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #003f88;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 63, 136, 0.15);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 80px;
    }

    .btn-simpan {
        background-color: #003f88;
        color: #fff;
        padding: 12px 30px;
        border-radius: 8px;
        border: none;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-top: 20px;
    }

    .btn-simpan:hover {
        background-color: #002d6f;
    }

    @media screen and (max-width: 768px) {
        .form-container {
            padding: 25px;
            margin-left: 0;
        }

        .content-wrapper {
            padding: 20px;
            justify-content: center;
        }
    }
</style>

<div class="content-wrapper">
    <div class="form-container">
        <h5>Tambah Data Kuliner</h5>
        <form action="{{ route('kuliner.store') }}" method="POST" enctype="multipart/form-data">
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
                <label>Nama Kuliner</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Daftar Menu</label>
                <textarea name="menu" class="form-control" rows="2" required></textarea>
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
                <label>Harga Min</label>
                <input type="number" name="harga_min" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Harga Max</label>
                <input type="number" name="harga_max" class="form-control" required>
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
