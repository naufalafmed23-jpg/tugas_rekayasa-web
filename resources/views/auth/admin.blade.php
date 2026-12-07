<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Mesin EDC</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">ADMIN EDC</a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('produks.index') }}">Produk EDC</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('artikels.index') }}">Artikel</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('profils.index') }}">Profil</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('galeris.index') }}">Galeri</a></li>
        </ul>
        <form action="{{ route('logout') }}" method="POST">
            @csrf <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>
<div class="container my-4">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @yield('content')
</div>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>