@extends('layouts.cabinet')
@section('title', 'Отзывы')

@section('content')
<div class="container-cabinet py-6 space-y-4">

    <div class="flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-display font-semibold">Отзывы</h1>
        <span class="text-sm text-muted">{{ count($reviews) }} шт.</span>
    </div>

    {{-- Фильтры --}}
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('cabinet.reviews.index') }}"
           class="btn btn-sm {{ !$activeStatus ? 'btn-primary' : 'btn-secondary' }}">Все</a>
        @foreach(\App\Enums\ReviewStatus::cases() as $s)
            <a href="{{ route('cabinet.reviews.index', ['status' => $s->value]) }}"
               class="btn btn-sm {{ $activeStatus === $s->value ? 'btn-primary' : 'btn-secondary' }}">
                {{ $s->label() }}
            </a>
        @endforeach
    </div>

    @if($state === 'loading')
        <div class="space-y-3">
            @for($i = 0; $i < 3; $i++)
                <div class="card p-4 space-y-3">
                    <x-ui.skeleton class="h-4 w-1/3" />
                    <x-ui.skeleton class="h-3 w-full" />
                    <x-ui.skeleton class="h-3 w-2/3" />
                </div>
            @endfor
        </div>
    @elseif($state === 'error')
        <x-ui.empty-state title="Не удалось загрузить отзывы"
            description="Проверьте соединение и попробуйте снова." icon="alert-circle">
            <x-slot:action>
                <a href="{{ route('cabinet.reviews.index') }}" class="btn btn-primary">Повторить</a>
            </x-slot:action>
        </x-ui.empty-state>
    @elseif(count($reviews) === 0)
        <x-ui.empty-state title="Отзывов пока нет"
            description="Как только клиенты начнут оставлять отзывы, они появятся здесь." icon="message-circle">
            <x-slot:action>
                <a href="{{ route('cabinet.review-requests.index') }}" class="btn btn-primary">Запросить отзыв</a>
            </x-slot:action>
        </x-ui.empty-state>
    @else
        <div class="space-y-3">
            @foreach($reviews as $r)
                <a href="{{ route('cabinet.reviews.show', $r['id']) }}" class="card card-hover p-4 block">
                    <div class="flex items-start gap-3">
                        <x-ui.avatar :name="$r['author']" />
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <p class="font-medium">{{ $r['author'] }}</p>
                                <x-ui.stars :value="$r['rating']" size="sm" />
                                <x-ui.badge :tone="$r['status']->tone()">{{ $r['status']->label() }}</x-ui.badge>
                            </div>
                            <p class="text-xs text-muted mb-2">
                                {{ $r['platform']->label() }} · {{ \App\Support\Format::date($r['date']) }}
                            </p>
                            <p class="text-sm">{{ $r['text'] }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

</div>
@endsection