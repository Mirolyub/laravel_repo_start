@props(['label' => '', 'variant' => 'ghost', 'size' => 'md'])

@php
    $variants = [
        'ghost'   => 'text-muted hover:text-ink hover:bg-neutral-bg',
        'primary' => 'bg-accent text-white hover:bg-accent/90',
        'danger'  => 'text-danger hover:bg-danger-bg',
    ];
    $sizes = ['sm' => 'w-9 h-9', 'md' => 'w-11 h-11', 'lg' => 'w-12 h-12'];
    $cls = "inline-flex items-center justify-center rounded-field transition-colors
            {$variants[$variant]} {$sizes[$size]}";
@endphp

<button type="button" aria-label="{{ $label }}" title="{{ $label }}"
        {{ $attributes->merge(['class' => $cls]) }}>
    {{ $slot }}
</button>