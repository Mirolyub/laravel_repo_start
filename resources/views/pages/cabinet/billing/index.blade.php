@extends('layouts.cabinet')
@section('title', 'Биллинг')

@section('content')
<div class="container-cabinet py-6 space-y-4">
    <h1 class="text-2xl font-display font-semibold">Биллинг</h1>

    <div class="grid gap-4 md:grid-cols-3">
        <div class="card p-5 md:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-muted">Текущий тариф</p>
                    <p class="text-xl font-display font-semibold">Под ключ</p>
                    <p class="text-sm text-muted">12 000 ₽/мес · до 30 постов</p>
                </div>
                <button @click="$dispatch('open-modal-change-plan')" class="btn btn-primary btn-sm">Сменить тариф</button>
            </div>
            <div class="space-y-3">
                <div>
                    <div class="flex justify-between text-xs mb-1"><span>Публикации</span><span>23 из 30</span></div>
                    <div class="h-2 bg-neutral-bg rounded-full"><div class="h-2 bg-accent rounded-full" style="width:77%"></div></div>
                </div>
                <div>
                    <div class="flex justify-between text-xs mb-1"><span>Правки сайта</span><span>2 из 5</span></div>
                    <div class="h-2 bg-neutral-bg rounded-full"><div class="h-2 bg-accent rounded-full" style="width:40%"></div></div>
                </div>
            </div>
        </div>

        <div class="card p-5">
            <p class="text-sm text-muted mb-1">К оплате</p>
            <p class="text-2xl font-display font-semibold num">7 000 ₽</p>
            <p class="text-xs text-muted mt-1">до 21 ноября 2026</p>
            <button class="btn btn-primary w-full mt-4">Оплатить</button>
        </div>
    </div>

    <section class="card overflow-hidden">
        <div class="p-4 border-b border-border flex items-center justify-between">
            <h2 class="font-display font-semibold">Счета</h2>
        </div>
        <div class="divide-y divide-border">
            @foreach($invoices as $inv)
                <div class="p-4 flex items-center gap-3">
                    <div class="flex-1">
                        <p class="font-medium">{{ $inv['number'] }}</p>
                        <p class="text-xs text-muted">{{ \App\Support\Format::date($inv['date']) }}</p>
                    </div>
                    <p class="text-sm num">{{ \App\Support\Format::money($inv['amount']) }}</p>
                    @if($inv['paid'])
                        <x-ui.badge tone="success">Оплачен</x-ui.badge>
                    @else
                        <x-ui.badge tone="warning">Ожидает</x-ui.badge>
                        <a href="{{ route('cabinet.billing.result', ['status' => 'success']) }}" class="btn btn-primary btn-sm">Оплатить</a>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <x-ui.modal name="change-plan" title="Смена тарифа">
        <p class="text-sm text-muted mb-4">Разница будет пересчитана пропорционально остатку периода.</p>
        <div class="space-y-2">
            <label class="flex items-center justify-between p-3 border border-border rounded-field">
                <span>Старт</span><span class="num">7 000 ₽/мес</span>
            </label>
            <label class="flex items-center justify-between p-3 border border-accent bg-accent/5 rounded-field">
                <span>Под ключ</span><span class="num">12 000 ₽/мес</span>
            </label>
        </div>
        <div class="flex justify-end gap-2 mt-4">
            <button @click="$dispatch('close-modal-change-plan')" class="btn btn-secondary">Отмена</button>
            <button @click="$dispatch('close-modal-change-plan'); $dispatch('toast', {message:'Тариф обновлён (демо)', type:'success'})" class="btn btn-primary">Сменить</button>
        </div>
    </x-ui.modal>
</div>
@endsection