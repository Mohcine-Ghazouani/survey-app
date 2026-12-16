<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas – {{ $name }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background-color: #f7f3ef;
            font-family: 'Source Sans 3', sans-serif;
        }


.navbar {
            background: #1a1714;
            padding: 0.9rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #c0392b;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .nav-badge {
            width: 36px; height: 36px;
            background: #c0392b;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .nav-badge svg { width: 18px; height: 18px; fill: #fff; }

        .nav-sub {
            font-size: 10px; font-weight: 600;
            letter-spacing: 0.1em; text-transform: uppercase;
            color: #c0392b; margin-bottom: 2px;
        }

        .nav-title {
            font-family: 'Playfair Display', serif;
            font-size: 1rem; color: #f7f3ef;
        }

        .btn-logout {
            background: transparent;
            border: 0.5px solid #c0392b;
            color: #c0392b;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 12px; font-weight: 600;
            padding: 0.35rem 1rem;
            border-radius: 50px;
            cursor: pointer;
            letter-spacing: 0.03em;
            transition: background 0.2s, color 0.2s;
        }

        .btn-logout:hover { background: #c0392b; color: #fff; }


        .stats-wrap {
            max-width: 640px;
            margin: 0 auto;
            margin-top: 2%;
            padding-bottom: 3rem;
        }

        .top-bar {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.45rem 1rem;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: #4a4540;
            background: #fff;
            border: 0.5px solid #d5cdc4;
            border-radius: 50px;
            text-decoration: none;
            transition: background 0.15s, border-color 0.15s, color 0.15s;
        }

        .back-btn:hover {
            background: #f0ece7;
            border-color: #c0392b;
            color: #c0392b;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            color: #1a1714;
        }

        .page-title span { color: #c0392b; }

        .q-card {
            background: #fff;
            border-radius: 16px;
            border: 0.5px solid #e0d9d1;
            padding: 1.5rem 1.75rem;
            margin-bottom: 1.25rem;
        }

        .q-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #c0392b;
            margin-bottom: 0.25rem;
        }

        .q-title {
            font-size: 14px;
            font-weight: 600;
            color: #1a1714;
            line-height: 1.4;
            margin-bottom: 1.25rem;
        }

        .bar-row { margin-bottom: 0.9rem; }
        .bar-row:last-child { margin-bottom: 0; }

        .bar-meta {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 0.3rem;
        }

        .bar-label { font-size: 13px; color: #4a4540; font-weight: 500; }

        .bar-pct { font-size: 13px; font-weight: 700; color: #c0392b; }

        .bar-track {
            height: 8px;
            background: #f0ece7;
            border-radius: 50px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            border-radius: 50px;
            background: linear-gradient(90deg, #c0392b, #e05a4a);
        }

        .bar-fill.low { background: #d5cdc4; }

        .total-note { font-size: 13px; color: #6b6560; margin: -1rem 0 1.5rem; }

        .section-heading {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem; color: #1a1714;
            margin: 2rem 0 1rem;
        }

        .comment {
            font-size: 13px; color: #4a4540; line-height: 1.5;
            padding: 0.6rem 0.85rem; margin-bottom: 0.5rem;
            background: #faf8f5; border-radius: 8px;
            white-space: pre-line;
        }

        .empty-note { font-size: 13px; color: #a09890; }
    </style>
</head>

<body>

    @include('layouts.navbar')
<div class="stats-wrap">

    <div class="top-bar">
        <a href="/admin/surveys" class="back-btn">&larr; Volver</a>
        <h1 class="page-title">Estadísticas &mdash; <span>{{ $name }}</span></h1>
    </div>

    <p class="total-note">{{ $total }} {{ $total === 1 ? 'respuesta' : 'respuestas' }}</p>

    @foreach($sections as $section)
        <h2 class="section-heading">{{ $section['title'] }}</h2>

        @foreach($section['questions'] as $key => $question)
            <div class="q-card">
                <p class="q-label">Pregunta {{ $loop->iteration }}</p>
                <p class="q-title">{{ $question['text'] }}</p>

                @if($question['type'] === 'choice')
                    @if($question['answered'] === 0)
                        <p class="empty-note">Sin respuestas todavía</p>
                    @else
                        @foreach($question['percentages'] as $answer => $percentage)
                            <div class="bar-row">
                                <div class="bar-meta">
                                    <span class="bar-label">{{ $answer }}</span>
                                    <span class="bar-pct">{{ $percentage }}%</span>
                                </div>
                                <div class="bar-track">
                                    <div class="bar-fill {{ $percentage < 20 ? 'low' : '' }}"
                                         style="width: {{ $percentage }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                @else
                    @forelse($question['answers'] as $answer)
                        <p class="comment">{{ $answer }}</p>
                    @empty
                        <p class="empty-note">Sin comentarios</p>
                    @endforelse
                @endif
            </div>
        @endforeach
    @endforeach

</div>
</body>
</html>
