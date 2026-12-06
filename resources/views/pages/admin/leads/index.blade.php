@extends('layouts.admin')
@section('title', 'Лиды')

@section('content')
<div class="p-6 space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-display font-semibold">Лиды</h1>
        <div class="flex gap-2">
            <a href="#" class="btn btn-sm btn-primary">Канбан</a>
            <a href="#" class="btn btn-sm btn-secondary">Таблица</a>
            <button class="btn btn-sm btn-primary">+ Лид</button>
        </div>
    </div>

    <div x-data="kanban({ columns: {{ Js::from($columns) }} })"
         class="grid gap-3 overflow-x-auto scrollbar-thin"
         style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));">
        @foreach($columns as $status => $col)
            <div class="bg-bg rounded-card border border-border p-3 min-w-[240px]">
                <div class="flex items-center justify-between mb-2">
                    <p class="font-medium text-sm">{{ $col['label'] }}</p>
                    <span class="text-xs text-muted">{{ count($col['items']) }}</span>
                </div>
                <div data-kanban-col="{{ $status }}" class="space-y-2 min-h-[40px]">
                    @foreach($col['items'] as $lead)
                        <a href="{{ route('admin.leads.show', $lead['id']) }}"
                           data-id="{{ $lead['id'] }}"
                           class="card p-3 block text-sm cursor-move hover:border-accent">
                            <p class="font-medium">{{ $lead['name'] }}</p>
                            <p class="text-xs text-muted">{{ $lead['clinic'] }}</p>
                            <p class="text-xs text-muted mt-1">{{ $lead['city'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection