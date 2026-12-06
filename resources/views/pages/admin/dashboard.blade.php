@extends('layouts.admin')
@section('title', 'Дашборд')

@section('content')
<div class="p-6 space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-display font-semibold">Дашборд</h1>
        <div class="flex gap-2">
            @foreach(['Сегодня','7 дней','30 дней'] as $p)
                <a href="#" class="btn btn-sm {{ $loop->last ? 'btn-primary' : 'btn-secondary' }}">{{ $p }}</a>
            @endforeach
        </div>
    </div>

    <div class="grid gap-4 grid-cols-2 lg:grid-cols-4">
        <x-ui.metric-card label="Клиник" :value="count($clinics)" :delta="3.2" />
        <x-ui.metric-card label="MRR" value="184 000 ₽" :delta="5.1" />
        <x-ui.metric-card label="Лидов за 30 дней" :value="count($leads)" :delta="-2.0" />
        <x-ui.metric-card label="Churn" value="2,1%" :delta="-0.3" />
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="card p-5 lg:col-span-2">
            <h2 class="font-display font-semibold mb-3">MRR за 12 месяцев</h2>
            <div class="aspect-[16/7] bg-bg rounded-field flex items-center justify-center text-muted text-sm">Chart</div>
        </section>
        <section class="card p-5">
            <h2 class="font-display font-semibold mb-3">Требует внимания</h2>
            <ul class="space-y-2 text-sm">
                <li class="flex items-center gap-2"><x-ui.badge tone="danger">3</x-ui.badge> просроченных отзыва</li>
                <li class="flex items-center gap-2"><x-ui.badge tone="warning">2</x-ui.badge> клиники без менеджера</li>
                <li class="flex items-center gap-2"><x-ui.badge tone="warning">1</x-ui.badge> неудачный платёж</li>
                <li class="flex items-center gap-2"><x-ui.badge tone="danger">4</x-ui.badge> критичных тикета</li>
            </ul>
        </section>
    </div>

    <section class="card p-5">
        <h2 class="font-display font-semibold mb-3">Клиники</h2>
        <div class="overflow-x-auto scrollbar-thin">
            <table class="w-full text-sm">
                <thead class="text-xs uppercase text-muted bg-bg">
                    <tr>
                        <th class="text-left px-3 py-2">Клиника</th>
                        <th class="text-left px-3 py-2">Город</th>
                        <th class="text-left px-3 py-2">Тариф</th>
                        <th class="text-left px-3 py-2">Менеджер</th>
                        <th class="text-right px-3 py-2">Рейтинг</th>
                        <th class="text-right px-3 py-2">Отзывы</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @foreach($clinics as $c)
                        <tr class="hover:bg-bg">
                            <td class="px-3 py-2">
                                <a href="{{ route('admin.clinics.show', $c['id']) }}" class="link">{{ $c['name'] }}</a>
                            </td>
                            <td class="px-3 py-2">{{ $c['city'] }}</td>
                            <td class="px-3 py-2">{{ $c['tariff'] }}</td>
                            <td class="px-3 py-2">{{ $c['manager'] }}</td>
                            <td class="px-3 py-2 text-right num">{{ number_format($c['rating'], 1, ',', ' ') }}</td>
                            <td class="px-3 py-2 text-right num">{{ $c['reviews_total'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection