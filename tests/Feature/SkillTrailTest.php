<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillTrailTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_home_login_and_register_pages(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
    }

    public function test_guest_is_redirected_to_login_for_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/skills')->assertRedirect('/login');
        $this->get('/skills/create')->assertRedirect('/login');
    }

    public function test_user_can_register_and_is_logged_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Khalifa',
            'email' => 'khalifa@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'khalifa@example.com',
        ]);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('secret123'),
        ]);

        // Wrong password fails
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Correct password logs in
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        // Logout clears session
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_crud_their_skills(): void
    {
        $user = User::factory()->create();

        // Create
        $this->actingAs($user)->post('/skills', [
            'name' => 'Laravel Routing',
            'description' => 'Understanding GET, POST, PUT, DELETE routes.',
            'goal_hours' => 10,
        ])->assertRedirect('/skills')->assertSessionHas('success');

        $skill = Skill::first();
        $this->assertNotNull($skill);
        $this->assertSame($user->id, $skill->user_id);

        // Read (list & dashboard)
        $this->actingAs($user)->get('/skills')
            ->assertStatus(200)
            ->assertSee('Laravel Routing');

        $this->actingAs($user)->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Laravel Routing');

        // Edit & Update
        $this->actingAs($user)->get("/skills/{$skill->id}/edit")
            ->assertStatus(200)
            ->assertSee('Laravel Routing');

        $this->actingAs($user)->put("/skills/{$skill->id}", [
            'name' => 'Laravel Resource Routing',
            'description' => 'Updated notes.',
            'goal_hours' => 20,
        ])->assertRedirect('/skills')->assertSessionHas('success');

        $this->assertDatabaseHas('skills', [
            'id' => $skill->id,
            'name' => 'Laravel Resource Routing',
            'goal_hours' => 20,
        ]);

        // Delete
        $this->actingAs($user)->delete("/skills/{$skill->id}")
            ->assertRedirect('/skills')->assertSessionHas('success');

        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
    }

    public function test_user_cannot_edit_or_delete_another_users_skill(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $skill = $owner->skills()->create([
            'name' => 'Private Skill',
            'description' => 'Only owner can touch this.',
            'goal_hours' => 5,
        ]);

        $this->actingAs($otherUser)->get("/skills/{$skill->id}/edit")->assertStatus(403);
        $this->actingAs($otherUser)->put("/skills/{$skill->id}", ['name' => 'Hacked'])->assertStatus(403);
        $this->actingAs($otherUser)->delete("/skills/{$skill->id}")->assertStatus(403);

        $this->assertDatabaseHas('skills', ['id' => $skill->id, 'name' => 'Private Skill']);
    }
}
