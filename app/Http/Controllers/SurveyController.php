<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Survey;

class SurveyController extends Controller
{
    // Show form
    public function create()
    {
        return view('survey'); // your blade file name
    }

    // Store data
    public function store(Request $request)
    {

        $request->validate([
            'age' => 'required|integer',
            'date' => 'required|date',
            'language' => 'required',
            'level' => 'required',
            'teacher_name' => 'required',
            'q1' => 'required',
            'q2' => 'required',
            'q3' => 'required',
            'q4' => 'required',
        ]);

        Survey::create($request->all());



        return redirect('/')->with('success', 'Encuesta enviada correctamente ✅');
    }

    public function index(Request $request)
    {
        $query = Survey::query();

        if ($request->teacher_name) {
            $query->where('teacher_name', 'like', '%' . $request->teacher_name . '%');
        }
        $surveys = $query->latest()->get();

        return view('admin.index', compact('surveys'));
    }
}
