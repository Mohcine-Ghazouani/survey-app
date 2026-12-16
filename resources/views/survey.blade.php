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

        .ar { font-weight: 500; color: #6b6560; }
        .section-title .ar { display: block; font-family: 'Source Sans 3', sans-serif; font-size: 0.95rem; margin-top: 0.2rem; }
        .q-text-ar {
            font-size: 13px; color: #6b6560; line-height: 1.6;
            margin: -0.5rem 0 0.75rem; text-align: right;
        }
        .text-answer {
            width: 100%; padding: 0.6rem 0.85rem;
            font-family: 'Source Sans 3', sans-serif; font-size: 14px;
            background: #faf8f5; border: 0.5px solid #d5cdc4; border-radius: 8px;
            outline: none; resize: vertical;
        }
        .text-answer:focus { border-color: #c0392b; background: #fff; }
        .field-error { color: #c0392b; font-size: 12px; margin-top: 0.4rem; }
        .error-summary {
            background: #fdecea; border: 0.5px solid #c0392b; border-radius: 10px;
            padding: 0.75rem 1rem; font-size: 13px; color: #a93226; text-align: center;
        }
        .error-summary span { display: block; }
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

        @if($errors->any())
            <div class="error-summary">
                Por favor, revise las respuestas marcadas.
                <span lang="ar" dir="rtl">يرجى مراجعة الإجابات المشار إليها.</span>
            </div>
        @endif

        {{-- INFO --}}
        <div class="s-card">
            <p class="section-label">Información del alumno</p>

            <div class="field-row">
                <div class="field-group">
                    <label>Edad <span class="ar" lang="ar">السن</span></label>
                    <input type="number" name="age" placeholder="Ej. 24" value="{{ old('age') }}" required>
                </div>
                <div class="field-group">
                    <label>Fecha <span class="ar" lang="ar">التاريخ</span></label>
                    <input type="date" name="date" value="{{ old('date') }}" required>
                </div>
            </div>

            <div class="field-row">
                <div class="field-group">
                    <label>Idioma que estudia <span class="ar" lang="ar">اللغة التي تدرسها</span></label>
                    <input type="text" name="language" placeholder="Ej. Español" value="{{ old('language') }}" required>
                </div>
                <div class="field-group">
                    <label>Nivel <span class="ar" lang="ar">مستوى</span></label>
                    <select name="level" required>
                        <option value="">— Seleccione —</option>
                        <option value="A1" @selected(old('level') === 'A1')>A1</option>
                        <option value="A2" @selected(old('level') === 'A2')>A2</option>
                        <option value="B1" @selected(old('level') === 'B1')>B1</option>
                    </select>
                </div>
            </div>

            <div class="field-group">
                <label>Nombre del profesor/a <span class="ar" lang="ar">اسم الأستاذ</span></label>
                <input type="text" name="teacher_name" placeholder="Nombre completo" value="{{ old('teacher_name') }}" required>
            </div>

            <div class="anon-note">Esta encuesta es completamente anónima<br><span lang="ar" dir="rtl">إجاباتك في هذا الاستبيان ستبقى مجهولة الهوية</span></div>
        </div>

        {{-- QUESTIONS --}}
        @foreach($sections as $section)
            <div class="s-card">
                <h2 class="section-title">
                    {{ $section['title'] }}
                    <span class="ar" dir="rtl" lang="ar">{{ $section['title_ar'] }}</span>
                </h2>

                @foreach($section['questions'] as $key => $question)
                    @if(! $loop->first)
                        <hr class="q-separator">
                    @endif

                    <div class="question-block">
                        <span class="q-number">PREGUNTA {{ $loop->iteration }}</span>
                        <p class="q-text">{{ $question['text'] }}</p>
                        <p class="q-text-ar" dir="rtl" lang="ar">{{ $question['text_ar'] }}</p>

                        @if($question['type'] === 'choice')
                            <div class="radio-group">
                                @foreach($question['options'] as $value => $labelAr)
                                    <label class="radio-option">
                                        <input type="radio" name="{{ $key }}" value="{{ $value }}"
                                            @checked(old($key) === $value) @required($loop->first)>
                                        <span>{{ $value }} <span class="ar" lang="ar">/ {{ $labelAr }}</span></span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <textarea name="{{ $key }}" rows="3" class="text-answer"
                                placeholder="Opcional / اختياري">{{ old($key) }}</textarea>
                        @endif

                        @error($key)
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
        @endforeach

        <button type="submit" class="submit-btn">Enviar encuesta &rarr;</button>

    </div>
</form>
</body>
</html>
