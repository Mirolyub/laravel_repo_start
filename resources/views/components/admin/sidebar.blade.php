<a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-4 border-b border-white/10">
    <x-icons.logo class="w-8 h-8" />
    <span class="font-display font-bold text-lg" x-show="!sidebarCollapsed">RepoHelp</span>
</a>

<nav class="flex-1 px-2 py-3 space-y-0.5 text-sm overflow-y-auto scrollbar-thin">
    @php
        $groups = [
            'Работа' => [
                ['admin.dashboard', 'Дашборд', 'bar-chart'],
                ['admin.leads.index', 'Лиды', 'users'],
                ['admin.clinics.index', 'Клиники', 'building'],
                ['admin.reviews.index', 'Инбокс репутации', 'message-circle'],
                ['admin.content.kanban', 'Контент-фабрика', 'file-text'],
                ['admin.site-edits.index', 'Правки сайта', 'edit'],
                ['admin.reports.index', 'Отчёты', 'bar-chart'],
            ],
            'Бизнес' => [
                ['admin.billing.index', 'Биллинг', 'credit-card'],
                ['admin.support.index', 'Поддержка', 'message-square'],
            ],
            'Система' => [
                ['admin.users.index', 'Пользователи', 'user'],
                ['admin.roles.index', 'Роли', 'shield'],
                ['admin.integrations.index', 'Интеграции', 'link'],
                ['admin.settings.index', 'Настройки', 'settings'],
                ['admin.audit.index', 'Аудит', 'eye'],
            ],
        ];
    @endphp
    @foreach($groups as $label => $items)
        <p class="px-3 pt-3 pb-1 text-2xs text-white/40 uppercase tracking-wide" x-show="!sidebarCollapsed">{{ $label }}</p>
        @foreach($items as [$route, $name, $icon])
            @php $active = request()->routeIs($route . '*'); @endphp
            <a href="{{ route($route) }}" title="{{ $name }}"
               class="flex items-center gap-3 px-3 py-2 rounded-field {{ $active ? 'bg-white/10' : 'hover:bg-white/5 text-white/80' }}">
                <x-dynamic-component :component="'icons.' . $icon" class="w-4 h-4 shrink-0" />
                <span x-show="!sidebarCollapsed">{{ $name }}</span>
            </a>
        @endforeach
    @endforeach
</nav>

<form method="POST" action="{{ url('/logout') }}" class="p-2 border-t border-white/10">
    @csrf
    <button class="flex items-center gap-3 px-3 py-2 rounded-field hover:bg-white/5 text-white/80 text-sm w-full">
        <x-icons.logout class="w-4 h-4" /> <span x-show="!sidebarCollapsed">Выйти</span>
    </button>
</form>