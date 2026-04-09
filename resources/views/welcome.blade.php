<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Welcome</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center vh-100">

    <div class="text-center">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>

            <h4 class="mb-3">Gracias por completar la encuesta 🙌</h4>
        @else
            <h4 class="mb-4">Bienvenido</h4>

            <a href="/survey" class="btn btn-primary btn-lg">
                Ir a la encuesta
            </a>
        @endif

    </div>

</body>

</html>
