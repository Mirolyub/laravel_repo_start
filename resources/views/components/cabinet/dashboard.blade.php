@extends('layouts.cabinet')
@section('title', 'Главная')

@section('content')
<div class="container-cabinet py-6 space-y-6">

    {{-- Баннеры --}}
    <div class="grid gap-3">
        @if(($clinic['posts_remaining'] ?? 0) < 5)
            <div class="card p-4 border-l-4 border-l-warning flex items-start gap-3">
                <x-icons.info class="w-5 h-5 text-warning shrink-0" />
                <div class="flex-1">
                    <p class="font-medium">Осталось {{ $clinic['posts_remaining'] }} публикаций в этом месяце</p>
                    <p class="text-sm text-muted">Можно сменить тариф или докупить пакет.</p>
                </div>
                <a href="{{ route('cabinet.billing.index') }}" class="btn btn-secondary btn-sm">Биллинг</a>
            </div>
        @endif
    </div>

    {{-- Заголовок --}}
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-display font-semibold">{{ $clinic['name'] }}</h1>
            <p class="text-sm text-muted">{{ $clinic['city'] }} · тариф «{{ $clinic['tariff'] }}»</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('cabinet.site-edits.create') }}" class="btn btn-secondary btn-sm">Правка сайта</a>
            <a href="{{ route('cabinet.review-requests.index') }}" class="btn btn-primary btn-sm">Запросить отзыв</a>
        </div>
    </div>

    {{-- Ждёт вашего решения --}}
    @if(collect($reviews)->where('status', 'on_approval')->count() || collect($posts)->where('status', 'pending_client')->count())
        <section>
            <h2 class="text-lg font-display font-semibold mb-3">Ждёт вашего решения</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                @foreach(collect($reviews)->where('status', 'on_approval') as $r)
                    <a href="{{ route('cabinet.reviews.show', $r['id']) }}" class="card card-hover p-4 block">
                        <div class="flex items-start gap-3">
                            <x-ui.avatar :name="$r['author']" />
                            <div class="flex-1 min-w-0">
                                <p class="font-medium">{{ $r['author'] }}</p>
                                <p class="text-xs text-muted">{{ $r['platform']->label() }} · {{ \App\Support\Format::date($r['date']) }}</p>
                                <p class="text-sm mt-1 line-clamp-2">{{ $r['text'] }}</p>
                            </div>
                            <x-ui.badge :tone="$r['status']->tone()">{{ $r['status']->label() }}</x-ui.badge>
                        </div>
                    </a>
                @endforeach
                @foreach(collect($posts)->where('status', 'pending_client') as $p)
                    <a href="{{ route('cabinet.content.show', $p['id']) }}" class="card card-hover p-4 block">
                        <x-ui.badge :tone="$p['status']->tone()" class="mb-2">{{ $p['status']->label() }}</x-ui.badge>
                        <p class="font-medium">{{ $p['title'] }}</p>
                        <p class="text-xs text-muted mt-1">Публикация {{ \App\Support\Format::date($p['date']) }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Метрики --}}
    <section class="grid gap-4 grid-cols-2 lg:grid-cols-4">
        <x-ui.metric-card label="Рейтинг" :value="number_format($clinic['rating'], 1, ',', ' ')" :delta="$clinic['rating_delta_30'] * 100" />
        <x-ui.metric-card label="Отзывы за 30 дней" :value="$clinic['reviews_new']" :delta="0" />
        <x-ui.metric-card label="Публикации" value="23" hint="из 30 в плане" />
        <x-ui.metric-card label="Правки сайта" value="2" hint="в работе" />
    </section>

    {{-- График + последние отзывы --}}
    <div class="grid gap-4 lg:grid-cols-3">
        <section class="card p-5 lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-display font-semibold">Рейтинг за 30 дней</h2>
                <x-ui.dropdown label="30 дней">
                    <a href="#" class="dropdown-item">30 дней</a>
                    <a href="#" class="dropdown-item">90 дней</a>
                    <a href="#" class="dropdown-item">365 дней</a>
                </x-ui.dropdown>
            </div>
            <div class="aspect-[16/9] bg-bg rounded-field flex items-center justify-center text-muted text-sm">
                Здесь — Chart.js линия рейтинга
            </div>
        </section>

        <section class="card p-5">
            <h2 class="font-display font-semibold mb-4">Последние отзывы</h2>
            <div class="space-y-3">
                @forelse(array_slice($reviews, 0, 5) as $r)
                    <a href="{{ route('cabinet.reviews.show', $r['id']) }}" class="flex items-start gap-3 hover:bg-bg -mx-2 px-2 py-2 rounded-field">
                        <x-ui.avatar :name="$r['author']" size="sm" />
                        <div class="flex-1 min-w-0 text-sm">
                            <div class="flex items-center gap-2">
                                <p class="font-medium truncate">{{ $r['author'] }}</p>
                                <x-ui.stars :value="$r['rating']" size="sm" />
                            </div>
                            <p class="text-xs text-muted">{{ $r['platform']->short() }}</p>
                        </div>
                    </a>
                @empty
                    <x-ui.empty-state title="Пока пусто" description="Загляните позже." icon="inbox" />
                @endforelse
            </div>
        </section>
    </div>

    {{-- Публикации --}}
    <section class="card p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display font-semibold">Ближайшие публикации</h2>
            <a href="{{ route('cabinet.content.calendar') }}" class="text-sm link">Календарь</a>
        </div>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($posts as $p)
                <a href="{{ route('cabinet.content.show', $p['id']) }}" class="card card-hover p-4 block border">
                    <x-ui.badge :tone="$p['status']->tone()" class="mb-2">{{ $p['status']->label() }}</x-ui.badge>
                    <p class="text-sm font-medium line-clamp-2">{{ $p['title'] }}</p>
                    <p class="text-xs text-muted mt-2">{{ \App\Support\Format::date($p['date']) }}</p>
                </a>
            @endforeach
        </div>
    </section>

</div>
@endsection