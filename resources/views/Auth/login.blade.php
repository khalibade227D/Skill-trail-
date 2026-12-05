{{--
| LOGIN PAGE (`resources/views/Auth/login.blade.php`)
| Submits POST /login with @csrf to LoginController::store().
--}}
@extends('layouts.app')

@section('title', 'Log in — SkillTrail')

@section('content')
    <div class="max-w-md mx-auto py-3 sm:py-6">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 shadow-xs p-5 sm:p-9">
            <div class="text-center mb-6 sm:mb-7">
                <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 font-bold text-lg flex items-center justify-center mx-auto mb-3">
                    S
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Welcome back</h1>
                <p class="text-sm text-slate-500 mt-1">Sign in to continue your skill trail</p>
            </div>

            <form method="POST" action="/login">
                @csrf
                <x-input label="Email" name="email" type="email" placeholder="you@example.com" />
                <x-input label="Password" name="password" type="password" placeholder="••••••••" />

                <x-button>Log in</x-button>
            </form>

            <p class="text-sm text-slate-500 text-center mt-6 pt-5 border-t border-slate-100">
                New here?
                <a href="/register" class="text-indigo-600 font-semibold hover:underline">Create an account</a>
            </p>
        </div>
    </div>
@endsection
