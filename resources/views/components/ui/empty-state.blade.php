@props(['title', 'description' => null, 'icon' => 'inbox', 'action' => null])

<div class="card p-10 text-center">
    <x-dynamic-component :component="'icons.' . $icon" class="w-12 h-12 mx-auto text-muted mb-4" />
    <h3 class="font-display font-semibold text-lg mb-1">{{ $title }}</h3>
    @if($description)
        <p class="text-sm text-muted mb-4 max-w-sm mx-auto">{{ $description }}</p>
    @endif
    @if($action){{ $action }}@endif
</div>