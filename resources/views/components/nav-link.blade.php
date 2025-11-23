@props(['href', 'activeHref' => null])

@php
    $isActive = request()->is(ltrim($href, '/')) ||
                request()->is(ltrim($href, '/') . '/*') ||
                ($activeHref && request()->routeIs($activeHref));

    $class = $isActive
        ? 'before:w-full font-medium'
        : 'hover:before:w-full hover:font-medium';
@endphp

<a
    {{ $attributes->merge(['class' =>
        $class .
        ' relative inline-block pb-1
        before:content-[\'\']
        before:absolute
        before:left-0
        before:bottom-1
        before:h-[1px]
        before:w-0
        before:bg-black/80
        before:transition-all
        before:duration-300
    ']) }}
    href="{{ $href }}"
>
    {{ $slot }}
</a>
