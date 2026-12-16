<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Survey;

class SurveyController extends Controller
{
    // Show form
    public function create()
    {
        return view('survey', ['sections' => config('survey.sections')]);
    }

    // Store data
    public function store(Request $request)
    {
        $rules = [
            'age' => 'required|integer|min:1|max:120',
            'date' => 'required|date',
            'language' => 'required|string|max:255',
            'level' => ['required', Rule::in(['A1', 'A2', 'B1'])],
            'teacher_name' => 'required|string|max:255',
        ];

        foreach (Survey::questions() as $key => $question) {
            $rules[$key] = $question['type'] === 'choice'
                ? ['required', Rule::in(array_keys($question['options']))]
                : ['nullable', 'string', 'max:2000'];
        }

        Survey::create($request->validate($rules));

        return redirect('/')->with('success', 'Encuesta enviada correctamente ✅');
    }

    public function index(Request $request)
    {
        $query = Survey::query();

        if ($request->teacher_name) {
            $query->where('teacher_name', 'like', '%' . $request->teacher_name . '%');
        }
        $surveys = $query->latest()->get();

        return view('admin.index', [
            'surveys' => $surveys,
            'questions' => Survey::questions(),
        ]);
    }

    public function teacherStats($name)
    {
        $surveys = Survey::where('teacher_name', $name)->get();

        $total = $surveys->count();

        if ($total == 0) {
            return back()->with('error', 'No data for this teacher');
        }

        // For each section: percentage per option of every choice question,
        // and the non-empty answers of every free-text question.
        $sections = [];

        foreach (config('survey.sections') as $sectionKey => $section) {
            $questions = [];

            foreach ($section['questions'] as $key => $question) {
                $answered = $surveys->whereNotNull($key)->where($key, '!=', '');

                if ($question['type'] === 'choice') {
                    $count = $answered->count();
                    $percentages = [];
                    foreach (array_keys($question['options']) as $option) {
                        $percentages[$option] = $count
                            ? round($answered->where($key, $option)->count() / $count * 100, 2)
                            : 0;
                    }
                    $questions[$key] = $question + ['answered' => $count, 'percentages' => $percentages];
                } else {
                    $questions[$key] = $question + ['answers' => $answered->pluck($key)->all()];
                }
            }

            $sections[$sectionKey] = ['title' => $section['title'], 'questions' => $questions];
        }

        return view('admin.stats', compact('sections', 'name', 'total'));
    }
}
