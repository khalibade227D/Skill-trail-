<?php

namespace Database\Factories;

use App\Models\SkillLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SkillLog>
 */
class SkillLogFactory extends Factory
{
    protected $model = SkillLog::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Laravel', 'PHP', 'Tailwind CSS', 'Database', 'JavaScript', 'DevOps'];

        return [
            'title' => fake()->sentence(4),
            'category' => fake()->randomElement($categories),
            'learned_at' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'progress' => fake()->numberBetween(10, 100),
            'notes' => fake()->paragraph(),
        ];
    }
}
