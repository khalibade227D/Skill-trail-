<?php

use App\Http\Controllers\studentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [studentController::class, 'index'])->name('ALLstudents');
Route::get('/', [studentController::class, 'index'])->name('ALLstudents');
