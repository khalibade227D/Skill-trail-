{{--
| EDIT SKILL PAGE (`resources/views/skills/edit.blade.php`)
|
| Flow:
|   GET /skills/{id}/edit --> shows this form pre-filled with existing `$skill` data
|   User clicks Update    --> sends POST with `@method('PUT')` to SkillController::update()
|
| Why `@method('PUT')`?
|   HTML <form> tags only support GET and POST.
|   `@method('PUT')` adds a hidden field so Laravel treats it as an Update (PUT) request.
|   Without it, submitting hits POST /skills/{id} and fails with 405 Method Not Allowed.
--}}
@extends('layouts.app')

@section('title', 'Edit Skill — SkillTrail')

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
                    Update Progress
                </span>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Edit skill</h1>
                <p class="text-xs text-slate-500 mt-1">Originally logged on {{ $skill->created_at?->format('D, M j, Y') }}</p>
            </div>

            <form method="POST" action="/skills/{{ $skill->id }}">
                @csrf
                @method('PUT')

                <x-input label="Skill name" name="name" :value="$skill->name" />

                <div class="mb-4 sm:mb-5">
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Study notes (optional)
                    </label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-900 focus:bg-white focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">{{ old('description', $skill->description) }}</textarea>
                    @error('description')
                        <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <x-input label="Goal in hours (optional)" name="goal_hours" type="number" :value="$skill->goal_hours" />

                <x-button>Update Skill</x-button>
            </form>
        </div>
    </div>
@endsection
