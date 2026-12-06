@if(config('repohelp.demo_mode', true))
<div x-data="roleSwitcher({
        enabled: true,
        current: '{{ auth()->user()->getRoleNames()->first() ?? '' }}',
        roles: {{ Js::from(\App\Enums\Role::clientValues()) }}
    })" class="fixed bottom-4 right-4 z-40">
    <button @click="open = !open"
            class="bg-primary text-white rounded-full px-3 py-2 text-xs shadow-pop flex items-center gap-1.5">
        <span class="w-2 h-2 rounded-full bg-success animate-pulse"></span>
        Демо: роль
    </button>
    <div x-show="open" x-cloak @click.away="open = false" class="absolute bottom-12 right-0 card p-2 w-56">
        @foreach(\App\Enums\Role::cases() as $role)
            <button @click="switchTo('{{ $role->value }}')"
                    class="w-full text-left px-2 py-1.5 rounded-field text-xs hover:bg-bg">
                {{ $role->label() }}
            </button>
        @endforeach
    </div>
</div>
@endif