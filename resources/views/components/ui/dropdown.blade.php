@props(['label' => 'Действия'])

<div x-data="dropdown" class="relative inline-block">
    <button @click="toggle()" class="btn btn-secondary btn-sm">
        {{ $label }} <x-icons.chevron-down class="w-4 h-4" />
    </button>
    <div x-show="open" x-cloak @click.outside="close()" class="dropdown-menu">
        {{ $slot }}
    </div>
</div>