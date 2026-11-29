@extends('layouts.app')

@section('title', 'Log What I Learnt Today - SkillTrail')

@section('content')
{{--
    VIEW: skill-logs/create.blade.php
    
    EXPLANATION:
    1. `@csrf`: Injects a hidden CSRF token input to protect against Cross-Site Request Forgery.
       Laravel requires this for every POST, PUT, and DELETE form.
    2. `old('fieldName', default)`: Repopulates the form if validation fails so the user doesn't lose their input.
    3. `@error('fieldName')`: Shows specific validation error messages returned by Laravel's validator.
--}}

<div class="max-w-2xl mx-auto">

    {{-- Breadcrumb Navigation --}}
    <div class="mb-6">
        <a href="{{ route('skills.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-indigo-600 transition">
            <span>← Back to Learning History</span>
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-xs">
        
        <div class="mb-8 pb-6 border-b border-slate-100">
            <span class="inline-block text-xs font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-md mb-2">
                New Entry
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Log What You Learnt Today ✍️
            </h1>
            <p class="text-slate-500 text-sm mt-1">
                Document today's concepts, select a category, and set your initial progress level.
            </p>
        </div>

        {{-- Form: Posts to skills.store --}}
        <form method="POST" action="{{ route('skills.store') }}" class="space-y-6">
            @csrf

            {{-- 1. Topic Title --}}
            <div>
                <label for="title" class="block text-sm font-bold text-slate-800 mb-1.5">
                    What did you learn? <span class="text-rose-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    value="{{ old('title') }}" 
                    required 
                    autofocus
                    placeholder="e.g. Eloquent Relationships (hasMany & belongsTo)" 
                    class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition @error('title') border-rose-400 bg-rose-50/30 @enderror"
                >
                @error('title')
                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- 2. Category & Date (2 columns on tablet/desktop) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                
                {{-- Category --}}
                <div>
                    <label for="category" class="block text-sm font-bold text-slate-800 mb-1.5">
                        Category <span class="text-rose-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="category" 
                        name="category" 
                        list="category-suggestions"
                        value="{{ old('category') }}" 
                        required 
                        placeholder="e.g. Laravel, PHP, Database" 
                        class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition @error('category') border-rose-400 bg-rose-50/30 @enderror"
                    >
                    {{-- Datalist for autocomplete suggestions --}}
                    <datalist id="category-suggestions">
                        @foreach ($suggestedCategories as $suggestion)
                            <option value="{{ $suggestion }}">
                        @endforeach
                    </datalist>
                    @error('category')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror

                    {{-- Quick clickable suggestion chips --}}
                    <div class="flex flex-wrap gap-1.5 mt-2">
                        @foreach (array_slice($suggestedCategories, 0, 5) as $cat)
                            <button type="button" 
                                    onclick="document.getElementById('category').value = '{{ $cat }}'"
                                    class="text-[10px] font-semibold bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-600 px-2 py-0.5 rounded transition">
                                +{{ $cat }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Date Learned --}}
                <div>
                    <label for="learned_at" class="block text-sm font-bold text-slate-800 mb-1.5">
                        Date Learned <span class="text-rose-500">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="learned_at" 
                        name="learned_at" 
                        value="{{ old('learned_at', date('Y-m-d')) }}" 
                        required 
                        class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition @error('learned_at') border-rose-400 bg-rose-50/30 @enderror"
                    >
                    @error('learned_at')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- 3. Progress Percentage --}}
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100">
                <div class="flex items-center justify-between mb-2">
                    <label for="progress" class="text-sm font-bold text-slate-800">
                        Current Mastery Progress
                    </label>
                    <span id="progress-display" class="text-base font-extrabold text-indigo-600">
                        {{ old('progress', 50) }}%
                    </span>
                </div>
                
                <input 
                    type="range" 
                    id="progress" 
                    name="progress" 
                    min="0" 
                    max="100" 
                    step="5"
                    value="{{ old('progress', 50) }}" 
                    oninput="document.getElementById('progress-display').textContent = this.value + '%'"
                    class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600"
                >
                <div class="flex justify-between text-[11px] text-slate-400 mt-2 font-medium">
                    <span>0% (Just Started)</span>
                    <span>50% (Understood Core)</span>
                    <span>100% (Mastered)</span>
                </div>
                @error('progress')
                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- 4. Key Notes / Code Snippets --}}
            <div>
                <label for="notes" class="block text-sm font-bold text-slate-800 mb-1.5">
                    Key Lessons, Code Snippets & Notes <span class="text-xs font-normal text-slate-400">(Optional)</span>
                </label>
                <textarea 
                    id="notes" 
                    name="notes" 
                    rows="4" 
                    placeholder="Write key takeaways, things that clicked, commands run, or syntax you want to remember..."
                    class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition leading-relaxed @error('notes') border-rose-400 bg-rose-50/30 @enderror"
                >{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Form Action Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('skills.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 px-4 py-2.5 rounded-xl hover:bg-slate-100 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm px-6 py-2.5 rounded-xl shadow-md hover:shadow-lg transition cursor-pointer">
                    Save to My Skill Trail
                </button>
            </div>
        </form>

    </div>

</div>
@endsection
