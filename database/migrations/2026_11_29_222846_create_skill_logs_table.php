<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the `skill_logs` table with all needed columns.
     */
    public function up(): void
    {
        Schema::create('skill_logs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->date('learned_at');
            $table->unsignedTinyInteger('progress')->default(10);
            $table->text('notes')->nullable();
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
