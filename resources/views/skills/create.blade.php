{{--
| CREATE SKILL PAGE (`resources/views/skills/create.blade.php`)
|
| Flow:
|   GET /skills/create --> shows this blank form
|   User clicks Save   --> sends POST /skills to SkillController::store()
|   `@csrf`            --> required secret stamp; missing it causes "419 Page Expired"
--}}
@extends('layouts.app')

@section('title', 'Log New Skill — SkillTrail')

@section('content')
    <div class="max-w-lg mx-auto">
        <div class="mb-4 sm:mb-5">
            <a href="/skills" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-indigo-600 transition">
                ← Back to my skill trail
            </a>
        </div>

        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 shadow-xs p-5 sm:p-9">
            <div class="mb-6 pb-5 border-b border-slate-100">
                <span class="inline-block text-[11px] font-semibold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full mb-2">
                    New Milestone
                </span>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Log a skill you learnt</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Today's date ({{ now()->format('D, M j, Y') }}) will be recorded automatically on your trail.</p>
            </div>

            <form method="POST" action="/skills">
                @csrf

                <x-input label="Skill name" name="name" placeholder="e.g. Laravel Blade Components" />

                <div class="mb-4 sm:mb-5">
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Study notes (optional)
                    </label>
                    {{-- old('description') restores typed text if validation fails --}}
                    <textarea name="description" id="description" rows="4"
                        placeholder="Summarize what clicked today, commands you practiced, or key takeaways..."
                        class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <x-input label="Goal in hours (optional)" name="goal_hours" type="number" placeholder="e.g. 10" />

                <x-button>Save to Skill Trail</x-button>
            </form>
        </div>
    </div>
@endsection
