@extends('layouts.admin')
@section('title', $clinic['name'])

@section('content')
<div class="p-6 space-y-4">
    <a href="{{ route('admin.clinics.index') }}" class="text-sm link">← Клиники</a>

    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-display font-semibold">{{ $clinic['name'] }}</h1>
            <p class="text-sm text-muted">{{ $clinic['city'] }} · {{ $clinic['specialization'] }}</p>
        </div>
        <button class="btn btn-secondary btn-sm">Войти как клиент</button>
    </div>

    {{-- Табы --}}
    <div x-data="tabs('overview')" class="card">
        <div class="border-b border-border flex overflow-x-auto scrollbar-thin">
            @foreach([
                'overview'=>'Обзор','profile'=>'Профиль','users'=>'Пользователи',
                'integrations'=>'Интеграции','sources'=>'Источники','tariff'=>'Тариф',
                'billing'=>'Биллинг','reports'=>'Отчёты','notes'=>'Заметки','audit'=>'Аудит',
            ] as $key => $label)
                <button @click="set('{{ $key }}')"
                        :class="is('{{ $key }}') ? 'border-b-2 border-accent text-accent' : 'text-muted'"
                        class="px-4 py-3 text-sm font-medium whitespace-nowrap">
                    {{ $label }}
                </button>
            @endforeach
        </div>
        <div class="p-6">
            <div x-show="is('overview')">
                <div class="grid gap-4 sm:grid-cols-3">
                    <x-ui.metric-card label="Рейтинг" :value="number_format($clinic['rating'], 1, ',', ' ')" />
                    <x-ui.metric-card label="Отзывы" :value="$clinic['reviews_total']" />
                    <x-ui.metric-card label="Новые" :value="$clinic['reviews_new']" />
                </div>
            </div>
            <div x-show="is('profile')"><p class="text-muted">Здесь — редактирование профиля клиники.</p></div>
            <div x-show="is('users')"><p class="text-muted">Пользователи и приглашения.</p></div>
            <div x-show="!['overview','profile','users'].includes(current)">
                <p class="text-muted">Раздел «<span x-text="current"></span>» — по шаблону.</p>
            </div>
        </div>
    </div>
</div>
@endsection