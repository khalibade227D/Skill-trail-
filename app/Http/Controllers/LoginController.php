<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/*
|--------------------------------------------------------------------------
| LOGIN CONTROLLER — SIGNING IN & SIGNING OUT
|--------------------------------------------------------------------------
| Flow:
|   GET  /login  --> show()    --> displays login form
|   POST /login  --> store()   --> checks email & password -> starts session
|   POST /logout --> destroy() --> clears session -> sends back to home page
*/
class LoginController extends Controller
{
    // Job 1 (GET /login): Show the login form
    public function show(): View
    {
        return view('Auth.login');
    }

    // Job 2 (POST /login): Check email & password and log the user in
    public function store(Request $request): RedirectResponse
    {
        // Step 1: Make sure both email and password were filled in
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Step 2: Auth::attempt() finds the user by email and compares the hashed password.
        if (Auth::attempt($credentials)) {
            // Step 3: Give the browser a fresh session ID for security (prevents session hijacking).
            $request->session()->regenerate();

            // Step 4: Send the user where they originally tried to go, or /dashboard by default.
            return redirect()->intended('/dashboard');
        }

        // Step 5: Wrong email or password -> bounce back with an error and keep the email typed.
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Job 3 (POST /logout): Log out safely
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        // Wipe the old session and refresh the CSRF token so the old form token can't be reused.
        // Without this, someone with an old session cookie could still appear logged in.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
