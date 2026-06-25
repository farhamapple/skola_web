@props(['type' => 'info'])

@php
$classes = match ($type) {
    'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700 [&>svg]:text-emerald-500',
    'warning' => 'border-amber-200 bg-amber-50 text-amber-700 [&>svg]:text-amber-500',
    'danger' => 'border-red-200 bg-red-50 text-red-700 [&>svg]:text-red-500',
    default => 'border-blue-200 bg-blue-50 text-blue-700 [&>svg]:text-blue-500',
};
@endphp

<div {{ $attributes->merge(['class' => 'relative rounded-lg border p-4 text-sm ' . $classes]) }} role="alert">
    {{ $slot }}
</div>
