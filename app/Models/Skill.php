<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/*
|--------------------------------------------------------------------------
| SKILL MODEL — TALKS TO THE `skills` TABLE
|--------------------------------------------------------------------------
| Each row in `skills` is one skill you learned on a specific day (`created_at`).
*/
class Skill extends Model
{
    use HasFactory;

    // `$fillable` is a safety whitelist of form fields allowed in create() / update().
    // If missing: Laravel blocks saving with a `MassAssignmentException` so attackers
    // can't sneak in extra fields like `id` or `user_id`.
    protected $fillable = ['name', 'description', 'goal_hours'];

    /**
     * Each Skill belongs to one User.
     *
     * Diagram:  [ Skill (user_id = 1) ]  --- belongsTo --->  [ User (id = 1) ]
     *
     * Lets us call `$skill->user` to see which user owns this skill.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
