{{--
| DASHBOARD PAGE (`resources/views/dashboard.blade.php`)
| Shown at "/dashboard" (protected by `auth` middleware).
| Receives `$skills` from `routes/web.php` and summarizes:
|   1. Total skills learned (`$skills->count()`)
|   2. Unique study days (`$orderedDates->count()`)
|   3. Combined target hours (`$skills->sum('goal_hours')`)
|   4. A scrollable preview of your 6 newest trail milestones
--}}
@extends('layouts.app')

@section('title', 'Dashboard — SkillTrail')

@section('content')
    @php
        $totalSkills = $skills->count();
        $totalHours = $skills->sum('goal_hours');

        // Turn every skill's date into "YYYY-MM-DD", remove duplicates, and sort oldest -> newest.
        // That way Day 1 = your very first study date, Day 2 = your second study date, etc.
        $orderedDates = $skills->pluck('created_at')->filter()->map(fn ($d) => $d->format('Y-m-d'))->unique()->sort()->values();
        $studyDays = $orderedDates->count();
    @endphp

    <div class="space-y-6 sm:space-y-8">
        {{-- Top Welcome Banner --}}
        <div class="bg-slate-900 text-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-5 sm:gap-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-300 mb-1.5">Study Overview</p>
                <h1 class="text-xl sm:text-3xl font-bold tracking-tight break-words">
                    Welcome back, {{ auth()->user()->name }}
                </h1>
                <p class="text-slate-300 text-sm mt-1.5">
                    Keep your daily study streak alive — every small skill logged moves your trail forward.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:flex sm:flex-wrap gap-2.5 sm:gap-3 w-full md:w-auto shrink-0">
                <a href="/skills"
                    class="text-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-white/10 text-white hover:bg-white/20 transition">
                    Full Trail
                </a>
                <a href="/skills/create"
                    class="text-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-500 shadow-sm transition">
                    + Log Skill
                </a>
            </div>
        </div>

        {{-- 3 Summary Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Skills Learned</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5 sm:mt-2">{{ $totalSkills }}</p>
                <p class="text-xs text-slate-500 mt-1">Logged across your trail</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Study Days</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-indigo-600 mt-1.5 sm:mt-2">{{ $studyDays }}</p>
                <p class="text-xs text-slate-500 mt-1">Unique days with progress</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Target Study Hours</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5 sm:mt-2">{{ $totalHours }} <span class="text-sm sm:text-base font-semibold text-slate-400">hrs</span></p>
                <p class="text-xs text-slate-500 mt-1">Combined skill goal hours</p>
            </div>
        </div>

        {{-- Recent Progressive Trail Box --}}
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 p-4 sm:p-7 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-5 sm:mb-6">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Recent Skill Trail</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Your latest study milestones ordered by day learned</p>
                </div>

                @if ($totalSkills > 0)
                    <a href="/skills" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">
                        View all ({{ $totalSkills }}) →
                    </a>
                @endif
            </div>

            @if ($skills->isNotEmpty())
                {{-- `.trail-scroll` activates our custom thin scrollbar when content exceeds max height --}}
                <div class="max-h-[60vh] sm:max-h-[30rem] overflow-y-auto trail-scroll pr-1.5 sm:pr-2">
                    <div class="relative pl-4 sm:pl-7 border-l-2 border-slate-200 ml-1.5 sm:ml-2 space-y-4 sm:space-y-5 py-1">
                        @foreach ($skills->take(6) as $skill)
                            @php
                                $dayIndex = $orderedDates->search($skill->created_at?->format('Y-m-d'));
                                $dayNumber = $dayIndex !== false ? $dayIndex + 1 : 1;
                            @endphp
                            <div class="relative">
                                <span class="absolute -left-[23px] sm:-left-[36px] top-6 w-3 h-3 sm:w-3.5 sm:h-3.5 rounded-full border-2 border-white shadow-xs {{ $loop->first ? 'bg-indigo-600 ring-4 ring-indigo-50' : 'bg-slate-400' }}"></span>
                                <x-skill-card :skill="$skill" :dayNumber="$dayNumber" />
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 p-8 sm:p-10 text-center">
                    <p class="text-sm font-medium text-slate-600">Your skill trail is empty right now.</p>
                    <p class="text-xs text-slate-400 mt-1 mb-4">Record your very first skill to start Day 1 of your study log.</p>
                    <a href="/skills/create"
                        class="inline-flex items-center gap-1.5 bg-indigo-600 text-white px-4 py-2 rounded-xl text-xs font-semibold hover:bg-indigo-700 transition">
                        + Start Day 1
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
