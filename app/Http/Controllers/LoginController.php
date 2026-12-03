<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    // Job 1: show the sign up form
    public function show()
    {
        return view('Auth.login');
    }

}
