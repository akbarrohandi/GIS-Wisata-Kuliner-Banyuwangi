<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title')</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome (v6.4.0 CDN) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-pap7EjzU+DPXW8TRpHHwWwRuUVaUraV9vLdlmE2aK9fDW3KkW1S6r3AFQabqhH2L13nD1EybzXqJbrKAH8ABPw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  @stack('styles')

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      display: flex;
      height: 100vh;
      overflow-x: hidden;
    }

    .sidebar {
      width: 220px;
      background-color: #003f88;
      color: white;
      display: flex;
      flex-direction: column;
      padding-top: 20px;
      position: fixed;
      height: 100vh;
      box-shadow: 2px 0 6px rgba(0, 0, 0, 0.05);
    }

    .sidebar img.logo {
      width: 100px;
      margin: 20px auto 30px;
      display: block;
    }

    .sidebar h3 {
      font-size: 14px;
      text-align: center;
      margin-bottom: 20px;
      color: #fff;
      font-weight: 700;
    }

    .sidebar a {
      color: white;
      text-decoration: none;
      padding: 12px 25px;
      display: flex;
      gap: 12px;
      align-items: center;
      font-size: 14px;
      font-weight: 600;
      transition: 0.3s ease;
      border-left: 4px solid transparent;
    }

    .sidebar a i {
      margin-right: 12px;
      min-width: 10px;
      font-size: 18px;
      display: inline-block;
      text-align: center;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #002f6c;
      color: #fdd835;
      border-left: 4px solid #fdd835;
    }

    .top-bar {
      width: calc(100% - 220px);
      height: 60px;
      background-color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: flex-end;
      padding: 0 30px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      position: fixed;
      top: 0;
      left: 220px;
      z-index: 10;
    }

    .top-user {
      display: flex;
      align-items: center;
      gap: 15px;
      background-color: #f8f9fa;
      padding: 6px 15px;
      border-radius: 20px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .top-user span {
      font-weight: 600;
      color: #003f88;
      font-size: 14px;
    }

    .top-user img {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #ccc;
    }

    .top-user form button {
      background-color: #dc3545;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .top-user form button:hover {
      background-color: #c82333;
      transform: scale(1.05);
    }

    .main-content {
      margin-left: 220px;
      padding: 100px 40px 40px;
      background-color: #f4ebf2;
      min-height: 100vh;
      width: calc(100% - 220px);
      box-sizing: border-box;
    }

    footer {
      text-align: center;
      margin-top: 40px;
      font-size: 13px;
      color: #555;
    }

    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }

      .top-bar {
        width: 100%;
        left: 0;
      }

      .main-content {
        margin-left: 0;
        padding-top: 80px;
      }
    }
  </style>
</head>

<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <img src="{{ asset('images/Logo-dispar.png') }}" alt="Logo" class="logo">
    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
      <i class="fas fa-home"></i> Dashboard
    </a>
    <a href="/wisata" class="{{ request()->is('wisata*') ? 'active' : '' }}">
      <i class="fas fa-map-marker-alt"></i> Data Wisata
    </a>
    <a href="/kuliner" class="{{ request()->is('kuliner*') ? 'active' : '' }}">
      <i class="fas fa-utensils"></i> Data Kuliner
    </a>
  </div>

  <!-- Top Bar -->
  <div class="top-bar">
    <div class="top-user">
      <span>{{ auth()->user()->name }}</span>
      <img src="{{ asset('images/Profile-admin.png') }}" alt="User">
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"><i class="fas fa-sign-out-alt"></i> Keluar</button>
      </form>
    </div>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    @yield('content')

    <footer>
      Copyright © {{ date('Y') }} <strong>Wisata Kuliner GIS</strong>. All rights reserved.
    </footer>
  </div>

  <!-- Font Awesome JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  @stack('scripts')

</body>
</html>
