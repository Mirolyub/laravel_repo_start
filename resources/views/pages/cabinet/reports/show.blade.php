@extends('layouts.cabinet')
@section('title', 'Отчёт за ' . $report['period'])

@section('content')
<div class="container-cabinet py-6 space-y-4 max-w-3xl">
    <a href="{{ route('cabinet.reports.index') }}" class="text-sm link">← Все отчёты</a>

    <div class="card p-6 space-y-4">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-xl font-display font-semibold">{{ $report['period'] }}</h1>
                <p class="text-sm text-muted">{{ \App\Support\Format::date($report['date']) }}</p>
            </div>
            <div class="flex gap-2">
                <a href="#" class="btn btn-secondary btn-sm">Скачать PDF</a>
                <a href="#" class="btn btn-secondary btn-sm">Email</a>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <x-ui.metric-card label="Рейтинг" :value="number_format($report['rating'], 1, ',', ' ')" />
            <x-ui.metric-card label="Отзывов" :value="$report['reviews']" />
            <x-ui.metric-card label="Отвечено" :value="$report['answers']" />
            <x-ui.metric-card label="Ответов %" :value="round($report['answers'] / $report['reviews'] * 100) . '%'" />
        </div>

        <div class="aspect-[16/9] bg-bg rounded-field flex items-center justify-center text-muted text-sm">
            График рейтинга за 8 недель
        </div>

        <div class="text-sm space-y-2">
            <p><span class="font-medium">Что сделали:</span> ответили на {{ $report['answers'] }} из {{ $report['reviews'] }} отзывов, опубликовали 4 поста.</p>
            <p><span class="font-medium">План:</span> усилить работу с негативом на 2ГИС, добавить 2 новых формата публикаций.</p>
        </div>
    </div>
</div>
@endsection