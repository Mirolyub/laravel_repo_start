@extends('layouts.admin')
@section('title', 'Клиники')

@section('content')
<div class="p-6 space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-display font-semibold">Клиники</h1>
        <button class="btn btn-primary btn-sm">+ Создать клинику</button>
    </div>

    <div class="card p-3 flex flex-wrap gap-2">
        <input type="search" placeholder="Поиск по названию" class="form-input w-64">
        <select class="form-select w-40"><option>Все статусы</option></select>
        <select class="form-select w-40"><option>Все тарифы</option></select>
        <select class="form-select w-40"><option>Все города</option></select>
        <button class="btn btn-secondary btn-sm">CSV</button>
    </div>

    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-bg text-xs uppercase text-muted">
                <tr>
                    <th class="text-left px-3 py-2">Название</th>
                    <th class="text-left px-3 py-2">Город</th>
                    <th class="text-left px-3 py-2">Специализация</th>
                    <th class="text-left px-3 py-2">Тариф</th>
                    <th class="text-left px-3 py-2">Менеджер</th>
                    <th class="text-right px-3 py-2">Рейтинг</th>
                    <th class="text-right px-3 py-2">Отзывы</th>
                    <th></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($clinics as $c)
                    <tr class="hover:bg-bg">
                        <td class="px-3 py-2"><a href="{{ route('admin.clinics.show', $c['id']) }}" class="link">{{ $c['name'] }}</a></td>
                        <td class="px-3 py-2">{{ $c['city'] }}</td>
                        <td class="px-3 py-2">{{ $c['specialization'] }}</td>
                        <td class="px-3 py-2">{{ $c['tariff'] }}</td>
                        <td class="px-3 py-2">{{ $c['manager'] }}</td>
                        <td class="px-3 py-2 text-right num">{{ number_format($c['rating'], 1, ',', ' ') }}</td>
                        <td class="px-3 py-2 text-right num">{{ $c['reviews_total'] }}</td>
                        <td class="px-3 py-2 text-right">
                            <x-ui.icon-button label="Открыть"><x-icons.arrow-right class="w-4 h-4" /></x-ui.icon-button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection