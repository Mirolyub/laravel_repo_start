@props(['name' => '?', 'size' => 'md', 'src' => null])

@php
    $sizes = ['sm' => 'w-8 h-8 text-xs', 'md' => 'w-10 h-10 text-sm', 'lg' => 'w-12 h-12 text-base'];
@endphp

@if($src)
    <img src="{{ $src }}" alt="{{ $name }}" class="{{ $sizes[$size] }} rounded-full object-cover" />
@else
    <span class="{{ $sizes[$size] }} rounded-full bg-accent/10 text-accent inline-flex items-center justify-center font-medium">
        {{ mb_strtoupper(mb_substr($name, 0, 2)) }}
    </span>
@endif