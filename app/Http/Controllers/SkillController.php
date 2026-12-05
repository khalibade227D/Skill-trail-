<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/*
|--------------------------------------------------------------------------
| SKILL CONTROLLER — MANAGES YOUR DAILY SKILL TRAIL (CRUD)
|--------------------------------------------------------------------------
| Every method handles one job:
|   index()   --> Show all of YOUR skills (newest first)
|   create()  --> Show the blank "Add skill" form
|   store()   --> Validate & save a new skill into the `skills` table
|   edit()    --> Show the "Edit skill" form filled with old values
|   update()  --> Validate & save your changes to the database
|   destroy() --> Delete a skill from the database
*/
class SkillController extends Controller
{
    // GET /skills -> Read and display all skills belonging to the logged-in user
    public function index(Request $request): View
    {
        // `$request->user()->skills()` fetches ONLY this user's skills (never another user's!).
        // `latest()` puts the newest skill at the top of the trail.
        $skills = $request->user()->skills()->latest()->get();

        // Dot notation `'skills.index'` points to `resources/views/skills/index.blade.php`.
        // Note: Writing `view('/skills')` fails because Laravel uses dots for folders.
        return view('skills.index', ['skills' => $skills]);
    }

    // GET /skills/create -> Show the blank form to add a new skill
    public function create(): View
    {
        return view('skills.create');
    }

    // POST /skills -> Validate form input and save the new skill in the database
    public function store(Request $request): RedirectResponse
    {
        // Step 1: Check user input. If anything fails, Laravel redirects back with red errors automatically.
        $data = $request->validate([
            'name' => ['required', 'max:255'],
            'description' => ['nullable', 'max:1000'],
            'goal_hours' => ['nullable', 'integer', 'min:1', 'max:10000'],
        ]);

        // Step 2: Save through the `skills()` relationship so `user_id` is filled automatically.
        // Calling `Skill::create($data)` directly without `user_id` would cause a database error!
        $request->user()->skills()->create($data);

        // Step 3: Redirect back to /skills with a one-time flash message (`session('success')`).
        return redirect('/skills')->with('success', 'Skill Added!');
    }

    // GET /skills/{skill}/edit -> Show the edit form pre-filled with the existing skill
    // Note: Laravel automatically looks up the `Skill` matching `{skill}` ID in the URL (or gives 404).
    public function edit(Request $request, Skill $skill): View
    {
        // Security check: Stop User B from editing User A's skill by guessing the URL ID.
        // Without this check, anyone logged in could edit anyone else's skills!
        abort_if($skill->user_id !== $request->user()->id, 403);

        return view('skills.edit', ['skill' => $skill]);
    }

    // PUT /skills/{skill} -> Validate updated input and save changes to DB
    public function update(Request $request, Skill $skill): RedirectResponse
    {
        // Security check: Only the owner can update this skill
        abort_if($skill->user_id !== $request->user()->id, 403);

        $data = $request->validate([
            'name' => ['required', 'max:255'],
            'description' => ['nullable', 'max:1000'],
            'goal_hours' => ['nullable', 'integer', 'min:1', 'max:10000'],
        ]);

        // Updates only the columns listed in Skill::$fillable
        $skill->update($data);

        return redirect('/skills')->with('success', 'Skill Updated!');
    }

    // DELETE /skills/{skill} -> Delete the skill from the database
    public function destroy(Request $request, Skill $skill): RedirectResponse
    {
        // Security check: Only the owner can delete this skill
        abort_if($skill->user_id !== $request->user()->id, 403);

        $skill->delete();

        return redirect('/skills')->with('success', 'Skill Deleted!');
    }
}
