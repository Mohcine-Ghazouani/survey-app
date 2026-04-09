<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center vh-100">

<div class="text-center">

    <!-- 🏫 SCHOOL NAME -->
    <h2 class="text-danger fw-bold mb-3">
        Encuesta de Calidad Educativa - El Centro Sociocultural <br>
        Lerchundi de Tanger
    </h2>



    @if(session('success'))
        <!-- SUCCESS -->
        <div class="alert alert-success">
            {{ session('success') }}
        </div>

        <p class="mt-3">Gracias por completar la encuesta 🙌</p>

    @else
        <!-- BUTTON -->
        <a href="/survey" class="btn btn-primary btn-lg mt-3">
            Ir a la encuesta
        </a>
    @endif

</div>

</body>
</html>
