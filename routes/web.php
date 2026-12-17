
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('students.index');
});

// Guest routes
Route::middleware('guest')->group(function () {
    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Logout route
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Existing resource routes
// Protected resource routes
Route::middleware('auth')->group(function () {

    // Workshop 5: Course Search
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Workshop 5: Student Data and Pagination
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Existing resource routes
    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
});