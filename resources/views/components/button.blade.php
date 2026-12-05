{{--
| REUSABLE BUTTON COMPONENT (`<x-button>Save</x-button>`)
| `{{ $slot }}`: Whatever text is placed between <x-button> and </x-button>.
| `$attributes->merge(...)`: Lets extra classes be added without breaking the default style.
--}}
<button type="submit"
    {{ $attributes->merge(['class' => 'w-full bg-indigo-600 text-white py-2.5 px-4 rounded-xl text-sm font-semibold shadow-sm shadow-indigo-600/20 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition cursor-pointer']) }}>
    {{ $slot }}
</button>
