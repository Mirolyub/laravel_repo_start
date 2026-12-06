@props(['value' => 0, 'max' => 5, 'size' => 'md'])

@php
    $sizes = ['sm' => 'w-3.5 h-3.5', 'md' => 'w-4 h-4', 'lg' => 'w-5 h-5'];
@endphp

<div class="inline-flex items-center gap-0.5" aria-label="Рейтинг {{ $value }} из {{ $max }}">
    @for($i = 1; $i <= $max; $i++)
        <x-icons.star class="{{ $sizes[$size] }} {{ $i <= $value ? 'text-warning' : 'text-border' }}" />
    @endfor
</div>