<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog Mesin EDC')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(180deg, #eff6ff 0%, #f8fafc 40%, #ffffff 100%);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .front-nav {
            background: linear-gradient(90deg, #1e3a8a 0%, #2563eb 55%, #0284c7 100%);
            padding: 14px 24px;
            box-shadow: 0 4px 16px rgba(30, 58, 138, 0.2);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .front-nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }
        .front-brand {
            color: #ffffff;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
        }
        .front-menu {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .front-menu a {
            color: #e0f2fe;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.92rem;
        }
        .front-menu a:hover {
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }
        .btn-admin-nav {
            background: #facc15 !important;
            color: #0f172a !important;
            font-weight: 700 !important;
        }
        .front-content {
            flex: 1;
            max-width: 1200px;
            width: 100%;
            margin: 30px auto;
            padding: 0 20px;
        }
        .hero-box {
            background: linear-gradient(120deg, #1d4ed8 0%, #0284c7 65%, #0d9488 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 36px;
            margin-bottom: 32px;
            box-shadow: 0 14px 30px rgba(29, 78, 216, 0.22);
        }
        .hero-box p { color: #e0f2fe; margin: 12px 0 20px; line-height: 1.6; }
        .btn-hero {
            display: inline-block;
            background: #facc15;
            color: #0f172a;
            font-weight: 700;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 10px;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 22px;
        }
        .edc-card {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s ease;
        }
        .edc-card:hover { transform: translateY(-4px); }
        .edc-card img { width: 100%; height: 195px; object-fit: cover; background: #e2e8f0; }
        .edc-card-body { padding: 16px; flex: 1; }
        .badge-merk {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            margin-bottom: 8px;
        }
        .edc-title { font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-bottom: 6px; }
        .edc-meta { font-size: 0.82rem; color: #0284c7; font-weight: 600; margin-bottom: 8px; }
        .edc-desc { font-size: 0.88rem; color: #475569; line-height: 1.5; }
        .edc-card-foot {
            padding: 12px 16px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .price-tag { color: #059669; font-weight: 800; font-size: 0.95rem; }
        .stock-tag { background: #0f172a; color: #fff; font-size: 0.78rem; padding: 4px 9px; border-radius: 6px; font-weight: 600; }
        .front-footer {
            background: #0f172a;
            color: #94a3b8;
            text-align: center;
            padding: 18px;
            margin-top: 40px;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>
<nav class="front-nav">
    <div class="front-nav-inner">
        <a href="{{ route('front.home') }}" class="front-brand">KATALOG MESIN EDC</a>
        <ul class="front-menu">
            <li><a href="{{ route('front.home') }}">Beranda</a></li>
            <li><a href="{{ route('front.produk') }}">Produk EDC</a></li>
            <li><a href="{{ route('front.artikel') }}">Artikel</a></li>
            <li><a href="{{ route('front.galeri') }}">Galeri</a></li>
            <li><a href="{{ route('login') }}" class="btn-admin-nav">Login Admin</a></li>
        </ul>
    </div>
</nav>

<main class="front-content">
    @yield('content')
</main>

<footer class="front-footer">
    &copy; {{ date('Y') }} Tugas Akhir - Sistem Katalog & Informasi Mesin EDC
</footer>
</body>
</html>