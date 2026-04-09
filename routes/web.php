<?php
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\AuthController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/survey', [SurveyController::class, 'create']);
Route::post('/survey', [SurveyController::class, 'store'])->name('survey.store');


Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/admin/surveys', [SurveyController::class, 'index'])
    ->middleware('auth');
Route::get('/admin/teacher/{name}', [SurveyController::class, 'teacherStats'])
    ->middleware('auth');
