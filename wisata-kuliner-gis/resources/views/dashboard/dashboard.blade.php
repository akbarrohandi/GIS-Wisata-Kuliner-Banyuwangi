@extends('template.main')
@section('title', 'Dashboard')

@section('content')
<div class="dashboard-content" style="text-align: center; padding-top: 100px;">
    <img src="{{ asset('images/logo-banyuwangi.png') }}" alt="Logo" style="width: 120px; margin-bottom: 20px;">
    
    <h1 style="font-size: 35px; font-weight: 600; color: #333; margin-bottom: 20px;">
        Sistem Informasi Geografis Destinasi <br> 
        Wisata dan Kuliner di Kabupaten Banyuwangi
    </h1>
    
    <p style="font-size: 15px; color: #666; margin-bottom: 30px;">
        Platform ini menyediakan data wisata & kuliner lengkap berbasis peta interaktif <br>
        untuk memudahkan wisatawan menjelajahi keindahan Banyuwangi.
    </p>

    <a href="{{ route('user.home') }}" class="btn-web" target="_blank"
       style="background-color: #003f88; color: white; padding: 10px 25px; border-radius: 4px; text-decoration: none; font-size: 14px;">
        Lihat Web
    </a>
</div>
@endsection
