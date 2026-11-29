<?php

namespace Tests\Feature;

use App\Models\SkillLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * SkillLogTest
 *
 * EXPLANATION:
 * Feature tests simulate real user interactions by making HTTP requests
 * and verifying that the database, responses, and redirects behave as expected.
 */
class SkillLogTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: User can see the learning history dashboard.
     */
    public function test_user_can_view_learning_history_dashboard(): void
    {
        $log = SkillLog::factory()->create([
            'title' => 'Learned Laravel Routing',
            'category' => 'Laravel',
            'learned_at' => now()->format('Y-m-d'),
            'progress' => 80,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Learned Laravel Routing');
        $response->assertSee('Laravel');
        $response->assertSee('80%');
    }

    /**
     * Test: User can filter logs by category.
     */
    public function test_user_can_filter_logs_by_category(): void
    {
        $laravelLog = SkillLog::factory()->create([
            'title' => 'Deep Dive into Service Providers',
            'category' => 'Laravel',
        ]);

        $vueLog = SkillLog::factory()->create([
            'title' => 'Vue 3 Reactive State',
            'category' => 'Vue',
        ]);

        $response = $this->get('/?category=Laravel');

        $response->assertStatus(200);
        $response->assertSee('Deep Dive into Service Providers');
        $response->assertDontSee('Vue 3 Reactive State');
    }

    /**
     * Test: User can open the create form.
     */
    public function test_user_can_view_create_skill_log_form(): void
    {
        $response = $this->get('/skills/create');

        $response->assertStatus(200);
        $response->assertSee('Log What You Learnt Today');
    }

    /**
     * Test: User can create a new skill log with category, date, and progress.
     */
    public function test_user_can_create_a_new_skill_log(): void
    {
        $data = [
            'title' => 'Understanding Tailwind CSS Flexbox',
            'category' => 'Tailwind CSS',
            'learned_at' => '2026-11-29',
            'progress' => 75,
            'notes' => 'Mastered justify-between, items-center, and responsive flex-col.',
        ];

        $response = $this->post('/skills', $data);

        $response->assertRedirect('/');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('skill_logs', [
            'title' => 'Understanding Tailwind CSS Flexbox',
            'category' => 'Tailwind CSS',
            'progress' => 75,
        ]);
    }

    /**
     * Test: Validation errors are returned when required fields are missing.
     */
    public function test_validation_fails_when_fields_are_missing(): void
    {
        $response = $this->post('/skills', []);

        $response->assertSessionHasErrors(['title', 'category', 'learned_at', 'progress']);
    }

    /**
     * Test: User can open the edit form pre-populated with existing data.
     */
    public function test_user_can_view_edit_form(): void
    {
        $log = SkillLog::factory()->create([
            'title' => 'PHP 8.5 Constructor Promotion',
            'category' => 'PHP',
        ]);

        $response = $this->get("/skills/{$log->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('PHP 8.5 Constructor Promotion');
        $response->assertSee('Edit Learning Entry');
    }

    /**
     * Test: User can update an existing skill log and progress.
     */
    public function test_user_can_update_skill_log_progress(): void
    {
        $log = SkillLog::factory()->create([
            'title' => 'Database Indexing',
            'category' => 'Database',
            'learned_at' => '2026-11-28',
            'progress' => 40,
            'notes' => 'Initial research on B-Tree indexes.',
        ]);

        $updatedData = [
            'title' => 'Database Indexing & Query Optimization',
            'category' => 'Database',
            'learned_at' => '2026-11-29',
            'progress' => 95,
            'notes' => 'Added composite indexes and checked EXPLAIN output.',
        ];

        $response = $this->put("/skills/{$log->id}", $updatedData);

        $response->assertRedirect('/');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('skill_logs', [
            'id' => $log->id,
            'title' => 'Database Indexing & Query Optimization',
            'progress' => 95,
        ]);
    }

    /**
     * Test: User can delete a skill log.
     */
    public function test_user_can_delete_a_skill_log(): void
    {
        $log = SkillLog::factory()->create();

        $response = $this->delete("/skills/{$log->id}");

        $response->assertRedirect('/');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('skill_logs', [
            'id' => $log->id,
        ]);
    }
}
