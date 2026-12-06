@props([
    'variant' => 'primary',
    'size'    => 'md',
    'type'    => 'button',
    'href'    => null,
    'icon'    => null,
    'loading' => false,
    'disabled'=> false,
])

@php
    $variants = [
        'primary'   => 'bg-accent text-white hover:bg-accent/90 focus-visible:ring-accent',
        'secondary' => 'bg-surface text-ink border border-border hover:bg-bg focus-visible:ring-accent',
        'ghost'     => 'bg-transparent text-ink hover:bg-neutral-bg focus-visible:ring-accent',
        'danger'    => 'bg-danger text-white hover:bg-danger/90 focus-visible:ring-danger',
    ];
    $sizes = [
        'sm' => 'h-9 px-3 text-sm gap-1.5',
        'md' => 'h-11 px-4 text-sm gap-2',
        'lg' => 'h-12 px-5 text-base gap-2',
    ];
    $cls = "inline-flex items-center justify-center rounded-field font-medium transition-colors
            focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2
            disabled:opacity-50 disabled:cursor-not-allowed
            {$variants[$variant]} {$sizes[$size]}";
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $cls]) }}>
        @if($icon)<x-dynamic-component :component="'icons.' . $icon" class="w-4 h-4" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @if($disabled || $loading) disabled @endif
            {{ $attributes->merge(['class' => $cls]) }}>
        @if($loading)
            <x-icons.spinner class="w-4 h-4 animate-spin" />
        @elseif($icon)
            <x-dynamic-component :component="'icons.' . $icon" class="w-4 h-4" />
        @endif
        {{ $slot }}
    </button>
@endif