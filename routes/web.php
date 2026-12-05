<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SkillController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WEB ROUTES — THE RECEPTIONIST OF YOUR APP
|--------------------------------------------------------------------------
|
| Browser Click --> [ routes/web.php ] --> [ Controller ] --> [ View / Redirect ]
|
| Every line here connects a URL + HTTP action to a Controller function:
|   - Route::get()    = Show a page or list (Read)
|   - Route::post()   = Submit form data to save/log in (Create / Process)
|   - Route::put()    = Submit form data to update an existing item (Update)
|   - Route::delete() = Remove an existing item (Delete)
|
| Note: `SkillController::class` passes the class name string (not a `new` object).
| Laravel creates the controller object for you automatically when the URL is visited.
|
| What breaks if a route is missing?
|   Visiting that URL shows "404 Not Found".
| What breaks if you submit POST to a GET route (or vice versa)?
|   Laravel stops it with "405 Method Not Allowed".
*/

// Public Home Page: anyone (logged in or guest) can visit "/"
Route::get('/', function () {
    return view('home');
});

/*
| GUEST-ONLY DOOR (`middleware('guest')`)
| Only visitors who are NOT logged in can open /login and /register.
| If an already-logged-in user tries to visit these, Laravel sends them away automatically.
*/
Route::middleware('guest')->group(function () {
    // Show the sign-up page -> handle sign-up form submission
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    // Show the login page -> handle login form submission
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

/*
| AUTH-ONLY DOOR (`middleware('auth')`)
| Only LOGGED-IN users can enter here.
| Need: Protects user data. Without this gate, `$request->user()` would be `null`
| and crash when a guest opens /dashboard or /skills.
| If a stranger tries to visit these URLs, Laravel redirects them to /login.
*/
Route::middleware('auth')->group(function () {
    // Log out button sends a POST request (never GET, so links can't accidentally log you out)
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Dashboard: loads ONLY the logged-in user's skills, newest first, and displays dashboard.blade.php
    Route::get('/dashboard', function (Request $request) {
        $skills = $request->user()->skills()->latest()->get();

        return view('dashboard', ['skills' => $skills]);
    })->name('dashboard');

    // Skills CRUD (Create, Read, Update, Delete)
    Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');           // Read: list all skills
    Route::get('/skills/create', [SkillController::class, 'create'])->name('skills.create'); // Create form
    Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');         // Save new skill
    Route::get('/skills/{skill}/edit', [SkillController::class, 'edit'])->name('skills.edit'); // Edit form ({skill} = skill ID)
    Route::put('/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');  // Save edited skill
    Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy'); // Delete skill
});
