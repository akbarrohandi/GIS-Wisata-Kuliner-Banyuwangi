<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Banyuwangi</title>

    {{-- Meta SEO --}}
    @stack('meta')

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-dX8a3xNwpF5VnhD3o1Xe3KzNMFkGiEDz8pJ8AYM3u9X0A0PYR7qQ0v+8FDUZkCZ5crL6lfYf6nPU+/JxY3c2IQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5edf4;
        }
        .navbar {
            background-color: #003f88;
        }
        .navbar-brand img {
            height: 35px;
        }
        .nav-link {
            color: white !important;
            font-weight: 500;
        }
        .nav-link.active {
            color: #fdd835 !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('user.home') }}">
            <img src="{{ asset('images/logo-banyuwangi.png') }}" alt="logo">
            <span class="ml-2 font-weight-bold">Banyuwangi</span>
        </a>

        <!-- Tombol untuk responsive navbar -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.home') ? 'active' : '' }}" href="{{ route('user.home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.wisata.*') ? 'active' : '' }}" href="{{ route('user.wisata.index') }}">Data Wisata</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.kuliner.*') ? 'active' : '' }}" href="{{ route('user.kuliner.index') }}">Data Kuliner</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- Konten Utama --}}
@yield('content')

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
