<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Arsip IFK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background-image: url('{{ asset("images/gedung-ifk.png") }}');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background: white;
            border-radius: 12px;
            padding: 36px 32px;
            width: 100%;
            max-width: 360px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }

        .logo-wrap {
            text-align: center;
            margin-bottom: 16px;
        }

        .logo-wrap img {
            width: 72px;
            height: 72px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .logo-wrap h1 {
            font-size: 16px;
            font-weight: 800;
            color: #1a1a1a;
            letter-spacing: .3px;
            margin-bottom: 4px;
        }

        .logo-wrap p {
            font-size: 12px;
            color: #555;
            line-height: 1.5;
        }

        .divider {
            border: none;
            border-top: 1px solid #e5e5e5;
            margin: 18px 0 16px;
        }

        .section-label {
            font-size: 13px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 14px;
        }

        .input-group {
            border: 1.5px solid #d0d0d0;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            background: white;
            transition: border-color .15s;
        }

        .input-group:focus-within {
            border-color: #2563eb;
        }

        .input-group .icon {
            padding: 0 12px;
            color: #888;
            font-size: 16px;
            display: flex;
            align-items: center;
        }

        .input-group input {
            border: none;
            outline: none;
            flex: 1;
            padding: 11px 0;
            font-size: 14px;
            color: #1a1a1a;
            background: transparent;
        }

        .input-group input::placeholder {
            color: #aaa;
        }

        .input-group .toggle-pw {
            padding: 0 12px;
            color: #888;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            background: none;
            border: none;
        }

        .input-group .toggle-pw:hover {
            color: #333;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .remember-row label {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #444;
            cursor: pointer;
        }

        .remember-row a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        .remember-row a:hover {
            text-decoration: underline;
        }

        .btn-masuk {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s;
            letter-spacing: .3px;
        }

        .btn-masuk:hover {
            background: #1d4ed8;
        }

        .footer-text {
            text-align: center;
            font-size: 11px;
            color: #aaa;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #eee;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #dc2626;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>

<div class="login-card">

    {{-- Logo & Judul --}}
    <div class="logo-wrap">
        <img src="{{ asset('images/logo-kabmlg.png') }}" alt="Logo">
        <h1>SISTEM INFORMASI ARSIP</h1>
        <p>
            Instalasi Farmasi Kesehatan (IFK)<br>
            Dinas Kesehatan Kabupaten Malang
        </p>
    </div>

    <hr class="divider">

    {{-- Error --}}
    @if($errors->any())
    <div class="alert-error">
        <i class="bi bi-exclamation-circle me-1"></i>
        {{ $errors->first() }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert-error">
        <i class="bi bi-exclamation-circle me-1"></i>
        {{ session('error') }}
    </div>
    @endif

    <div class="section-label">Login ke Sistem</div>

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        {{-- Username --}}
        <div class="input-group">
            <span class="icon"><i class="bi bi-person"></i></span>
            <input
                type="text"
                name="username"
                placeholder="Username"
                value="{{ old('username') }}"
                autocomplete="username"
                required
            >
        </div>

        {{-- Password --}}
        <div class="input-group">
            <span class="icon"><i class="bi bi-lock"></i></span>
            <input
                type="password"
                name="password"
                id="password"
                placeholder="Password"
                autocomplete="current-password"
                required
            >
            <button type="button" class="toggle-pw" onclick="togglePassword()">
                <i class="bi bi-eye" id="eye-icon"></i>
            </button>
        </div>

        {{-- Remember + Lupa Password --}}
        <div class="remember-row">
            <label>
                <input type="checkbox" name="remember"> Ingat saya
            </label>
        </div>

        <button type="submit" class="btn-masuk">Masuk</button>
    </form>

    <div class="footer-text">
        &copy;2026 IFK Dinas Kesehatan Kabupaten Malang
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>

</body>
</html>