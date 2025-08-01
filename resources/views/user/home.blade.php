<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda Wisatawan</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body, html {
      height: 100%;
    }

    .hero {
      background: url('{{ asset("images/bg-wisatawan.jpg") }}') no-repeat center center/cover;
      height: 100vh;
      position: relative;
      color: white;
      text-align: left;
      padding: 60px 80px;
    }

    .overlay {
      background-color: rgba(0, 0, 0, 0.5);
      height: 100%;
      width: 100%;
      position: absolute;
      top: 0;
      left: 0;
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 700px;
      margin-top: 100px;
    }

    .hero-content h2 {
      font-size: 14px;
      font-weight: 500;
    }

    .hero-content h1 {
      font-size: 36px;
      font-weight: 700;
      margin: 15px 0;
    }

    .hero-content p {
      font-size: 14px;
      margin-bottom: 25px;
    }

    .hero-content a {
      background-color: #e6ff00;
      padding: 10px 20px;
      color: black;
      font-weight: 600;
      text-decoration: none;
      border-radius: 4px;
      display: inline-block;
    }

    .navbar {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 50px;
      z-index: 2;
    }

    .navbar img {
      height: 50px;
    }

    .navbar ul {
      display: flex;
      list-style: none;
      gap: 25px;
    }

    .navbar ul li a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      font-size: 14px;
    }

    .navbar ul li a:hover {
      color: #fdd835;
    }
  </style>
</head>
<body>

  <div class="hero">
    <div class="overlay"></div>

    <div class="navbar">
      <img src="{{ asset('images/logo-banyuwangi.png') }}" alt="Logo">
      <ul>
        <li><a href="{{ route('user.home') }}">Home</a></li>
        <li><a href="{{ route('user.wisata') }}">Data Wisata</a></li>
        <li><a href="{{ route('user.kuliner') }}">Data Kuliner</a></li>
        <li><a href="{{ route('login') }}">Login Admin</a></li>
      </ul>
    </div>

    <div class="hero-content">
      <h2>Sistem Informasi Geografis Destinasi Wisata dan Kuliner</h2>
      <h1>KABUPATEN BANYUWANGI</h1>
      <p>Sistem informasi ini merupakan website pemetaan geografis tempat wisata dan kuliner di wilayah Kabupaten Banyuwangi. Website ini memuat informasi dan lokasi dari wisata dan kuliner di Banyuwangi.</p>
      <a href="{{ route('user.peta') }}">Lihat Peta</a>
    </div>
  </div>

</body>
</html>
