@props(['active', 'icon'])

@php
$classes = ($active ?? false)
    ? 'flex items-center p-3 rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-900/20 transition-all duration-200 ease-in-out font-semibold'
    : 'flex items-center p-3 rounded-xl text-gray-400 hover:bg-gray-800 hover:text-white transition-all duration-200 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <i class="fa {{ $icon }} w-5 text-center text-sm"></i>
    @endif
    <span class="{{ $icon ? 'ml-3' : '' }} text-sm">{{ $slot }}</span>
</a>