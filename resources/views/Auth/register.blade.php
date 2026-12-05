{{--
| REGISTER PAGE (`resources/views/Auth/register.blade.php`)
| Submits POST /register with @csrf to RegisterController::store().
| `password_confirmation` name is required by Laravel's `confirmed` validation rule.
--}}
@extends('layouts.app')

@section('title', 'Sign up — SkillTrail')

@section('content')
    <div class="max-w-md mx-auto py-3 sm:py-6">
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 shadow-xs p-5 sm:p-9">
            <div class="text-center mb-6 sm:mb-7">
                <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 font-bold text-lg flex items-center justify-center mx-auto mb-3">
                    S
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Create your account</h1>
                <p class="text-sm text-slate-500 mt-1">Start tracking your daily progress today</p>
            </div>

            <form method="POST" action="/register">
                @csrf

                <x-input label="Name" name="name" placeholder="Your full name" />
                <x-input label="Email" name="email" type="email" placeholder="you@example.com" />
                <x-input label="Password" name="password" type="password" placeholder="At least 8 characters" />
                <x-input label="Confirm password" name="password_confirmation" type="password" placeholder="Repeat password" />

                <x-button>Sign up</x-button>
            </form>

            <p class="text-sm text-slate-500 text-center mt-6 pt-5 border-t border-slate-100">
                Already have an account?
                <a href="/login" class="text-indigo-600 font-semibold hover:underline">Log in</a>
            </p>
        </div>
    </div>
@endsection
