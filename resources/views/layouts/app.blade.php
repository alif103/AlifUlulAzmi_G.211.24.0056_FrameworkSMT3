<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Dark neon theme -->
    <link href="{{ asset('css/warm-beige.css') }}" rel="stylesheet">

    <style>
        /* Minimal layout tweaks — theme handled in dark-neon.css */
        body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background: transparent; }
        .auth-container { width: min(100%, 520px); max-width: 520px; padding-left: 1rem; padding-right: 1rem; margin: 0 auto; }
        .card { border: none; }
        .card.card-table .card-body { padding: 0; }
        .card.card-table .table-responsive { padding: 1rem; }
        .pagination { font-size: 0.875rem; margin-bottom: 0; }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4 {{ Auth::check() && Auth::user()->role === 'admin' ? 'navbar-admin' : '' }}">
        <div class="container">
            <a class="navbar-brand fw-bold glow" href="{{ route('home') }}">Perpus</a>
            <div class="d-flex align-items-center flex-wrap">
                <a href="{{ route('home') }}" class="nav-link">Halaman Utama</a>
                @guest
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                    <a href="{{ route('register') }}" class="nav-link">Register</a>
                @endguest
                @auth
                    @if(Auth::user()->role === 'admin')
                        {{-- Menu khusus Admin --}}
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
                        <a href="{{ route('buku.index') }}" class="nav-link">Buku</a>
                        <a href="{{ route('anggota.index') }}" class="nav-link">Anggota dan Users</a>
                        <a href="{{ route('pinjam.index') }}" class="nav-link">Pinjam</a>
                        <a href="{{ route('admin.profile') }}" class="nav-link">Profile</a>
                    @else
                        {{-- Menu khusus User --}}
                        <a href="{{ route('user.dashboard') }}" class="nav-link">Dashboard</a>
                        <a href="{{ route('buku.index') }}" class="nav-link">Buku</a>
                        <a href="{{ route('user.pinjam.index') }}" class="nav-link">Peminjaman</a>
                        <a href="{{ route('user.pengembalian.index') }}" class="nav-link">Pengembalian</a>
                        <a href="{{ route('user.profile') }}" class="nav-link">Profile</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="d-inline ms-2">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main content -->
    <div class="container-fluid px-3 px-md-4 px-lg-5 pb-5">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
</body>
</html>