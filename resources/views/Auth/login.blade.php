@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <div class="max-w-md mx-auto bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold mb-6 text-center">Welcome back</h1>

        <form method="POST" action="/login">
            @csrf
            <x-input label="Email" name="email" type="email" />
            <x-input label="Password" name="password" type="password" />

            <x-button>Log in</x-button>
        </form>

        <p class="text-sm text-center mt-4">
            New here?
            <a href="/register" class="text-indigo-600 hover:underline">Create an account</a>
        </p>
    </div>
@endsection