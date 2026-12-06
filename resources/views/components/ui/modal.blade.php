@props(['name', 'title' => '', 'size' => 'md'])

@php
    $sizes = ['sm' => 'max-w-sm', 'md' => 'max-w-lg', 'lg' => 'max-w-2xl', 'xl' => 'max-w-4xl'];
@endphp

<div x-data="{ open: false }" x-on:open-modal-{{ $name }}.window="open = true"
     x-on:close-modal-{{ $name }}.window="open = false" x-show="open" x-cloak
     @keydown.escape.window="open = false" class="fixed inset-0 z-50">
    <div class="absolute inset-0 bg-ink/50" @click="open = false"></div>
    <div class="relative flex items-start justify-center min-h-screen p-4 pt-16">
        <div class="bg-surface rounded-card shadow-pop w-full {{ $sizes[$size] }} p-6">
            @if($title)
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display font-semibold text-lg">{{ $title }}</h3>
                    <button @click="open = false" class="btn-icon" aria-label="Закрыть">
                        <x-icons.x class="w-5 h-5" />
                    </button>
                </div>
            @endif
            {{ $slot }}
        </div>
    </div>
</div>