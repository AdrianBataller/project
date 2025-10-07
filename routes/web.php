<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Home redirects to login
Route::get('/', function () {
    return redirect('/login');
});

// Authentication pages
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Dashboard routes
Route::get('/dashboard', [StudentController::class, 'index'])->name('dashboard');
Route::post('/dashboard', [StudentController::class, 'fakeLogin']);

// Student management
Route::post('/student/add', [StudentController::class, 'addStudent'])->name('student.add');
Route::post('/student/{id}/edit', [StudentController::class, 'editStudent'])->name('student.edit');
Route::get('/student/{id}/delete', [StudentController::class, 'deleteStudent'])->name('student.delete');
