<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <form method="POST" action="{{ route('survey.store') }}">
                @csrf

                <!-- HEADER -->
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-body text-center">
                        <h4 class="text-danger fw-bold">
                            Encuesta de Calidad Educativa - El Centro Sociocultural <br>
                            Lerchundi de Tanger
                        </h4>

                    </div>
                </div>

                <!-- INFO -->
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label">Edad:</label>
                            <input required type="number" name="age" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Fecha:</label>
                            <input required type="date" name="date" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Idioma que estudia:</label>
                            <input required type="text" name="language" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nivel:</label>
                            <select name="level" class="form-select">
                                <option selected></option>
                                <option value="1">A1</option>
                                <option value="2">A2</option>
                                <option value="3">B1</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nombre del profesor:</label>
                            <input required type="text" name="teacher_name" class="form-control">
                        </div>

                        <div class="alert alert-warning text-center mt-3">
                            Nota: Esta encuesta es anónima
                        </div>

                    </div>
                </div>

                <!-- SECTION -->
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <h5 class="text-primary mb-4">Evaluación del profesorado</h5>

                        <!-- Q1 -->
                        <div class="mb-4">
                            <p class="fw-semibold">
                                1. ¿El profesor/a muestra un conocimiento adecuado del idioma que ensena?
                            </p>

                            <div class="form-check"><input required class="form-check-input " type="radio" name="q1" value="Muy adecuado"> <label class="form-check-label">Muy adecuado</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q1" value="Adecuado"> <label class="form-check-label">Adecuado</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q1" value="Poco adecuado"> <label class="form-check-label">Poco adecuado</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q1" value="Inadecuado"> <label class="form-check-label">Inadecuado</label></div>
                        </div>

                        <!-- Q2 -->
                        <div class="mb-4">
                            <p class="fw-semibold">
                                2. ¿El docentecumple con los horarios y la puntualidad establecidos para las clases?
                            </p>

                            <div class="form-check"><input required class="form-check-input " type="radio" name="q2" value="Siempre"> <label class="form-check-label">Siempre</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q2" value="A veces"> <label class="form-check-label">A veces</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q2" value="Casi nunca"> <label class="form-check-label">Casi nunca</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q2" value="Nunca"> <label class="form-check-label">Nunca</label></div>
                        </div>

                        <!-- Q3 -->
                        <div class="mb-4">
                            <p class="fw-semibold">
                                3. ¿El profesor/a muestra accesible y dispuesto a resolver dudas en clases?
                            </p>

                            <div class="form-check"><input required class="form-check-input " type="radio" name="q3" value="Siempre"> <label class="form-check-label">Siempre</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q3" value="A veces"> <label class="form-check-label">A veces</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q3" value="Casi nunca"> <label class="form-check-label">Casi nunca</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q3" value="Nunca"> <label class="form-check-label">Nunca</label></div>
                        </div>

                        <!-- Q4 -->
                        <div class="mb-4">
                            <p class="fw-semibold">
                                4. ¿El docente utiliza una variedad de recursos y materiales para hacer les clases interesantes y dinamicas?
                            </p>

                            <div class="form-check"><input required class="form-check-input " type="radio" name="q4" value="Siempre"> <label class="form-check-label">Siempre</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q4" value="A veces"> <label class="form-check-label">A veces</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q4" value="Casi nunca"> <label class="form-check-label">Casi nunca</label></div>
                            <div class="form-check"><input required class="form-check-input " type="radio" name="q4" value="Nunca"> <label class="form-check-label">Nunca</label></div>
                        </div>

                    </div>
                </div>

                <!-- BUTTON -->
                <div class="text-center mt-4">
                    <button class="btn btn-success px-5 py-2">
                        Enviar
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
