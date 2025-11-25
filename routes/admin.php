<?php

use App\Http\Controllers\Admin\CarrerasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Admin Dashboard';
})->name('dashboard');



Route::resource('carreras', CarrerasController::class);


