<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create Skill Logs Table
 *
 * EXPLANATION:
 * Migrations are like version control for your database.
 * This file creates the `skill_logs` table where each day's learning entries
 * are stored. When you run `php artisan migrate`, Laravel executes the `up()` method.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the `skill_logs` table with all needed columns.
     */
    public function up(): void
    {
        Schema::create('skill_logs', function (Blueprint $table) {
            // Primary key: Unique auto-incrementing ID for every record
            $table->id();

            // The main skill or topic learned (e.g. "Eloquent Model Relationships")
            $table->string('title');

            // The domain/category (e.g. "Laravel", "Tailwind CSS", "PHP", "Database")
            $table->string('category');

            // The date the user learned this skill (e.g. 2026-11-29)
            // Used to track history and chronological progress
            $table->date('learned_at');

            // Progress percentage from 0 to 100 (e.g. 25 = Beginner, 100 = Mastered)
            $table->unsignedTinyInteger('progress')->default(10);

            // Detailed description or summary of what was learned today
            $table->text('notes')->nullable();

            // created_at & updated_at timestamps managed automatically by Laravel
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * Drops the table if we roll back using `php artisan migrate:rollback`.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_logs');
    }
};
