<?php

namespace Database\Seeders;

use App\Models\students;
use Illuminate\Database\Seeder;

class StudentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 10; $i++) {
            students::create([
                'name' => fake()->name(),
                'age' => fake()->numberBetween(15, 25),
                'class' => fake()->randomElement(['10th Grade', '11th Grade', '12th Grade', 'College Prep']),
            ]);
        }
    }
}
