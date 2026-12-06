@extends('layouts.admin')
@section('title', 'Лид: ' . $lead['name'])

@section('content')
<div class="p-6 max-w-2xl">
    <a href="{{ route('admin.leads.index') }}" class="text-sm link">← Все лиды</a>

    <div class="card p-6 mt-4 space-y-4">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-xl font-display font-semibold">{{ $lead['name'] }}</h1>
                <p class="text-sm text-muted">{{ $lead['clinic'] }} · {{ $lead['city'] }}</p>
            </div>
            <x-ui.badge :tone="$lead['status']->tone()">{{ $lead['status']->label() }}</x-ui.badge>
        </div>

        <div class="grid grid-cols-2 gap-3 text-sm">
            <div><span class="text-muted">Телефон:</span> <span class="num">{{ $lead['phone'] }}</span></div>
            <div><span class="text-muted">Менеджер:</span> {{ $lead['manager'] ?? 'не назначен' }}</div>
        </div>

        <div class="flex gap-2 pt-2 border-t border-border">
            <button class="btn btn-primary btn-sm">Конвертировать в клинику</button>
            <button class="btn btn-secondary btn-sm">Назначить менеджера</button>
            <button @click="$dispatch('open-modal-lost')" class="btn btn-ghost btn-sm text-danger">В Lost</button>
        </div>
    </div>

    <x-ui.modal name="lost" title="Причина потери">
        <x-ui.textarea name="reason" label="Почему клиент ушёл" required />
        <div class="flex justify-end gap-2 mt-4">
            <button @click="$dispatch('close-modal-lost')" class="btn btn-secondary">Отмена</button>
            <button class="btn btn-danger">Перевести в Lost</button>
        </div>
    </x-ui.modal>
</div>
@endsection