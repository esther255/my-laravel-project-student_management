<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/students');
});

Route::get('/students/create', [StudentController::class, 'create']);   // registration page
Route::post('/students/store', [StudentController::class, 'store']);    // save student
Route::get('/students', [StudentController::class, 'index']);           // list all students
