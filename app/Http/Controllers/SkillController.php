<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index(){

         $skills = auth()->user()->skill()->latest()->get();

         return view('/skills',['Skills'=> $skills]);
    }
     public function create(){
         return view('skills.create');
    }
     public function store(Request $request){

     $data =  $request->validate([

            'name'=> ['required', 'max:255'],
            'description' => ['nullable', 'max:1000'],
            'goal_hours'  => ['nullable', 'integer', 'min:1', 'max:10000'],
     ]); 

        $request->user()->skills()->create($data);

        return redirect('/skills')->whith('Success', "Skill Added!");

    }
}
