<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
return view('auth.login');
});



Route::resource('courses', CourseController::class);

Route::resource('students', StudentController::class);

Route::middleware('auth')->group(function () {
    Route::get('/students', function () {
        return view('students');
    })->name('students');
    Route::get('/courses', function () {
        return view('courses');
    })->name('courses');
    Route::post('/students/create', [StudentController::class, 'store'])->name('students.create');
    Route::post('/courses/create', [CourseController::class, 'store'])->name('courses.create');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
    Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
});