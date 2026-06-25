@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-foreground bg-accent py-2 ps-3 pe-4 text-start text-base font-medium text-accent-foreground transition-colors'
            : 'block w-full border-l-4 border-transparent py-2 ps-3 pe-4 text-start text-base font-medium text-muted-foreground transition-colors hover:border-border hover:bg-accent hover:text-accent-foreground';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
