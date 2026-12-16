<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Surveys</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background-color: #f7f3ef;
            font-family: 'Source Sans 3', sans-serif;
        }

        /* ── Navbar ── */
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

        /* ── Page body ── */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }

        .page-header { text-align: center; margin-bottom: 2rem; }

        .page-header-sub {
            font-size: 11px; font-weight: 600;
            letter-spacing: 0.12em; text-transform: uppercase;
            color: #c0392b; margin-bottom: 0.4rem;
        }

        .page-header-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.65rem; color: #1a1714;
        }

        .divider {
            width: 40px; height: 3px;
            background: #c0392b; border-radius: 2px;
            margin: 0.75rem auto 0;
        }

        /* ── Card ── */
        .card {
            background: #fff;
            border-radius: 20px;
            border: 0.5px solid #e0d9d1;
            padding: 1.75rem 2rem;
        }

        /* ── Toolbar ── */
        .toolbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
            margin-bottom: 1.25rem;
        }

        .search-input {
            border: 0.5px solid #e0d9d1;
            border-radius: 50px;
            padding: 0.45rem 1rem;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 13px; color: #1a1714;
            background: #f7f3ef;
            outline: none;
            width: 220px;
            transition: border-color 0.2s;
        }

        .search-input:focus { border-color: #c0392b; }

        .btn-primary {
            background: #c0392b; color: #fff; border: none;
            border-radius: 50px; padding: 0.45rem 1.25rem;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 13px; font-weight: 600; cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
        }

        .btn-primary:hover { background: #a93226; }

        .btn-secondary {
            background: transparent; color: #6b6560;
            border: 0.5px solid #e0d9d1; border-radius: 50px;
            padding: 0.45rem 1.25rem;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 13px; cursor: pointer;
            text-decoration: none; display: inline-block;
            transition: border-color 0.2s, color 0.2s;
        }

        .btn-secondary:hover { border-color: #c0b8b0; color: #1a1714; }

        /* ── Table ── */
        .table-responsive { overflow-x: auto; }

        table {
            width: 100%; border-collapse: collapse;
            font-size: 13px;
        }

        thead tr { border-bottom: 2px solid #c0392b; }

        th {
            font-size: 10px; font-weight: 600;
            letter-spacing: 0.1em; text-transform: uppercase;
            color: #c0392b; padding: 0 0.75rem 0.65rem;
            text-align: center; white-space: nowrap;
        }

        td {
            padding: 0.7rem 0.75rem;
            text-align: center; color: #1a1714;
            border-bottom: 0.5px solid #f0ece8;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #fdf9f7; }

        .btn-info {
            background: transparent;
            border: 0.5px solid #c0392b;
            color: #c0392b;
            border-radius: 50px;
            padding: 0.25rem 0.85rem;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 12px; font-weight: 600;
            text-decoration: none; display: inline-block;
            transition: background 0.2s, color 0.2s;
        }

        .btn-info:hover { background: #c0392b; color: #fff; }

        td { white-space: nowrap; }
        td.text-cell { white-space: normal; min-width: 180px; text-align: left; }

        .footer-note {
            text-align: center;
            margin-top: 1.75rem;
            font-size: 12px;
            color: #c0b8b0;
        }
    </style>
</head>

<body>

    @include('layouts.navbar')

    <div class="container py-4">

        <div class="page-header">
            <p class="page-header-sub">Panel de Administración</p>
            <h2 class="page-header-title">Survey Responses</h2>
            <div class="divider"></div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <div class="toolbar">
                    <form method="GET" action="/admin/surveys" style="display:flex; align-items:center; gap:8px;">
                        <input type="search" name="teacher_name" class="search-input"
                            placeholder="Search teacher..." value="{{ request('teacher_name') }}">
                        <button class="btn-primary">Search</button>
                        <a href="/admin/surveys" class="btn-secondary">Reset</a>
                    </form>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Age</th>
                            <th>Language</th>
                            <th>Level</th>
                            <th>Teacher</th>
                            @foreach($questions as $key => $question)
                                <th title="{{ $question['text'] }}">{{ strtoupper($key) }}</th>
                            @endforeach
                            <th>Date</th>
                            <th>Stats</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($surveys as $survey)
                            <tr>
                                <td>{{ $survey->id }}</td>
                                <td>{{ $survey->age }}</td>
                                <td>{{ $survey->language }}</td>
                                <td>{{ $survey->level }}</td>
                                <td>{{ $survey->teacher_name }}</td>
                                @foreach($questions as $key => $question)
                                    <td @if($question['type'] === 'text') class="text-cell" title="{{ $survey->$key }}" @endif>
                                        {{ $question['type'] === 'text' ? \Illuminate\Support\Str::limit($survey->$key, 40) : $survey->$key }}
                                    </td>
                                @endforeach
                                <td>{{ $survey->date }}</td>
                                <td>
                                    <a href="/admin/teacher/{{ rawurlencode($survey->teacher_name) }}" class="btn-info btn-sm">
                                        Stats
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 7 + count($questions) }}" style="color:#6b6560; padding:1.5rem;">No data yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

        <p class="footer-note">Encuesta confidencial &middot; 2026</p>

    </div>

</body>
</html>
