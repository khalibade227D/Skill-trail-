<?php

use Illuminate\Support\Facades\Route;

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

// Home Page: SkillTrail Learning Dashboard
Route::get('/',function(){

return view('home');
});

;
