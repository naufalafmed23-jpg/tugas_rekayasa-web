<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PT Maha Mitra Sejati</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            MAHA MITRA SEJATI
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/tentang">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/produk">Produk EDC</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/kontak">Kontak</a>
                </li>
            </ul>

            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-light ms-lg-3">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="btn btn-warning ms-lg-3">
                    Login Admin
                </a>
            @endauth
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="bg-dark text-white text-center p-4 mt-5">
    <p class="mb-1">PT Maha Mitra Sejati</p>
    <small>Solusi Mesin EDC untuk Kemudahan Transaksi Digital</small>
    <p class="mb-0 mt-2">
        &copy; {{ date('Y') }} PT Maha Mitra Sejati
    </p>
</footer>

</body>
</html>