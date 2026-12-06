@extends('layouts.cabinet')
@section('title', 'Отчёты')

@section('content')
<div class="container-cabinet py-6 space-y-4">
    <h1 class="text-2xl font-display font-semibold">Отчёты</h1>

    <div class="card divide-y divide-border">
        @foreach($reports as $r)
            <a href="{{ route('cabinet.reports.show', $r['id']) }}" class="flex items-center gap-3 p-4 hover:bg-bg">
                <div class="flex-1">
                    <p class="font-medium">{{ $r['period'] }}</p>
                    <p class="text-xs text-muted">Рейтинг {{ number_format($r['rating'], 1, ',', ' ') }} · {{ $r['reviews'] }} отзывов · {{ $r['answers'] }} ответов</p>
                </div>
                <x-ui.badge :tone="$r['status'] === 'sent' ? 'success' : 'neutral'">
                    {{ $r['status'] === 'sent' ? 'Отправлен' : 'Черновик' }}
                </x-ui.badge>
            </a>
        @endforeach
    </div>
</div>
@endsection