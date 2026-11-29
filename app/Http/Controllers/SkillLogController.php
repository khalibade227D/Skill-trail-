<?php

namespace App\Http\Controllers;

use App\Models\SkillLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * SkillLogController
 *
 * EXPLANATION:
 * Controllers handle user requests, communicate with Models to fetch or store data,
 * and return Views to be rendered in the browser.
 * This controller handles complete CRUD (Create, Read, Update, Delete) operations
 * for your daily learning progress.
 */
class SkillLogController extends Controller
{
    /**
     * Display a listing of your learning history.
     *
     * EXPLANATION:
     * - Queries the database using Eloquent.
     * - Orders logs by `learned_at` descending (most recent learning first).
     * - Computes key statistics: Total entries, average progress percentage, and categories.
     * - Supports optional category filtering (?category=Laravel).
     */
    public function index(Request $request): View
    {
        $query = SkillLog::query();

        // Optional filter: If user clicks or selects a category filter
        if ($request->filled('category')) {
            $query->where('category', $request->query('category'));
        }

        // Optional search: If user searches for a keyword in title or notes
        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // Sort by the date learned (newest first), then by newest created
        $logs = $query->orderBy('learned_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // Distinct list of categories for filter pills
        $categories = SkillLog::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        // Statistics for summary badges at the top of the dashboard
        $stats = [
            'total' => SkillLog::count(),
            'avg_progress' => round(SkillLog::avg('progress') ?? 0),
            'categories_count' => $categories->count(),
            'mastered_count' => SkillLog::where('progress', '>=', 100)->count(),
        ];

        return view('skill-logs.index', [
            'logs' => $logs,
            'categories' => $categories,
            'stats' => $stats,
            'selectedCategory' => $request->query('category'),
            'searchQuery' => $request->query('search'),
        ]);
    }

    /**
     * Show the form for creating a new learning log.
     *
     * EXPLANATION:
     * Displays a clean form where you input what you learned today,
     * the category, progress percentage, and notes.
     */
    public function create(): View
    {
        // Preset common category suggestions for quick selection
        $suggestedCategories = ['Laravel', 'PHP', 'Tailwind CSS', 'Database', 'JavaScript', 'DevOps', 'Git', 'APIs'];

        return view('skill-logs.create', [
            'suggestedCategories' => $suggestedCategories,
        ]);
    }

    /**
     * Store a newly created skill log in storage.
     *
     * EXPLANATION:
     * 1. Validates user input to prevent empty fields or invalid data.
     * 2. If validation fails, Laravel redirects back with error messages automatically.
     * 3. If validation passes, `SkillLog::create()` saves the new record to the database.
     * 4. Adds a flash message to session to show a green success notification.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'learned_at' => 'required|date',
            'progress' => 'required|integer|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        SkillLog::create($validated);

        return redirect()->route('skills.index')
            ->with('success', '🎉 Great job! Your daily learning log was saved successfully.');
    }

    /**
     * Show the form for editing an existing skill log.
     *
     * EXPLANATION:
     * Uses "Route Model Binding":
     * When the route is `/skills/{skill}/edit`, Laravel automatically
     * finds the matching SkillLog by its ID, or throws a 404 if not found.
     */
    public function edit(SkillLog $skill): View
    {
        $suggestedCategories = ['Laravel', 'PHP', 'Tailwind CSS', 'Database', 'JavaScript', 'DevOps', 'Git', 'APIs'];

        return view('skill-logs.edit', [
            'skillLog' => $skill,
            'suggestedCategories' => $suggestedCategories,
        ]);
    }

    /**
     * Update the specified skill log in storage.
     *
     * EXPLANATION:
     * 1. Validates the updated data.
     * 2. Updates the model record with `$skill->update($validated)`.
     * 3. Redirects to the history dashboard with a success message.
     */
    public function update(Request $request, SkillLog $skill): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'learned_at' => 'required|date',
            'progress' => 'required|integer|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        $skill->update($validated);

        return redirect()->route('skills.index')
            ->with('success', 'Progress updated successfully!');
    }

    /**
     * Remove the specified skill log from storage.
     *
     * EXPLANATION:
     * Deletes the record from the database.
     * Protected by CSRF token and HTTP DELETE method.
     */
    public function destroy(SkillLog $skill): RedirectResponse
    {
        $skill->delete();

        return redirect()->route('skills.index')
            ->with('success', 'Skill log deleted successfully.');
    }
}
