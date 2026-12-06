@props([
    'name', 'label' => null, 'type' => 'text', 'placeholder' => '',
    'value' => '', 'error' => null, 'hint' => null, 'required' => false,
    'icon' => null,
])

@php $id = $attributes->get('id') ?? 'field-' . $name; @endphp

<div class="space-y-1.5">
    @if($label)
        <label for="{{ $id }}" class="block text-sm font-medium text-ink">
            {{ $label }}
            @if($required)<span class="text-danger" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <div class="relative">
        @if($icon)
            <x-dynamic-component :component="'icons.' . $icon"
                class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted pointer-events-none" />
        @endif
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $id }}"
            value="{{ old($name, $value) }}"
            @if($placeholder) placeholder="{{ $placeholder }}" @endif
            @if($required) required @endif
            @if($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
            @if($hint && !$error) aria-describedby="{{ $id }}-hint" @endif
            {{ $attributes->merge(['class' => 'form-input' . ($icon ? ' pl-9' : '') . ($error ? ' form-input-error' : '')]) }}
        />
    </div>

    @if($error)
        <p id="{{ $id }}-error" class="text-sm text-danger">{{ $error }}</p>
    @elseif($hint)
        <p id="{{ $id }}-hint" class="text-sm text-muted">{{ $hint }}</p>
    @endif
</div>