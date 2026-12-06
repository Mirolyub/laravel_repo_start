<a href="{{ route('cabinet.dashboard') }}" class="flex items-center gap-3 px-4 py-4 border-b border-white/10">
    <x-icons.logo class="w-8 h-8" />
    <span class="font-display font-bold text-lg">RepoHelp</span>
</a>

<nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto scrollbar-thin">
    @php
        $items = [
            ['cabinet.dashboard', 'Главная', 'home'],
            ['cabinet.reviews.index', 'Отзывы', 'message-circle'],
            ['cabinet.content.calendar', 'Контент', 'calendar'],
            ['cabinet.reports.index', 'Отчёты', 'bar-chart'],
            ['cabinet.site-edits.index', 'Правки сайта', 'file-text'],
            ['cabinet.review-requests.index', 'Запросы отзывов', 'qr'],
            ['cabinet.billing.index', 'Биллинг', 'credit-card'],
            ['cabinet.team.index', 'Команда', 'users'],
            ['cabinet.integrations.index', 'Интеграции', 'link'],
            ['cabinet.support.index', 'Поддержка', 'message-square'],
            ['cabinet.notifications.index', 'Уведомления', 'bell'],
            ['cabinet.profile.index', 'Профиль', 'user'],
        ];
    @endphp
    @foreach($items as [$route, $label, $icon])
        @php $active = request()->routeIs($route . '*'); @endphp
        <a href="{{ route($route) }}"
           class="flex items-center gap-3 px-3 py-2 rounded-field {{ $active ? 'bg-white/10 font-medium' : 'hover:bg-white/5 text-white/80' }}">
            <x-dynamic-component :component="'icons.' . $icon" class="w-4 h-4 shrink-0" />
            <span>{{ $label }}</span>
        </a>
    @endforeach
</nav>

<form method="POST" action="{{ url('/logout') }}" class="p-3 border-t border-white/10">
    @csrf
    <button class="flex items-center gap-3 px-3 py-2 rounded-field hover:bg-white/5 text-white/80 text-sm w-full">
        <x-icons.logout class="w-4 h-4" /> Выйти
    </button>
</form>