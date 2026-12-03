@extends('layouts.app')

@section('title', 'Add skill')

@section('content')
    <div class="max-w-md mx-auto bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold mb-6 text-center">Add a skill</h1>

        <form method="POST" action="/skills">
            @csrf

            <x-input label="Skill name" name="name" />

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium mb-1">Description (optional)</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <x-input label="Goal in hours (optional)" name="goal_hours" type="number" />

            <x-button>Save skill</x-button>
        </form>

        <p class="text-sm text-center mt-4">
            <a href="/skills" class="text-indigo-600 hover:underline">← Back to my skills</a>
        </p>
    </div>
@endsection
