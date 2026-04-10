<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrativo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f7f3ef;
            font-family: 'Source Sans 3', sans-serif;
            padding: 2rem;
        }

        .login-card {
            background: #fff;
            border-radius: 20px;
            border: 0.5px solid #e0d9d1;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 380px;
        }

        .login-badge {
            width: 48px; height: 48px;
            background: #c0392b;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
        }

        .login-badge svg { width: 22px; height: 22px; fill: #fff; }

        .login-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: #1a1714;
            text-align: center;
            margin-bottom: 0.25rem;
        }

        .login-sub {
            font-size: 12px;
            color: #9e9790;
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .error-box {
            background: #fdf2f2;
            border: 0.5px solid #e8a8a8;
            border-radius: 10px;
            padding: 0.6rem 1rem;
            font-size: 13px;
            color: #922b2b;
            text-align: center;
            margin-bottom: 1.25rem;
        }

        .field-group { margin-bottom: 1rem; }

        .field-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #6b6560;
            margin-bottom: 0.35rem;
        }

        .field-group input {
            width: 100%;
            padding: 0.6rem 0.9rem;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 14px;
            color: #1a1714;
            background: #faf8f5;
            border: 0.5px solid #d5cdc4;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }

        .field-group input:focus {
            border-color: #c0392b;
            background: #fff;
        }

        .field-group input::placeholder { color: #c0b8b0; }

        .submit-btn {
            width: 100%;
            background: #c0392b;
            color: #fff;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 15px;
            font-weight: 600;
            padding: 0.72rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            letter-spacing: 0.03em;
            margin-top: 1.25rem;
            transition: background 0.2s, transform 0.15s;
        }

        .submit-btn:hover { background: #a93226; transform: translateY(-1px); }

        .footer-note {
            text-align: center;
            font-size: 11px;
            color: #c0b8b0;
            margin-top: 1.5rem;
        }
    </style>
</head>

<body>
<div class="login-card">

    <div class="login-badge">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18V17l7 3.82L19 17v-3.82L12 17l-7-3.82z"/>
        </svg>
    </div>

    <h1 class="login-title">Acceso administrativo</h1>
    <p class="login-sub">Centro Sociocultural Lerchundi · Tánger</p>

    @if(session('error'))
        <div class="error-box">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field-group">
            <label>Correo electrónico</label>
            <input type="email" name="email" placeholder="admin@lerchundi.ma"
                   autocomplete="email" value="{{ old('email') }}" required>
        </div>

        <div class="field-group">
            <label>Contraseña</label>
            <input type="password" name="password" placeholder="••••••••"
                   autocomplete="current-password" required>
        </div>

        <button type="submit" class="submit-btn">Entrar &rarr;</button>
    </form>

    <p class="footer-note">Acceso restringido al personal autorizado</p>

</div>
</body>
</html>
