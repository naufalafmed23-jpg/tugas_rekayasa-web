<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Mesin EDC')</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 50%, #ecfeff 100%);
            min-height: 100vh;
            color: #1e293b;
        }
        .topbar {
            background: linear-gradient(90deg, #0f172a 0%, #1d4ed8 55%, #0284c7 100%);
            color: #ffffff;
            padding: 14px 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.18);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .brand {
            font-size: 1.2rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #ffffff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .brand-badge {
            background: #facc15;
            color: #0f172a;
            font-size: 0.7rem;
            padding: 3px 8px;
            border-radius: 999px;
            font-weight: 800;
        }
        .nav-links {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .nav-links a {
            color: #e2e8f0;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .nav-links a:hover,
        .nav-links a.active {
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
            transform: translateY(-1px);
        }
        .user-area {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.88rem;
        }
        .btn {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.88rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn:hover {
            transform: translateY(-1px);
            opacity: 0.95;
        }
        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        .btn-warning {
            background: linear-gradient(135deg, #f59e0b, #eab308);
            color: #0f172a;
        }
        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
        }
        .btn-secondary {
            background: #64748b;
            color: #fff;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.8rem;
        }
        .container-main {
            max-width: 1200px;
            margin: 28px auto;
            padding: 0 20px;
        }
        .alert-success {
            background: #dcfce7;
            border-left: 5px solid #16a34a;
            color: #14532d;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .card-box {
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .card-header-custom {
            padding: 16px 20px;
            font-weight: 700;
            font-size: 1rem;
            color: #ffffff;
            background: linear-gradient(90deg, #2563eb, #0ea5e9);
        }
        .card-header-warn {
            background: linear-gradient(90deg, #d97706, #f59e0b);
            color: #fff;
        }
        .card-body-custom {
            padding: 20px;
        }
        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        thead th {
            background: #1e293b;
            color: #f8fafc;
            padding: 11px 12px;
            text-align: left;
            font-weight: 600;
        }
        tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }
        tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        tbody tr:hover {
            background: #eff6ff;
        }
        .form-group {
            margin-bottom: 14px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 0.9rem;
            color: #334155;
        }
        .form-control, .form-select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.92rem;
            background: #fff;
        }
        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .page-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .page-head h3, .page-head h4 {
            font-weight: 800;
            color: #0f172a;
        }
    </style>
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('admin.dashboard') }}">
        <span>ADMIN EDC</span>
        <span class="brand-badge">TUGAS AKHIR</span>
    </a>

    <ul class="nav-links">
        <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
        <li><a href="{{ route('produks.index') }}" class="{{ request()->routeIs('produks.*') ? 'active' : '' }}">Produk EDC</a></li>
        <li><a href="{{ route('artikels.index') }}" class="{{ request()->routeIs('artikels.*') ? 'active' : '' }}">Artikel</a></li>
        <li><a href="{{ route('profils.index') }}" class="{{ request()->routeIs('profils.*') ? 'active' : '' }}">Profil</a></li>
        <li><a href="{{ route('galeris.index') }}" class="{{ request()->routeIs('galeris.*') ? 'active' : '' }}">Galeri</a></li>
    </ul>

    <div class="user-area">
        <span>Halo, <strong>{{ session('admin_name', 'Admin EDC') }}</strong></span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</header>

<main class="container-main">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>