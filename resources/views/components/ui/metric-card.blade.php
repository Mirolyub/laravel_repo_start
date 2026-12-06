@props(['label', 'value', 'delta' => null, 'hint' => null, 'tone' => 'primary'])

<div class="card p-5">
    <p class="text-sm text-muted">{{ $label }}</p>
    <div class="mt-1.5 flex items-end gap-2">
        <p class="text-2xl font-display font-semibold text-ink num">{{ $value }}</p>
        @if($delta !== null)
            <span class="text-sm font-medium {{ $delta >= 0 ? 'text-success' : 'text-danger' }}">
                {{ $delta >= 0 ? '+' : '−' }}{{ abs($delta) }}%
            </span>
        @endif
    </div>
    @if($hint)
        <p class="mt-2 text-xs text-muted">{{ $hint }}</p>
    @endif
</div>