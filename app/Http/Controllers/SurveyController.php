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

    public function index()
    {
        $surveys = Survey::latest()->get(); // get all data
        return view('admin.index', compact('surveys'));
    }
}
