<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stats</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

   <div class="d-flex justify-content-between align-items-center mb-4">

    <a href="/admin/surveys" class="btn btn-outline-dark">
    ← Back
</a>

    <h4 class="mb-0">
        📊 Estadísticas - {{ $name }}
    </h4>

</div>

    @foreach($stats as $question => $answers)
        <div class="card mb-4 shadow-sm">
            <div class="card-body">

                <h5 class="mb-3 text-primary">
                    {{ strtoupper($question) }}
                </h5>

                @foreach($answers as $answer => $percentage)
                    <div class="mb-2">
                        <strong>{{ $answer }}</strong>

                        <div class="progress">
                            <div
                                class="progress-bar"
                                role="progressbar"
                                style="width: {{ $percentage }}%">
                                {{ $percentage }}%
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    @endforeach

</div>

</body>
</html>
