@props(['name', 'label' => null, 'rows' => 4, 'error' => null, 'maxlength' => null])

@php $id = 'field-' . $name; @endphp

<div class="space-y-1.5" x-data="{ len: 0 }">
    @if($label)
        <label for="{{ $id }}" class="block text-sm font-medium text-ink">{{ $label }}</label>
    @endif
    <textarea name="{{ $name }}" id="{{ $id }}" rows="{{ $rows }}"
              @if($maxlength) maxlength="{{ $maxlength }}" x-on:input="len = $event.target.value.length" @endif
              {{ $attributes->merge(['class' => 'form-textarea' . ($error ? ' form-input-error' : '')]) }}>
        {{ old($name) }}{{ $slot }}
    </textarea>
    <div class="flex justify-between text-xs text-muted">
        @if($error)
            <span class="text-danger">{{ $error }}</span>
        @else
            <span></span>
        @endif
        @if($maxlength)<span class="num" x-text="`${len}/${!!{{ $maxlength }}} ? {{ $maxlength }} : 0`"></span>@endif
    </div>
</div>