<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Job 1: show the sign up form
    public function show()
    {
        return view('Auth.register');
    }

    // Job 2: handle the form when "Sign up" is clicked
    public function store(Request $request)
    {
        // Step 1: check what was typed
        $data = $request->validate([
            'name'     => ['required', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        // Step 2: save the new user in the database
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Step 3: log them in
        Auth::login($user);

        // Step 4: send them to their dashboard
        return redirect('/dashboard');
    }
}