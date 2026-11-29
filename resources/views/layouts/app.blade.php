{{--
    LAYOUT TEMPLATE: layouts/app.blade.php
    
    EXPLANATION:
    Blade layouts serve as the master HTML shell for your application.
    Child views inject their specific content into `@yield('content')`.
    This prevents repeating the <head>, navbar, and footer on every single page!
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SkillTrail - Daily Learning & Progress Tracker')</title>

    {{-- Compile and load Tailwind CSS and JavaScript via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans text-slate-800 antialiased bg-slate-50">

    {{-- Top Navigation Header --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-xs">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            {{-- Brand / Logo --}}
            <a href="{{ route('skills.index') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-white font-black text-xl shadow-md shadow-indigo-200 group-hover:scale-105 transition">
                    ⚡
                </div>
                <div>
                    <span class="font-extrabold text-xl tracking-tight text-slate-900 group-hover:text-indigo-600 transition">SkillTrail</span>
                    <span class="hidden sm:inline-block text-[11px] font-semibold text-indigo-600 bg-indigo-50 border border-indigo-200 px-2 py-0.5 rounded-full ml-1">Learning Tracker</span>
                </div>
            </a>

            {{-- Action Buttons --}}
            <nav class="flex items-center gap-3">
                <a href="{{ route('skills.index') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition px-3 py-1.5 rounded-lg hover:bg-slate-50">
                    📜 History
                </a>
                <a href="{{ route('skills.create') }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-xs hover:shadow-md transition cursor-pointer">
                    <span>+</span>
                    <span>Log Learning</span>
                </a>
            </nav>
        </div>
    </header>

    {{-- Flash Notifications (Success / Error messages stored in session) --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 w-full">
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2 text-sm font-medium">
                    <span>✓</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-xs font-bold ml-4">✕</button>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2 text-sm font-medium">
                    <span>✕</span>
                    <span>{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 text-xs font-bold ml-4">✕</button>
            </div>
        @endif
    </div>

    {{-- Main Page Content --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-auto border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
        <p>Built with <strong>Laravel 11</strong>, <strong>Eloquent ORM</strong>, and <strong>Tailwind CSS</strong>.</p>
    </footer>

</body>
</html>
