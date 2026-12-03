@extends('layouts.app')

@section('title', 'My Skills')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">My Skills</h1>
        <a href="/skills/create" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add skill
        </a>
    </div>

    @forelse ($skills as $skill)
        @if ($loop->first)
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @endif

        <x-skill-card :skill="$skill" />

        @if ($loop->last)
            </div>
        @endif
    @empty
        <div class="bg-white rounded-xl shadow p-8 text-center text-gray-500">
            You haven't added any skills yet. Click <strong>+ Add skill</strong> to start.
        </div>
    @endforelse
@endsection
