@props(['skill'])

<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-lg font-bold text-indigo-600">{{ $skill->name }}</h2>

    @if ($skill->description)
        <p class="text-gray-600 mt-2">{{ $skill->description }}</p>
    @endif

    @if ($skill->goal_hours)
        <p class="text-sm text-gray-500 mt-4">🎯 Goal: {{ $skill->goal_hours }} hours</p>
    @endif
</div>
