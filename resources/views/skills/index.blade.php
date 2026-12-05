{{--
| FULL PROGRESSIVE SKILL TRAIL PAGE (`resources/views/skills/index.blade.php`)
|
| Visual layout:
|   ┌──────────────────────────────────────────┐
|   │ ● [Day 2] Dec 4, 2026   Skill Title     │  ▲
|   │ │                                        │  │ Scrollable box
|   │ ● [Day 1] Dec 3, 2026   First Skill     │  ▼ (.trail-scroll)
|   └──────────────────────────────────────────┘
|
| Receives `$skills` from `SkillController::index()`.
--}}
@extends('layouts.app')

@section('title', 'My Skill Trail')

@section('content')
    @php
        $totalSkills = $skills->count();
        $totalHours = $skills->sum('goal_hours');

        // Collect all unique calendar dates from oldest to newest so Day 1 is always your first day
        $orderedDates = $skills->pluck('created_at')->filter()->map(fn ($d) => $d->format('Y-m-d'))->unique()->sort()->values();
        $studyDays = $orderedDates->count();
    @endphp

    <div class="space-y-5 sm:space-y-6">
        {{-- Top Header & Trail Summary --}}
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 p-5 sm:p-8 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full">
                        Progressive Study Trail
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">My Skills Timeline</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    <strong>{{ $totalSkills }}</strong> {{ Str::plural('skill', $totalSkills) }} logged across
                    <strong>{{ $studyDays }}</strong> study {{ Str::plural('day', $studyDays) }}
                    @if ($totalHours > 0)
                        · <strong>{{ $totalHours }}</strong> total goal hours
                    @endif
                </p>
            </div>

            <a href="/skills/create"
                class="w-full md:w-auto inline-flex items-center justify-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm shadow-indigo-600/20 hover:bg-indigo-700 transition shrink-0">
                <span>+</span>
                <span>Log New Skill</span>
            </a>
        </div>

        {{-- Progressive Timeline Container with Sleek Scrollbar --}}
        <div class="bg-white/70 backdrop-blur-xs rounded-2xl sm:rounded-3xl border border-slate-200/90 p-3.5 sm:p-6 shadow-xs">
            @if ($skills->isNotEmpty())
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs text-slate-400 px-1.5 sm:px-2 pb-3 sm:pb-4 mb-3 sm:mb-4 border-b border-slate-200/70">
                    <span>Newest milestones first · Scroll to explore your full trail</span>
                    <span class="font-semibold text-slate-600">{{ $totalSkills }} {{ Str::plural('entry', $totalSkills) }}</span>
                </div>

                {{-- Scrollable container: caps height and turns on custom scrollbar when skills overflow --}}
                <div class="max-h-[65vh] sm:max-h-[36rem] overflow-y-auto trail-scroll pr-1.5 sm:pr-3">
                    <div class="relative pl-4 sm:pl-8 border-l-2 border-slate-200 ml-1.5 sm:ml-3 space-y-4 sm:space-y-5 py-1.5 sm:py-2">
                        @foreach ($skills as $skill)
                            @php
                                $dayIndex = $orderedDates->search($skill->created_at?->format('Y-m-d'));
                                $dayNumber = $dayIndex !== false ? $dayIndex + 1 : 1;
                            @endphp

                            <div class="relative">
                                {{-- Timeline Node Dot: Indigo on the newest milestone (`$loop->first`), slate on older ones --}}
                                <span class="absolute -left-[23px] sm:-left-[40px] top-5 sm:top-6 w-3 h-3 sm:w-3.5 sm:h-3.5 rounded-full border-2 border-white shadow-xs {{ $loop->first ? 'bg-indigo-600 ring-4 ring-indigo-100' : 'bg-slate-400' }}"></span>

                                {{-- Reusable skill-card component --}}
                                <x-skill-card :skill="$skill" :dayNumber="$dayNumber" />
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                {{-- Empty State when user has not added any skills yet --}}
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 sm:p-12 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-3 text-xl">
                        🌱
                    </div>
                    <h2 class="text-base font-bold text-slate-900">No skills on your trail yet</h2>
                    <p class="text-sm text-slate-500 mt-1 mb-5">
                        Click <strong>+ Log New Skill</strong> to record Day 1 of your learning journey.
                    </p>
                    <a href="/skills/create"
                        class="inline-flex items-center justify-center gap-1.5 bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 transition">
                        + Add your first skill
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
