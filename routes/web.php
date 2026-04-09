<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/survey', function () {
    return view('survey');
});

Route::post('/survey', [SurveyController::class, 'store'])->name('survey.store');
