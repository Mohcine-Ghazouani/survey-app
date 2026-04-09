<?php
use App\Http\Controllers\SurveyController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/survey', [SurveyController::class, 'create']);
Route::post('/survey', [SurveyController::class, 'store'])->name('survey.store');

Route::get('/admin/surveys', [SurveyController::class, 'index']);
