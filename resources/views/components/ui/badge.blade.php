@props(['tone' => 'neutral', 'dot' => false])

@php
    $cls = match($tone) {
        'success' => 'bg-success-bg text-success',
        'warning' => 'bg-warning-bg text-warning',
        'danger'  => 'bg-danger-bg text-danger',
        'info'    => 'bg-info-bg text-info',
        'accent'  => 'bg-accent/10 text-accent',
        default   => 'bg-neutral-bg text-neutral',
    };
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium {{ $cls }}">
    @if($dot)<span class="w-1.5 h-1.5 rounded-full bg-current"></span>@endif
    {{ $slot }}
</span>