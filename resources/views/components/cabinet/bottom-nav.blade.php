<nav class="lg:hidden fixed bottom-0 left-0 right-0 z-30 bg-white border-t border-border safe-bottom">
    <div class="grid grid-cols-5 text-xs">
        @php
            $items = [
                ['cabinet.dashboard', 'Главная', 'home'],
                ['cabinet.reviews.index', 'Отзывы', 'message-circle'],
                ['cabinet.content.calendar', 'Контент', 'calendar'],
                ['cabinet.reports.index', 'Отчёты', 'bar-chart'],
                ['cabinet.profile.index', 'Ещё', 'menu'],
            ];
        @endphp
        @foreach($items as [$route, $label, $icon])
            @php $active = request()->routeIs($route . '*'); @endphp
            <a href="{{ route($route) }}"
               class="flex flex-col items-center justify-center gap-1 py-2 {{ $active ? 'text-accent' : 'text-muted' }}">
                <x-dynamic-component :component="'icons.' . $icon" class="w-5 h-5" />
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </div>
</nav>