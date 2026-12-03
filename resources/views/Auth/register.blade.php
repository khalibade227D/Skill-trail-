@extends('layouts.app')

@section('title', 'Sign up')

@section('content')
    <div class="max-w-md mx-auto bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold mb-6 text-center">Create your account</h1>

        <form method="POST" action="/register">
            @csrf

            <x-input label="Name" name="name" />
            <x-input label="Email" name="email" type="email" />
            <x-input label="Password" name="password" type="password" />
            <x-input label="Confirm password" name="password_confirmation" type="password" />

            <x-button>Sign up</x-button>
        </form>

        <p class="text-sm text-center mt-4">
            Already have an account?
            <a href="/login" class="text-indigo-600 hover:underline">Log in</a>
        </p>
    </div>
@endsection