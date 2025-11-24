@props(['active'])

@php
    $classes = ($active ?? false)
                ? 'block w-full pl-3 pr-4 py-2 border-l-4 border-white text-left text-base font-medium text-white bg-blue-700 focus:outline-none focus:text-white focus:bg-blue-800 focus:border-blue-100 transition duration-150 ease-in-out'
                : 'block w-full pl-3 pr-4 py-2 border-l-4 border-transparent text-left text-base font-medium text-blue-100 hover:text-white hover:bg-blue-700 hover:border-blue-100 focus:outline-none focus:text-white focus:bg-blue-700 focus:border-blue-100 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
