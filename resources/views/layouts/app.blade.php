{{--
|--------------------------------------------------------------------------
| MASTER PAGE FRAME (`layouts/app.blade.php`)
|--------------------------------------------------------------------------
| Every page extends this layout so we write <head>, navbar, and footer ONCE:
|
|   Child Page (`@extends('layouts.app')`)
|       └── puts its title into `@yield('title')`
|       └── puts its body  into `@yield('content')`
|
| Design Principle (60 : 30 : 10):
|   60% Neutral background (bg-slate-50)
|   30% White navbar/cards + dark slate text (bg-white, text-slate-900)
|   10% Indigo accent buttons & active highlights (bg-indigo-600)
--}}
<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- @yield('title', 'default'): Displays each page's title, or falls back to the default --}}
    <title>@yield('title', 'SkillTrail — Progressive Study Tracker')</title>
    {{-- @vite loads compiled Tailwind CSS & JS. Without it, pages show plain unstyled HTML. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-full flex flex-col overflow-x-hidden bg-slate-50 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-indigo-50/50 via-slate-50 to-slate-50 text-slate-800 antialiased">

    {{-- Top Navigation Bar --}}
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="h-16 flex justify-between items-center gap-3">
                <a href="/" class="flex items-center gap-2.5 group shrink-0">
                    <span class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold text-base shadow-sm shadow-indigo-600/20 group-hover:bg-indigo-700 transition">
                        S
                    </span>
                    <div class="flex items-baseline gap-2">
                        <span class="text-lg font-bold tracking-tight text-slate-900">SkillTrail</span>
                        <span class="hidden sm:inline-block text-[11px] font-medium text-slate-400">Study Log</span>
                    </div>
                </a>

                {{-- Desktop / Tablet Navigation (hidden on phones, visible on `sm:` and larger) --}}
                <nav class="hidden sm:flex items-center gap-2 md:gap-3 text-sm">
                    {{-- @auth / @else: Shows Dashboard/Logout when logged in, Login/Sign-up when guest --}}
                    @auth
                        <a href="/dashboard"
                            class="px-3 py-1.5 rounded-lg font-medium transition {{ request()->is('dashboard') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                            Dashboard
                        </a>
                        <a href="/skills"
                            class="px-3 py-1.5 rounded-lg font-medium transition {{ request()->is('skills*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                            Skill Trail
                        </a>

                        <div class="flex items-center gap-2 pl-2 ml-1 border-l border-slate-200">
                            <span class="w-7 h-7 rounded-full bg-slate-900 text-white text-xs font-semibold flex items-center justify-center uppercase">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="text-slate-700 font-medium max-w-[8rem] truncate">{{ auth()->user()->name }}</span>
                        </div>

                        {{-- Logout uses a POST form + @csrf (never an <a> link) for security --}}
                        <form method="POST" action="/logout" class="ml-1">
                            @csrf
                            <button type="submit"
                                class="px-3 py-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 font-medium transition cursor-pointer">
                                Log out
                            </button>
                        </form>
                    @else
                        <a href="/login"
                            class="px-3.5 py-2 rounded-lg font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition">
                            Log in
                        </a>
                        <a href="/register"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-xl font-semibold shadow-sm shadow-indigo-600/20 hover:bg-indigo-700 transition">
                            Get started
                        </a>
                    @endauth
                </nav>

                {{-- Mobile Hamburger Button (only visible on small screens `< sm`) --}}
                <button type="button" id="mobile-menu-btn" aria-label="Toggle navigation" aria-expanded="false"
                    onclick="const m = document.getElementById('mobile-menu'); const open = m.classList.toggle('hidden'); this.setAttribute('aria-expanded', String(!open));"
                    class="sm:hidden inline-flex items-center justify-center p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            {{-- Mobile Dropdown Menu (toggled by the hamburger button above) --}}
            <div id="mobile-menu" class="hidden sm:hidden border-t border-slate-100 py-3 space-y-1.5 text-sm">
                @auth
                    <div class="flex items-center gap-2.5 px-3 py-2 mb-1 bg-slate-50 rounded-xl">
                        <span class="w-7 h-7 rounded-full bg-slate-900 text-white text-xs font-semibold flex items-center justify-center uppercase shrink-0">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </span>
                        <span class="text-slate-800 font-semibold truncate">{{ auth()->user()->name }}</span>
                    </div>

                    <a href="/dashboard"
                        class="block px-3 py-2.5 rounded-xl font-medium transition {{ request()->is('dashboard') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50' }}">
                        Dashboard
                    </a>
                    <a href="/skills"
                        class="block px-3 py-2.5 rounded-xl font-medium transition {{ request()->is('skills*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50' }}">
                        Skill Trail
                    </a>
                    <a href="/skills/create"
                        class="block px-3 py-2.5 rounded-xl font-semibold text-indigo-600 hover:bg-indigo-50 transition">
                        + Log New Skill
                    </a>

                    <form method="POST" action="/logout" class="pt-1 border-t border-slate-100">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-3 py-2.5 rounded-xl text-rose-600 hover:bg-rose-50 font-medium transition cursor-pointer">
                            Log out
                        </button>
                    </form>
                @else
                    <a href="/login"
                        class="block px-3 py-2.5 rounded-xl font-medium text-slate-700 hover:bg-slate-50 transition">
                        Log in
                    </a>
                    <a href="/register"
                        class="block text-center bg-indigo-600 text-white px-4 py-2.5 rounded-xl font-semibold hover:bg-indigo-700 transition">
                        Get started
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-10">
        {{-- Flash Message: Shows once after redirect()->with('success', '...') and clears automatically --}}
        @if (session('success'))
            <div class="mb-6 flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-200/80 text-emerald-800 px-4 py-3 rounded-xl shadow-xs">
                <div class="flex items-center gap-2.5 text-sm font-medium min-w-0">
                    <span class="w-5 h-5 rounded-full bg-emerald-600 text-white text-xs flex items-center justify-center shrink-0">✓</span>
                    <span class="break-words">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-xs font-bold shrink-0 cursor-pointer">✕</button>
            </div>
        @endif

        {{-- Child page content lands right here --}}
        @yield('content')
    </main>

    <footer class="border-t border-slate-200/70 bg-white/60 py-5 px-4 text-center text-xs text-slate-400">
        SkillTrail · Consistent daily progress builds mastery.
    </footer>

</body>

</html>
