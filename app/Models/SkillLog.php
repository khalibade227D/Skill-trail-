<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * SkillLog Model
 *
 * EXPLANATION:
 * In Laravel, an Eloquent Model represents a table in your database.
 * This class corresponds to the `skill_logs` table and provides convenient
 * methods to create, query, update, and delete daily learning records.
 */
class SkillLog extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     *
     * EXPLANATION:
     * `$fillable` protects against "Mass Assignment Vulnerabilities".
     * Only these fields can be mass-assigned when using `SkillLog::create($data)`
     * or `$skillLog->update($data)`.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'category',
        'learned_at',
        'progress',
        'notes',
    ];

    /**
     * Attribute type casting.
     *
     * EXPLANATION:
     * Casting automatically converts database strings into native PHP types:
     * - `learned_at => date`: Converts the date string into a Carbon instance
     *   so you can easily format it: `$log->learned_at->format('M d, Y')` or `$log->learned_at->diffForHumans()`.
     * - `progress => integer`: Ensures progress is always treated as an integer.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'learned_at' => 'date',
        'progress' => 'integer',
    ];

    /**
     * Helper method to return a Tailwind badge color based on category.
     *
     * EXPLANATION:
     * Keeps view templates tidy by providing a clean method to style category pills.
     */
    public function getCategoryBadgeClass(): string
    {
        return match (strtolower(trim($this->category))) {
            'laravel', 'backend' => 'bg-red-50 text-red-700 border-red-200',
            'php' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'tailwind css', 'frontend', 'css' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
            'database', 'mysql', 'sql' => 'bg-amber-50 text-amber-700 border-amber-200',
            'javascript', 'js', 'vue', 'react' => 'bg-yellow-50 text-yellow-800 border-yellow-200',
            'devops', 'git' => 'bg-purple-50 text-purple-700 border-purple-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    /**
     * Helper method to return a verbal progress status label.
     */
    public function getProgressStatusAttribute(): string
    {
        return match (true) {
            $this->progress >= 100 => 'Mastered',
            $this->progress >= 75 => 'Advanced',
            $this->progress >= 40 => 'In Progress',
            default => 'Started',
        };
    }
}
