<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/*
|--------------------------------------------------------------------------
| USER MODEL — TALKS TO THE `users` TABLE
|--------------------------------------------------------------------------
| #[Fillable]: Only these fields can be saved in bulk via User::create([...]).
| #[Hidden]:   Hides password & remember_token if the user is ever converted to JSON.
*/
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Automatically converts database values into helpful PHP formats:
     * - `email_verified_at` becomes a Date object
     * - `password` is always hashed safely
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * One User has many Skills (1-to-Many relationship).
     *
     * Diagram:  [ User (id = 1) ]  --- hasMany --->  [ Skill (user_id = 1), Skill (user_id = 1), ... ]
     *
     * Need: Lets us run `$user->skills()` to get or create skills for this specific user.
     * If missing: Calling `$request->user()->skills()` crashes with "Call to undefined method".
     */
    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class);
    }
}
