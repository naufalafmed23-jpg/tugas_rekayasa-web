<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Mesin EDC</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1d4ed8 0%, #0284c7 50%, #0d9488 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.28);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(90deg, #0f172a, #1e40af);
            color: #ffffff;
            padding: 22px;
            text-align: center;
        }
        .login-header h4 { font-size: 1.25rem; font-weight: 800; margin-bottom: 4px; }
        .login-header p { font-size: 0.85rem; color: #cbd5e1; }
        .login-body { padding: 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #334155;
            font-size: 0.9rem;
        }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
        }
        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
        }
        .btn-login {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #2563eb, #0284c7);
            color: #ffffff;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
        }
        .btn-login:hover { opacity: 0.95; }
        .alert-err {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #dc2626;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 0.88rem;
            font-weight: 600;
        }
        .alert-ok {
            background: #dcfce7;
            color: #166534;
            border-left: 4px solid #16a34a;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 0.88rem;
            font-weight: 600;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 16px;
            color: #2563eb;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-header">
        <h4>LOGIN ADMIN EDC</h4>
        <p>Sistem Informasi & Katalog Mesin EDC</p>
    </div>
    <div class="login-body">
        @if(session('error')) <div class="alert-err">{{ session('error') }}</div> @endif
        @if(session('success')) <div class="alert-ok">{{ session('success') }}</div> @endif
        @if($errors->any()) <div class="alert-err">{{ $errors->first() }}</div> @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', 'admin@edc.local') }}" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn-login">Masuk ke Dashboard</button>
        </form>

        <a href="{{ route('front.home') }}" class="back-link">&larr; Kembali ke Halaman Depan</a>
    </div>
</div>
</body>
</html>