@extends('layouts.admin')
@section('title', 'Инбокс репутации')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-[260px_320px_1fr] h-[calc(100vh-56px)]">

    {{-- Фильтры --}}
    <aside class="border-r border-border p-4 space-y-4 overflow-y-auto scrollbar-thin hidden lg:block">
        <div>
            <p class="text-xs text-muted mb-1">Быстрые</p>
            <div class="flex flex-wrap gap-1">
                @foreach(['Просрочено','Мои','Без ответа','Ждут клиента'] as $q)
                    <button class="btn btn-sm btn-secondary">{{ $q }}</button>
                @endforeach
            </div>
        </div>
        <div>
            <p class="text-xs text-muted mb-1">Клиника</p>
            <select class="form-select">
                <option>Все</option>
                @foreach($clinics as $c)
                    <option>{{ $c['name'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <p class="text-xs text-muted mb-1">Оценка</p>
            <select class="form-select">
                <option>Любая</option><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option>
            </select>
        </div>
        <div>
            <p class="text-xs text-muted mb-1">Статус</p>
            <select class="form-select">
                <option>Любой</option>
                @foreach(\App\Enums\ReviewStatus::cases() as $s)
                    <option>{{ $s->label() }}</option>
                @endforeach
            </select>
        </div>
    </aside>

    {{-- Список --}}
    <div class="border-r border-border overflow-y-auto scrollbar-thin">
        @foreach($reviews as $i => $r)
            <a href="{{ route('admin.reviews.show', $r['id']) }}"
               class="block p-4 border-b border-border hover:bg-bg {{ $i === 0 ? 'bg-bg' : '' }}">
                <div class="flex items-start gap-2 mb-1">
                    <p class="font-medium text-sm">{{ $r['author'] }}</p>
                    <x-ui.stars :value="$r['rating']" size="sm" />
                </div>
                <p class="text-xs text-muted mb-1">{{ $r['platform']->short() }} · {{ \App\Support\Format::date($r['date'], false) }}</p>
                <p class="text-xs line-clamp-2">{{ $r['text'] }}</p>
                <div class="mt-2">
                    <x-ui.badge :tone="$r['status']->tone()">{{ $r['status']->label() }}</x-ui.badge>
                </div>
            </a>
        @endforeach
    </div>

    {{-- Детали --}}
    <div class="overflow-y-auto scrollbar-thin">
        @php $current = $reviews[0] ?? null; @endphp
        @if($current)
            <div class="p-6 space-y-4">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-xl font-display font-semibold">{{ $current['author'] }}</h2>
                        <p class="text-sm text-muted">{{ $current['platform']->label() }}</p>
                    </div>
                    <x-ui.badge :tone="$current['status']->tone()">{{ $current['status']->label() }}</x-ui.badge>
                </div>

                <div class="card p-4">
                    <x-ui.stars :value="$current['rating']" />
                    <p class="mt-2 text-sm">{{ $current['text'] }}</p>
                    <p class="mt-2 text-xs text-muted">SLA: {{ \App\Support\Format::datetime($current['sla_deadline']) }}</p>
                </div>

                <div class="card p-4 space-y-3" x-data="reviewEditor({
                    limit: 2000,
                    template: 'Здравствуйте, {{ $current['author'] }}! Спасибо за отзыв.'
                })">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-muted">Ответ</span>
                        <span class="num" :class="overLimit && 'text-danger'" x-text="`${length} / ${limit}`"></span>
                    </div>
                    <textarea x-model="text" rows="6" class="form-textarea"></textarea>
                    <div class="flex flex-wrap gap-2">
                        <button @click="$dispatch('toast',{message:'Ответ отправлен на согласование (демо)',type:'success'})" class="btn btn-primary btn-sm">На согласование</button>
                        <button @click="$dispatch('toast',{message:'Черновик сохранён (демо)',type:'success'})" class="btn btn-secondary btn-sm">Сохранить</button>
                        <button @click="save()" class="btn btn-ghost btn-sm">Черновик</button>
                        <button class="btn btn-ghost btn-sm">Шаблон</button>
                        <button class="btn btn-ghost btn-sm">AI-черновик</button>
                    </div>
                </div>

                <div class="card p-4">
                    <p class="text-xs text-muted mb-2">AI-действия</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['Короче','Длиннее','Дружелюбнее','Официальнее','С призывом'] as $a)
                            <button class="btn btn-sm btn-secondary">{{ $a }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection