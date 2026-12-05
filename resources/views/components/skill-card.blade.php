{{--
| REUSABLE SKILL CARD COMPONENT (`<x-skill-card :skill="$skill" :dayNumber="$dayNumber" />`)
|
| Displays one skill entry on the progressive trail:
|   - Day badge (Day 1, Day 2...) + exact date learned + relative time ("2 days ago")
|   - Skill title, optional study notes, and optional goal hours badge
|   - Edit link (GET /skills/{id}/edit) and Delete button (DELETE /skills/{id})
--}}
@props(['skill', 'dayNumber' => null])

<div class="group relative bg-white rounded-xl sm:rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-xs hover:shadow-md hover:border-indigo-200 transition-all duration-200">
    {{-- Top Meta Row: Progressive Day Badge + Exact Date Learned --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
            @if ($dayNumber)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/70">
                    Day {{ $dayNumber }}
                </span>
            @endif

            {{-- `->format('D, M j, Y')` turns the timestamp into readable text like "Fri, Dec 4, 2026" --}}
            <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 bg-slate-100/80 px-2.5 py-0.5 rounded-full">
                <span>📅</span>
                <span>{{ $skill->created_at?->format('D, M j, Y') }}</span>
            </span>

            <span class="text-[11px] text-slate-400">
                {{ $skill->created_at?->diffForHumans() }}
            </span>
        </div>

        @if ($skill->goal_hours)
            <span class="inline-flex items-center gap-1 self-start sm:self-auto text-xs font-semibold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg shrink-0">
                <span>🎯</span>
                <span>{{ $skill->goal_hours }} {{ Str::plural('hr', $skill->goal_hours) }} goal</span>
            </span>
        @endif
    </div>

    {{-- Skill Title & Study Notes --}}
    <h2 class="text-base sm:text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition break-words">
        {{ $skill->name }}
    </h2>

    @if ($skill->description)
        <p class="text-sm text-slate-600 mt-1.5 leading-relaxed whitespace-pre-line break-words">{{ $skill->description }}</p>
    @endif

    {{-- Bottom Action Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-2 mt-4 pt-3 border-t border-slate-100 text-xs">
        <span class="text-slate-400 font-medium">
            Logged at {{ $skill->created_at?->format('g:i A') }}
        </span>

        <div class="flex items-center gap-1.5 sm:gap-2">
            {{-- Edit uses a normal GET link to open the pre-filled edit form --}}
            <a href="/skills/{{ $skill->id }}/edit"
                class="px-3 py-1.5 rounded-lg font-semibold text-slate-600 hover:text-indigo-700 hover:bg-indigo-50 transition">
                Edit
            </a>

            {{-- Delete MUST use a POST form + @csrf + @method('DELETE') so links can't accidentally wipe data --}}
            <form method="POST" action="/skills/{{ $skill->id }}"
                onsubmit="return confirm('Delete this skill from your trail?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-3 py-1.5 rounded-lg font-semibold text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>
