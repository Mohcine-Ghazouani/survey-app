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

    public function teacherStats($name)
    {
        $surveys = Survey::where('teacher_name', $name)->get();

        // total responses
        $total = $surveys->count();

        if ($total == 0) {
            return back()->with('error', 'No data for this teacher');
        }

        // function to calculate percentages
        function calculate($collection, $field)
        {
            $counts = $collection->groupBy($field)->map->count();

            return $counts->map(function ($count) use ($collection) {
                return round(($count / $collection->count()) * 100, 2);
            });
        }

        $stats = [
            'q1' => calculate($surveys, 'q1'),
            'q2' => calculate($surveys, 'q2'),
            'q3' => calculate($surveys, 'q3'),
            'q4' => calculate($surveys, 'q4'),
        ];

        return view('admin.stats', compact('stats', 'name'));
    }
}
