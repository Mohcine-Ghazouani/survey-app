<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta de Calidad Educativa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f7f3ef;
            font-family: 'Source Sans 3', sans-serif;
            padding: 2rem;
        }

        .card {
            background: #ffffff;
            border-radius: 20px;
            border: 0.5px solid #e0d9d1;
            padding: 3rem 2.5rem;
            max-width: 520px;
            width: 100%;
            text-align: center;
        }

        .logo-badge {
            width: 64px;
            height: 64px;
            background: #c0392b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .logo-badge svg {
            width: 30px;
            height: 30px;
            fill: #ffffff;
        }

        .school-subtitle {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #c0392b;
            margin-bottom: 0.5rem;
        }

        .school-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.65rem;
            color: #1a1714;
            line-height: 1.3;
            margin-bottom: 0.75rem;
        }

        .divider {
            width: 40px;
            height: 3px;
            background: #c0392b;
            border-radius: 2px;
            margin: 1rem auto 1.25rem;
        }

        .description {
            font-size: 15px;
            color: #6b6560;
            line-height: 1.65;
            margin-bottom: 2rem;
        }

        .alert-success {
            background: #f0faf4;
            border: 0.5px solid #7dcea0;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            color: #1e6b3c;
            font-size: 15px;
            margin-bottom: 1rem;
        }

        .thank-you {
            font-size: 14px;
            color: #6b6560;
            margin-top: 0.75rem;
        }

        .btn-survey {
            display: inline-block;
            background: #c0392b;
            color: #ffffff;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 15px;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            letter-spacing: 0.03em;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-survey:hover {
            background: #a93226;
            transform: translateY(-1px);
        }

        .footer-note {
            margin-top: 2rem;
            font-size: 12px;
            color: #c0b8b0;
        }
    </style>
</head>

<body>
<div class="card">

    <div class="logo-badge">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18V17l7 3.82L19 17v-3.82L12 17l-7-3.82z"/>
        </svg>
    </div>

    <p class="school-subtitle">Centro Sociocultural Lerchundi · Tánger</p>

    <h1 class="school-title">Encuesta de Calidad<br>Educativa</h1>

    <div class="divider"></div>

    <p class="description">
        Tu opinión es fundamental para mejorar nuestra comunidad educativa.
        La encuesta es anónima y sólo tarda unos minutos.
    </p>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
        <p class="thank-you">Gracias por completar la encuesta 🙌</p>
    @else
        <a href="/survey" class="btn-survey">Ir a la encuesta &rarr;</a>
    @endif

    <p class="footer-note">Encuesta confidencial &middot; 2026</p>

</div>
</body>
</html>
