@extends('layouts.cabinet')
@section('title', 'Контент — календарь')

@section('content')
<div class="container-cabinet py-6 space-y-4">

    <div class="flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-display font-semibold">Контент</h1>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('cabinet.content.calendar') }}" class="btn btn-sm btn-primary">Календарь</a>
            <a href="{{ route('cabinet.content.pending') }}" class="btn btn-sm btn-secondary">На согласовании</a>
            <a href="{{ route('cabinet.content.templates') }}" class="btn btn-sm btn-secondary">Шаблоны</a>
            <a href="{{ route('cabinet.content.media') }}" class="btn btn-sm btn-secondary">Медиатека</a>
            <a href="{{ route('cabinet.content.published') }}" class="btn btn-sm btn-secondary">Опубликованное</a>
        </div>
    </div>

    <div class="card p-4">
        <div class="grid grid-cols-7 text-xs text-muted text-center mb-2">
            @foreach(['Пн','Вт','Ср','Чт','Пт','Сб','Вс'] as $d)
                <div>{{ $d }}</div>
            @endforeach
        </div>
        <div class="grid grid-cols-7 gap-1">
            @for($i = 1; $i <= 30; $i++)
                <div class="min-h-[80px] p-1 rounded-field border border-border bg-white">
                    <p class="text-xs text-muted">{{ $i }}</p>
                    @if(in_array($i, [3, 7, 12, 18, 24]))
                        <div class="mt-1 text-2xs bg-info-bg text-info rounded px-1 py-0.5">
                            {{ \App\Enums\PostStatus::Scheduled->label() }}
                        </div>
                    @endif
                </div>
            @endfor
        </div>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($posts as $p)
            <a href="{{ route('cabinet.content.show', $p['id']) }}" class="card card-hover p-4 block">
                <x-ui.badge :tone="$p['status']->tone()" class="mb-2">{{ $p['status']->label() }}</x-ui.badge>
                <p class="font-medium">{{ $p['title'] }}</p>
                <p class="text-xs text-muted mt-1">{{ \App\Support\Format::date($p['date']) }}</p>
            </a>
        @endforeach
    </div>

</div>
@endsection