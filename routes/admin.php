<?php

use App\Http\Controllers\Admin\CarrerasController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;


    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Carreras
    Route::resource('carreras', CarrerasController::class);

    // Teachers
    Route::resource('teachers', TeacherController::class);

    // Subjects
    Route::resource('subjects', SubjectController::class);


