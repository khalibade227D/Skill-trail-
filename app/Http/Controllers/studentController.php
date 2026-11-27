<?php

namespace App\Http\Controllers;

use App\Models\students;

class studentController extends Controller
{
    public function index()
    {
        $all = students::all();

        return view('welcome', ['all' => $all]);
    }
}
