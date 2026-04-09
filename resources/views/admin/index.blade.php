<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Surveys</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-light" href="#">
                Encuesta de Calidad Educativa - El Centro Sociocultural Lerchundi de Tanger
            </a>

            <div class="ms-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">

        <h2 class="mb-4 text-center">📊 Survey Responses</h2>


        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <div class="d-flex justify-content-end mb-3">

                    <form method="GET" action="/admin/surveys" class="d-flex" style="max-width: 400px;">

                        <input type="search" name="teacher_name" class="form-control me-2"
                            placeholder="Search teacher..." value="{{ request('teacher_name') }}">

                        <button class="btn btn-primary me-2">
                            Search
                        </button>

                        <a href="/admin/surveys" class="btn btn-secondary">
                            Reset
                        </a>

                    </form>

                </div>

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>Age</th>
                            <th>Language</th>
                            <th>Level</th>
                            <th>Teacher</th>
                            <th>Q1</th>
                            <th>Q2</th>
                            <th>Q3</th>
                            <th>Q4</th>
                            <th>Date</th>
                            <th>Stats</th>
                        </tr>
                    </thead>

                    <tbody class="text-center">

                        @forelse($surveys as $survey)
                            <tr>
                                <td>{{ $survey->id }}</td>
                                <td>{{ $survey->age }}</td>
                                <td>{{ $survey->language }}</td>
                                <td>{{ $survey->level }}</td>
                                <td>{{ $survey->teacher_name }}</td>
                                <td>{{ $survey->q1 }}</td>
                                <td>{{ $survey->q2 }}</td>
                                <td>{{ $survey->q3 }}</td>
                                <td>{{ $survey->q4 }}</td>
                                <td>{{ $survey->date }}</td>
                                <td>
                                    <a href="/admin/teacher/{{ $survey->teacher_name }}" class="btn btn-info btn-sm">
                                        Stats
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">No data yet</td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</body>

</html>
