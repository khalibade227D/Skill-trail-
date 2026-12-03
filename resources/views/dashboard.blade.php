@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold">Welcome, {{ auth()->user()->name }}! 🎉</h1>
        <p class="text-gray-600 mt-2">Your account was created. Soon you'll see your skills here.</p>
    </div>
@endsection
