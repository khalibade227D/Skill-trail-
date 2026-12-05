<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/*
|--------------------------------------------------------------------------
| REGISTER CONTROLLER — CREATING NEW USER ACCOUNTS
|--------------------------------------------------------------------------
| Flow:
|   GET  /register --> show()  --> shows the empty sign-up page
|   POST /register --> store() --> checks inputs -> saves user -> logs in -> /dashboard
*/
class RegisterController extends Controller
{
    // Job 1 (GET /register): Show the sign-up form view
    public function show(): View
    {
        return view('Auth.register');
    }

    // Job 2 (POST /register): Handle the form when "Sign up" is clicked
    public function store(Request $request): RedirectResponse
    {
        // Step 1: Validate what the user typed before touching the database.
        // Without this, blank emails or mismatched passwords would crash the database or save bad data.
        $data = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'min:8', 'confirmed'], // 'confirmed' checks password === password_confirmation
        ]);

        // Step 2: Save the new user in the `users` table.
        // Hash::make() scrambles the password one-way so real passwords are never stored in plain text.
        // If not hashed, Auth::attempt() during login will fail!
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Step 3: Log the new user in immediately so they don't have to type their password again
        Auth::login($user);

        // Step 4: Redirect to /dashboard (never return a view directly after POST,
        // otherwise refreshing the browser would re-submit the sign-up form!)
        return redirect('/dashboard')->with('success', 'Account created! Welcome to SkillTrail.');
    }
}
