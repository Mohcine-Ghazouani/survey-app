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
            background: #f7f3ef;
            min-height: 100vh;
            padding: 2.5rem 1rem;
            font-family: 'Source Sans 3', sans-serif;
            color: #1a1714;
        }

        .survey-wrap {
            max-width: 580px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .s-card {
            background: #fff;
            border-radius: 16px;
            border: 0.5px solid #e0d9d1;
            padding: 1.75rem 2rem;
        }

        .header-card { text-align: center; padding: 2rem; }

        .logo-badge {
            width: 52px; height: 52px;
            background: #c0392b;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
        }
        .logo-badge svg { width: 26px; height: 26px; fill: #fff; }

        .school-sub {
            font-size: 10px; font-weight: 600;
            letter-spacing: 0.12em; text-transform: uppercase;
            color: #c0392b; margin-bottom: 0.4rem;
        }

        .school-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.35rem; color: #1a1714; line-height: 1.35;
        }

        .divider {
            width: 36px; height: 3px;
            background: #c0392b; border-radius: 2px;
            margin: 0.9rem auto 0;
        }

        .section-label {
            font-size: 10px; font-weight: 600;
            letter-spacing: 0.1em; text-transform: uppercase;
            color: #c0392b; margin-bottom: 1.25rem;
        }

        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        .field-group { margin-bottom: 1.1rem; }
        .field-group label {
            display: block; font-size: 13px;
            font-weight: 600; color: #4a4540;
            margin-bottom: 0.35rem;
        }

        .field-group input,
        .field-group select {
            width: 100%; padding: 0.55rem 0.85rem;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 14px; color: #1a1714;
            background: #faf8f5;
            border: 0.5px solid #d5cdc4;
            border-radius: 8px;
            outline: none;
            appearance: none;
            transition: border-color 0.2s;
        }

        .field-group input:focus,
        .field-group select:focus {
            border-color: #c0392b;
            background: #fff;
        }

        .anon-note {
            background: #fef9f0;
            border: 0.5px solid #f0c060;
            border-radius: 10px;
            padding: 0.6rem 1rem;
            font-size: 12px; color: #7a5c10;
            text-align: center;
            margin-top: 0.5rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem; color: #1a1714;
            margin-bottom: 1.5rem;
        }

        .question-block { margin-bottom: 1.75rem; }
        .question-block:last-child { margin-bottom: 0; }

        .q-number {
            display: inline-block;
            font-size: 10px; font-weight: 700;
            letter-spacing: 0.08em; color: #c0392b;
            margin-bottom: 0.35rem;
        }

        .q-text {
            font-size: 14px; font-weight: 600;
            color: #1a1714; line-height: 1.45;
            margin-bottom: 0.75rem;
        }

        .radio-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
        }

        .radio-option {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.5rem 0.85rem;
            border: 0.5px solid #e0d9d1;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px; color: #4a4540;
            transition: background 0.15s, border-color 0.15s;
        }

        .radio-option:hover { background: #faf8f5; border-color: #c0392b; }

        .radio-option input[type="radio"] {
            accent-color: #c0392b;
            width: 15px; height: 15px;
            flex-shrink: 0;
        }

        .q-separator {
            border: none;
            border-top: 0.5px solid #ede8e2;
            margin: 1.5rem 0;
        }

        .submit-btn {
            display: block; width: 100%;
            background: #c0392b; color: #fff;
            font-family: 'Source Sans 3', sans-serif;
            font-size: 15px; font-weight: 600;
            padding: 0.85rem 2rem;
            border: none; border-radius: 50px;
            cursor: pointer; letter-spacing: 0.03em;
            transition: background 0.2s, transform 0.15s;
        }

        .submit-btn:hover { background: #a93226; transform: translateY(-1px); }
    </style>
</head>

<body>
<form method="POST" action="{{ route('survey.store') }}">
    @csrf

    <div class="survey-wrap">

        {{-- HEADER --}}
        <div class="s-card header-card">
            <div class="logo-badge">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18V17l7 3.82L19 17v-3.82L12 17l-7-3.82z"/>
                </svg>
            </div>
            <p class="school-sub">Centro Sociocultural Lerchundi · Tánger</p>
            <h1 class="school-title">Encuesta de Calidad Educativa</h1>
            <div class="divider"></div>
        </div>

        {{-- INFO --}}
        <div class="s-card">
            <p class="section-label">Información del alumno</p>

            <div class="field-row">
                <div class="field-group">
                    <label>Edad</label>
                    <input type="number" name="age" placeholder="Ej. 24" required>
                </div>
                <div class="field-group">
                    <label>Fecha</label>
                    <input type="date" name="date" required>
                </div>
            </div>

            <div class="field-row">
                <div class="field-group">
                    <label>Idioma que estudia</label>
                    <input type="text" name="language" placeholder="Ej. Español" required>
                </div>
                <div class="field-group">
                    <label>Nivel</label>
                    <select name="level">
                        <option value="">— Seleccione —</option>
                        <option value="1">A1</option>
                        <option value="2">A2</option>
                        <option value="3">B1</option>
                    </select>
                </div>
            </div>

            <div class="field-group">
                <label>Nombre del profesor/a</label>
                <input type="text" name="teacher_name" placeholder="Nombre completo" required>
            </div>

            <div class="anon-note">Esta encuesta es completamente anónima</div>
        </div>

        {{-- QUESTIONS --}}
        <div class="s-card">
            <h2 class="section-title">Evaluación del profesorado</h2>

            <div class="question-block">
                <span class="q-number">PREGUNTA 1</span>
                <p class="q-text">¿El profesor/a muestra un conocimiento adecuado del idioma que enseña?</p>
                <div class="radio-group">
                    <label class="radio-option"><input type="radio" name="q1" value="Muy adecuado" required> Muy adecuado</label>
                    <label class="radio-option"><input type="radio" name="q1" value="Adecuado"> Adecuado</label>
                    <label class="radio-option"><input type="radio" name="q1" value="Poco adecuado"> Poco adecuado</label>
                    <label class="radio-option"><input type="radio" name="q1" value="Inadecuado"> Inadecuado</label>
                </div>
            </div>

            <hr class="q-separator">

            <div class="question-block">
                <span class="q-number">PREGUNTA 2</span>
                <p class="q-text">¿El docente cumple con los horarios y la puntualidad establecidos para las clases?</p>
                <div class="radio-group">
                    <label class="radio-option"><input type="radio" name="q2" value="Siempre" required> Siempre</label>
                    <label class="radio-option"><input type="radio" name="q2" value="A veces"> A veces</label>
                    <label class="radio-option"><input type="radio" name="q2" value="Casi nunca"> Casi nunca</label>
                    <label class="radio-option"><input type="radio" name="q2" value="Nunca"> Nunca</label>
                </div>
            </div>

            <hr class="q-separator">

            <div class="question-block">
                <span class="q-number">PREGUNTA 3</span>
                <p class="q-text">¿El profesor/a se muestra accesible y dispuesto a resolver dudas en clase?</p>
                <div class="radio-group">
                    <label class="radio-option"><input type="radio" name="q3" value="Siempre" required> Siempre</label>
                    <label class="radio-option"><input type="radio" name="q3" value="A veces"> A veces</label>
                    <label class="radio-option"><input type="radio" name="q3" value="Casi nunca"> Casi nunca</label>
                    <label class="radio-option"><input type="radio" name="q3" value="Nunca"> Nunca</label>
                </div>
            </div>

            <hr class="q-separator">

            <div class="question-block">
                <span class="q-number">PREGUNTA 4</span>
                <p class="q-text">¿El docente utiliza una variedad de recursos y materiales para hacer las clases interesantes y dinámicas?</p>
                <div class="radio-group">
                    <label class="radio-option"><input type="radio" name="q4" value="Siempre" required> Siempre</label>
                    <label class="radio-option"><input type="radio" name="q4" value="A veces"> A veces</label>
                    <label class="radio-option"><input type="radio" name="q4" value="Casi nunca"> Casi nunca</label>
                    <label class="radio-option"><input type="radio" name="q4" value="Nunca"> Nunca</label>
                </div>
            </div>
        </div>

        <button type="submit" class="submit-btn">Enviar encuesta &rarr;</button>

    </div>
</form>
</body>
</html>
