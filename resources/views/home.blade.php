{{--
| HOME LANDING PAGE (`resources/views/home.blade.php`)
| Shown at "/" (GET /) to introduce SkillTrail.
| Uses @auth / @else so logged-in users jump straight to their trail,
| while new visitors see "Start Your Trail Free" (/register) and "Log in" (/login).
--}}
@extends('layouts.app')

@section('title', 'SkillTrail — Track What You Learn Every Day')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center py-4 sm:py-10">
        {{-- Left Column: Hero Call-To-Action --}}
        <div class="lg:col-span-7 space-y-5 sm:space-y-6">
            <span
                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-200/80 text-indigo-700 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                Log your daily Progress </span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.15]">
                Turn daily learning into a visible <span class="text-indigo-600">skill trail</span>.
            </h1>

            <p class="text-sm sm:text-base lg:text-lg text-slate-600 leading-relaxed max-w-xl">
                Log what you study each day, set realistic hour goals, and watch your progress stack up step by step on a
                clean chronological timeline.
            </p>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-1">
                @auth
                    <a href="/skills"
                        class="w-full sm:w-auto text-center bg-indigo-600 text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-sm shadow-indigo-600/25 hover:bg-indigo-700 transition">
                        Open My Skill Trail →
                    </a>
                    <a href="/skills/create"
                        class="w-full sm:w-auto text-center bg-white text-slate-700 border border-slate-200 px-5 py-3 rounded-xl text-sm font-semibold hover:bg-slate-100 transition">
                        + Log New Skill
                    </a>
                @else
                    <a href="/register"
                        class="w-full sm:w-auto text-center bg-indigo-600 text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-sm shadow-indigo-600/25 hover:bg-indigo-700 transition">
                        Start Your Trail Free →
                    </a>
                    <a href="/login"
                        class="w-full sm:w-auto text-center bg-white text-slate-700 border border-slate-200 px-5 py-3 rounded-xl text-sm font-semibold hover:bg-slate-100 transition">
                        Log in
                    </a>
                @endauth
            </div>
        </div>

        {{-- Right Column: Sample Progressive Trail Preview --}}
        <div class="lg:col-span-5">
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 shadow-sm p-5 sm:p-6 space-y-5">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-4">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Sample Progressive
                            Trail Preview</p>
                        <h2 class="text-base font-bold text-slate-900">Your Progressive Trail</h2>
                    </div>
                    <span
                        class="text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70 px-2.5 py-1 rounded-full shrink-0">
                        Active
                    </span>
                </div>

                <div class="relative pl-5 sm:pl-6 border-l-2 border-slate-200 ml-1 space-y-5">
                    <div class="relative">
                        <span
                            class="absolute -left-7 sm:-left-8 top-1 w-3.5 h-3.5 rounded-full bg-indigo-600 ring-4 ring-indigo-50"></span>
                        <span class="text-[11px] font-semibold text-indigo-600">Day 3 · Today</span>
                        <p class="text-sm font-bold text-slate-900">Blade Components & Slots</p>
                        <p class="text-xs text-slate-500 mt-0.5">Reusable UI cards · 4 hrs goal</p>
                    </div>

                    <div class="relative">
                        <span
                            class="absolute -left-7 sm:-left-8 top-1 w-3.5 h-3.5 rounded-full bg-slate-300 ring-4 ring-white"></span>
                        <span class="text-[11px] font-semibold text-slate-500">Day 2 · Yesterday</span>
                        <p class="text-sm font-bold text-slate-800">Eloquent Relationships</p>
                        <p class="text-xs text-slate-500 mt-0.5">hasMany & belongsTo · 6 hrs goal</p>
                    </div>

                    <div class="relative">
                        <span
                            class="absolute -left-[28px] sm:-left-[32px] top-1 w-3.5 h-3.5 rounded-full bg-slate-300 ring-4 ring-white"></span>
                        <span class="text-[11px] font-semibold text-slate-500">Day 1 · 2 days ago</span>
                        <p class="text-sm font-bold text-slate-800">Laravel Routing & Auth</p>
                        <p class="text-xs text-slate-500 mt-0.5">GET, POST, PUT, DELETE · 5 hrs goal</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
