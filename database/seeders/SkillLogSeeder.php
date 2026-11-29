<?php

namespace Database\Seeders;

use App\Models\SkillLog;
use Illuminate\Database\Seeder;

class SkillLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only seed if empty
        if (SkillLog::count() === 0) {
            SkillLog::create([
                'title' => 'Learned Laravel Migrations and Schema Builder',
                'category' => 'Laravel',
                'learned_at' => now()->subDays(3)->format('Y-m-d'),
                'progress' => 90,
                'notes' => 'Explored how migrations act as version control for databases. Learned column types like string, integer, date, and timestamps.',
            ]);

            SkillLog::create([
                'title' => 'Tailwind CSS Component Architecture & @apply',
                'category' => 'Tailwind CSS',
                'learned_at' => now()->subDays(2)->format('Y-m-d'),
                'progress' => 75,
                'notes' => 'Extracted repeating utility classes into app.css using @apply directive. Styled modern cards, badges, and grids.',
            ]);

            SkillLog::create([
                'title' => 'Blade Directives, Loops, and Custom Components',
                'category' => 'Laravel',
                'learned_at' => now()->subDays(1)->format('Y-m-d'),
                'progress' => 85,
                'notes' => 'Understood @foreach vs @forelse, slot injection, props with @props, and attribute merging in Blade.',
            ]);

            SkillLog::create([
                'title' => 'Full CRUD with RESTful Controllers & Validation',
                'category' => 'PHP',
                'learned_at' => now()->format('Y-m-d'),
                'progress' => 60,
                'notes' => 'Connected database models with controllers. Implemented store validation, update logic, and safe deletion with CSRF protection.',
            ]);
        }
    }
}
