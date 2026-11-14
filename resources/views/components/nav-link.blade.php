@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center text-sm font-medium text-brand-green border-b-2 border-brand-green pb-1 focus:outline-none transition-colors duration-150 ease-in-out'
            : 'inline-flex items-center text-sm font-medium text-gray-600 border-b-2 border-transparent pb-1 hover:text-brand-green focus:outline-none focus:text-brand-green transition-colors duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>