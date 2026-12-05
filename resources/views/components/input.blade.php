{{--
| REUSABLE INPUT COMPONENT (`<x-input ... />`)
|
| @props: Declares what values can be passed in from the parent page.
| `old($name, $value)`:
|   1. If form validation fails, keeps what the user just typed (`old($name)`).
|   2. Otherwise shows the saved database value (`$value`, used on Edit pages) or blank.
|   3. Passwords stay empty for security (`$type === 'password' ? '' : ...`).
| `@error($name)`: Shows the red validation error message if that field failed.
--}}
@props(['label', 'name', 'type' => 'text', 'value' => '', 'placeholder' => ''])

<div class="mb-4 sm:mb-5">
    <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700 mb-1.5">
        {{ $label }}
    </label>

    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
        placeholder="{{ $placeholder }}"
        value="{{ $type === 'password' ? '' : old($name, $value) }}"
        class="w-full bg-slate-50/70 border border-slate-200 rounded-xl px-3.5 py-2.5 text-base sm:text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition @error($name) border-rose-400 bg-rose-50/40 @enderror">

    @error($name)
        <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
    @enderror
</div>
