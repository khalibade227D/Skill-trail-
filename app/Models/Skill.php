<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable =  ['name', 'description', 'goal_hours'];

    public function user(){
         return $this->belongsTo(User::class); 
    }

    
    }
