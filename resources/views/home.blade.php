@extends('layouts.app')
{{-- "Put me inside the frame in layouts/app.blade.php." The dot means "inside the folder." --}}

@section('title', 'Home')
{{-- "Put me inside the frame in layouts/app.blade.php." The dot means "inside the folder." --}}

@section('content')
{{-- @section / @endsection: Defines the content for a named area of the layout. --}}
{{-- Everything between these two lines goes into the @yield('content') slot. --}}
    <div class="bg-white rounded-xl shadow p-8 text-center">
        <h1 class="text-3xl font-bold mb-4">Track what you learn</h1>
        <p class="text-gray-600 mb-6">Log your study time, set goals and watch your skills grow.</p>
        <a href="/register" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
            Get started
        </a>
    </div>
@endsection