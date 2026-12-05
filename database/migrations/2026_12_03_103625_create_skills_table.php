<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| MIGRATION — BUILDS THE `skills` TABLE IN MYSQL
|--------------------------------------------------------------------------
| Migrations work like blueprints for your database:
|   up()   runs when you execute `php artisan migrate` (creates the table)
|   down() runs when you undo with `php artisan migrate:rollback` (drops the table)
*/
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('skills', function (Blueprint $table) {
            $table->id();                                                    // Unique number for each skill (1, 2, 3...)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();  // Links skill to its owner; deletes skills if user is deleted
            $table->string('name');                                          // Short name of the skill learned
            $table->text('description')->nullable();                         // Optional study notes
            $table->unsignedInteger('goal_hours')->nullable();               // Optional target hours (positive number)
            $table->timestamps();                                            // Auto-creates `created_at` (day learned!) & `updated_at`
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
