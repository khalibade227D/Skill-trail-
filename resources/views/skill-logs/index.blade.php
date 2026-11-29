@extends('layouts.app')

@section('title', 'SkillTrail - My Learning History')

@section('content')
{{--
    VIEW: skill-logs/index.blade.php
    
    EXPLANATION:
    1. `@extends('layouts.app')`: Inherits the master layout shell (HTML, navbar, footer).
    2. `@section('content')`: Injects this block into `@yield('content')` in the layout.
    3. `@forelse ... @empty`: Iterates over `$logs`. If the array is empty, renders the `@empty` fallback block.
    4. `@csrf` & `@method('DELETE')`: Used in the delete form to safely trigger HTTP DELETE requests.
--}}

<div class="space-y-8">

    {{-- Hero & Stats Section --}}
    <div class="bg-gradient-to-r from-indigo-700 via-indigo-600 to-violet-700 rounded-3xl p-6 sm:p-8 text-white shadow-lg">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="inline-block text-xs uppercase font-bold tracking-wider bg-white/20 px-3 py-1 rounded-full mb-3 text-indigo-100">
                    Daily Growth Journey
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                    Every Day What I Learnt 🚀
                </h1>
                <p class="text-indigo-100 text-sm sm:text-base mt-2 max-w-xl">
                    Track your technical skills, log daily lessons with categories, and update your mastery progress over time.
                </p>
            </div>

            <div>
                <a href="{{ route('skills.create') }}" class="inline-flex items-center gap-2 bg-white hover:bg-indigo-50 text-indigo-900 font-bold px-5 py-3 rounded-2xl shadow-md transition transform hover:-translate-y-0.5 cursor-pointer text-sm">
                    <span class="text-lg">+</span>
                    <span>Log What You Learnt Today</span>
                </a>
            </div>
        </div>

        {{-- Statistics Row --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-8 pt-6 border-t border-white/15">
            <div class="bg-white/10 backdrop-blur-xs rounded-xl p-3 sm:p-4">
                <span class="text-xs text-indigo-200 block font-medium">Total Logs</span>
                <span class="text-2xl sm:text-3xl font-extrabold">{{ $stats['total'] }}</span>
            </div>
            <div class="bg-white/10 backdrop-blur-xs rounded-xl p-3 sm:p-4">
                <span class="text-xs text-indigo-200 block font-medium">Avg Progress</span>
                <span class="text-2xl sm:text-3xl font-extrabold">{{ $stats['avg_progress'] }}%</span>
            </div>
            <div class="bg-white/10 backdrop-blur-xs rounded-xl p-3 sm:p-4">
                <span class="text-xs text-indigo-200 block font-medium">Categories</span>
                <span class="text-2xl sm:text-3xl font-extrabold">{{ $stats['categories_count'] }}</span>
            </div>
            <div class="bg-white/10 backdrop-blur-xs rounded-xl p-3 sm:p-4">
                <span class="text-xs text-indigo-200 block font-medium">Mastered</span>
                <span class="text-2xl sm:text-3xl font-extrabold text-emerald-300">{{ $stats['mastered_count'] }}</span>
            </div>
        </div>
    </div>

    {{-- Filter & Search Toolbar --}}
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
        
        {{-- Category Filter Pills --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-2 sm:pb-0 text-xs font-semibold">
            <span class="text-slate-400 font-medium whitespace-nowrap mr-1">Filter by:</span>
            
            <a href="{{ route('skills.index') }}" 
               class="px-3 py-1.5 rounded-lg border transition whitespace-nowrap {{ empty($selectedCategory) ? 'bg-indigo-600 text-white border-indigo-600 shadow-xs' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                All ({{ $stats['total'] }})
            </a>

            @foreach ($categories as $cat)
                <a href="{{ route('skills.index', ['category' => $cat]) }}" 
                   class="px-3 py-1.5 rounded-lg border transition whitespace-nowrap {{ $selectedCategory === $cat ? 'bg-indigo-600 text-white border-indigo-600 shadow-xs' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        {{-- Keyword Search Form --}}
        <form method="GET" action="{{ route('skills.index') }}" class="flex items-center gap-2 shrink-0">
            @if ($selectedCategory)
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <div class="relative w-full sm:w-56">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ $searchQuery }}" 
                    placeholder="Search topics or notes..." 
                    class="w-full text-xs py-2 pl-3 pr-8 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition"
                >
                @if ($searchQuery)
                    <a href="{{ route('skills.index', $selectedCategory ? ['category' => $selectedCategory] : []) }}" 
                       class="absolute right-2.5 top-2 text-slate-400 hover:text-slate-600 text-xs">✕</a>
                @endif
            </div>
            <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-3 py-2 rounded-xl transition cursor-pointer">
                Search
            </button>
        </form>
    </div>

    {{-- Learning History Timeline / List --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <span>Learning History</span>
                @if ($selectedCategory)
                    <span class="text-xs bg-indigo-50 text-indigo-700 border border-indigo-200 px-2.5 py-0.5 rounded-full font-semibold">
                        Category: {{ $selectedCategory }}
                    </span>
                @endif
            </h2>
            <span class="text-xs text-slate-500">Showing {{ count($logs) }} {{ Str::plural('entry', count($logs)) }}</span>
        </div>

        @forelse ($logs as $log)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs hover:shadow-md transition-all duration-200 group">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-4">
                    
                    {{-- Left: Date & Badges --}}
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            {{-- Date Badge --}}
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-md">
                                <span>📅</span>
                                <span>{{ $log->learned_at->format('M d, Y') }}</span>
                                <span class="text-[10px] text-slate-400 font-normal">({{ $log->learned_at->diffForHumans() }})</span>
                            </span>

                            {{-- Category Badge --}}
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full border {{ $log->getCategoryBadgeClass() }}">
                                {{ $log->category }}
                            </span>

                            {{-- Progress Status Label --}}
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">
                                {{ $log->progress_status }}
                            </span>
                        </div>

                        {{-- Topic Title --}}
                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 group-hover:text-indigo-600 transition">
                            {{ $log->title }}
                        </h3>
                    </div>

                    {{-- Right: Actions (Update & Delete) --}}
                    <div class="flex items-center gap-2 self-end sm:self-auto shrink-0">
                        {{-- Edit Button --}}
                        <a href="{{ route('skills.edit', ['skill' => $log]) }}" 
                           class="inline-flex items-center gap-1 text-xs font-semibold bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 px-3 py-1.5 rounded-lg border border-slate-200 hover:border-indigo-200 transition cursor-pointer">
                            <span>✏️</span>
                            <span>Edit Progress</span>
                        </a>

                        {{-- Delete Form (Uses HTTP DELETE) --}}
                        <form method="POST" action="{{ route('skills.destroy', ['skill' => $log]) }}" onsubmit="return confirm('Are you sure you want to delete this skill log?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="inline-flex items-center gap-1 text-xs font-semibold bg-slate-50 hover:bg-rose-50 text-slate-500 hover:text-rose-600 px-3 py-1.5 rounded-lg border border-slate-200 hover:border-rose-200 transition cursor-pointer">
                                <span>🗑️</span>
                                <span>Delete</span>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Notes / What was learnt --}}
                @if ($log->notes)
                    <div class="bg-slate-50 rounded-xl p-4 text-sm text-slate-600 border border-slate-100 mb-4 whitespace-pre-line leading-relaxed">
                        {{ $log->notes }}
                    </div>
                @endif

                {{-- Progress Bar --}}
                <div class="space-y-1.5 pt-2 border-t border-slate-100">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium text-slate-500">Mastery Progress</span>
                        <span class="font-bold text-slate-800">{{ $log->progress }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                        <div class="h-2.5 rounded-full transition-all duration-500 {{ $log->progress >= 100 ? 'bg-emerald-500' : ($log->progress >= 70 ? 'bg-indigo-600' : ($log->progress >= 40 ? 'bg-amber-500' : 'bg-slate-400')) }}" 
                             style="width: {{ $log->progress }}%"></div>
                    </div>
                </div>

            </div>
        @empty
            {{-- Empty State when no logs match --}}
            <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-12 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-indigo-50 flex items-center justify-center text-3xl">
                    🌱
                </div>
                <h3 class="text-lg font-bold text-slate-800">No Learning Logs Found</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-sm mx-auto">
                    @if ($selectedCategory || $searchQuery)
                        No records matched your search or category filter. Try clearing filters!
                    @else
                        You haven't logged any learning yet. Start your skill trail today!
                    @endif
                </p>
                <div class="mt-6 flex justify-center gap-3">
                    @if ($selectedCategory || $searchQuery)
                        <a href="{{ route('skills.index') }}" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2 rounded-xl transition">
                            Clear Filters
                        </a>
                    @endif
                    <a href="{{ route('skills.create') }}" class="text-xs bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-xl shadow-xs transition">
                        + Log Your First Skill
                    </a>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection
