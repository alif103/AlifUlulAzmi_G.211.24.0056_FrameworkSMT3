<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Dark neon theme overrides -->
    <link href="{{ asset('css/warm-beige.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg mb-4">
  <div class="container">
    <a class="navbar-brand glow" href="{{ url('/') }}">Perpus</a>
    <div>
        <a href="{{ route('buku.index') }}" class="nav-link d-inline">Buku</a>
        <a href="{{ route('anggota.index') }}" class="nav-link d-inline">Anggota</a>
        <a href="{{ route('pinjam.index') }}" class="nav-link d-inline">Pinjam</a>
    </div>
  </div>
</nav>

@yield('content')

</body>
</html>