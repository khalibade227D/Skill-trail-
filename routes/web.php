<?php


/**
 * SkillTrail Routes
 *
 * EXPLANATION:
 * This file maps web browser URLs (HTTP requests) to Controller actions.
 *
 * 1. Root route ('/'):
 *    Directs the home page directly to the SkillLog dashboard.
 *
 * 2. Resource routing ('skills'):
 *    A single `Route::resource('skills', ...)` line registers all 7 standard CRUD routes:
 *    - GET    /skills           (skills.index)   -> Displays the learning history
 *    - GET    /skills/create    (skills.create)  -> Form to log today's learning
 *    - POST   /skills           (skills.store)   -> Saves a new skill log
 *    - GET    /skills/{id}/edit (skills.edit)    -> Form to update an existing entry
 *    - PUT    /skills/{id}      (skills.update)  -> Saves the edits
 *    - DELETE /skills/{id}      (skills.destroy) -> Deletes an entry
 */

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/register', [RegisterController::class, 'show']);
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy']);

Route::get('/skills', [SkillController::class, 'index']);
Route::get('/skills/create', [SkillController::class, 'create']);
Route::post('/skills', [SkillController::class, 'store']);

Route::get('/dashboard', function () {
    return view('dashboard');
});
