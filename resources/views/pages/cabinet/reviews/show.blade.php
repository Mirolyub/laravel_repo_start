@extends('layouts.cabinet')
@section('title', 'Отзыв от ' . $review['author'])

@section('content')
<div class="container-cabinet py-6 max-w-3xl space-y-4">

    <a href="{{ route('cabinet.reviews.index') }}" class="text-sm link">← Все отзывы</a>

    <article class="card p-5">
        <div class="flex items-start gap-3 mb-3">
            <x-ui.avatar :name="$review['author']" size="lg" />
            <div class="flex-1">
                <p class="font-medium">{{ $review['author'] }}</p>
                <p class="text-xs text-muted">{{ $review['platform']->label() }} · {{ \App\Support\Format::datetime($review['date']) }}</p>
                <x-ui.stars :value="$review['rating']" class="mt-1" />
            </div>
            <x-ui.badge :tone="$review['status']->tone()">{{ $review['status']->label() }}</x-ui.badge>
        </div>
        <p class="text-base whitespace-pre-line">{{ $review['text'] }}</p>
        <div class="mt-3 pt-3 border-t border-border text-xs text-muted">
            SLA: до {{ \App\Support\Format::datetime($review['sla_deadline']) }}
        </div>
    </article>

    @if($review['proposed_reply'])
        <form method="POST" action="{{ route('cabinet.reviews.approve', $review['id']) }}" class="card p-5 space-y-3">
            @csrf
            <h2 class="font-display font-semibold">Предложенный ответ</h2>
            <textarea name="reply" rows="5" class="form-textarea">{{ $review['proposed_reply'] }}</textarea>
            <div class="flex flex-wrap gap-2">
                <button class="btn btn-primary">Согласовать</button>
                <button type="button" class="btn btn-secondary">Согласовать с правкой</button>
                <button type="button" class="btn btn-ghost text-danger"
                        @click="$dispatch('open-modal-reject')">Отклонить</button>
            </div>
        </form>

        <x-ui.modal name="reject" title="Отклонить ответ">
            <form method="POST" action="{{ route('cabinet.reviews.reject', $review['id']) }}" class="space-y-3">
                @csrf
                <x-ui.textarea name="reason" label="Причина" required />
                <div class="flex justify-end gap-2">
                    <button type="button" @click="$dispatch('close-modal-reject')" class="btn btn-secondary">Отмена</button>
                    <button type="submit" class="btn btn-danger">Отклонить</button>
                </div>
            </form>
        </x-ui.modal>
    @endif

</div>
@endsection