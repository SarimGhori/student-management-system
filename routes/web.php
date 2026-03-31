<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Default welcome page (optional)
Route::get('/', function () {
    return view('welcome');
});

// Students CRUD route
Route::resource('students', StudentController::class);