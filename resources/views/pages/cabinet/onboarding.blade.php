@extends('layouts.cabinet')
@section('title', 'Онбординг')

@section('content')
<div class="container-cabinet py-6 max-w-2xl" x-data="{ step: 1, total: 5 }">
    <div class="mb-6">
        <div class="flex items-center justify-between text-xs text-muted mb-2">
            <span>Шаг <span x-text="step"></span> из 5</span>
            <span x-text="Math.round(step / total * 100) + '%'"></span>
        </div>
        <div class="h-1.5 bg-neutral-bg rounded-full overflow-hidden">
            <div class="h-full bg-accent transition-all" :style="`width:${step / total * 100}%`"></div>
        </div>
    </div>

    <div class="card p-6">
        <div x-show="step === 1">
            <h2 class="text-xl font-display font-semibold mb-4">Профиль клиники</h2>
            <div class="space-y-3">
                <x-ui.input name="clinic_name" label="Название" value="Стоматология «Белая усадьба»" />
                <x-ui.input name="address" label="Адрес" value="Москва, ул. Примерная, 1" />
                <x-ui.input name="phone" label="Телефон" value="+7 900 000-00-00" />
                <x-ui.input name="tz" label="Часовой пояс" value="Europe/Moscow" />
            </div>
        </div>
        <div x-show="step === 2">
            <h2 class="text-xl font-display font-semibold mb-4">Источники</h2>
            <div class="space-y-2">
                @foreach(['Яндекс.Карты','2ГИС','ВКонтакте','Telegram'] as $s)
                    <div class="flex items-center justify-between p-3 border border-border rounded-field">
                        <span>{{ $s }}</span>
                        <button class="btn btn-secondary btn-sm">Подключить</button>
                    </div>
                @endforeach
            </div>
        </div>
        <div x-show="step === 3">
            <h2 class="text-xl font-display font-semibold mb-4">Брендкит</h2>
            <div class="space-y-3">
                <x-ui.input name="tone" label="Тон общения" value="Профессиональный" />
                <x-ui.textarea name="forbidden" label="Запрещённые слова" maxlength="500" />
            </div>
        </div>
        <div x-show="step === 4">
            <h2 class="text-xl font-display font-semibold mb-4">Согласование</h2>
            <div class="space-y-2">
                @foreach(\App\Enums\ApprovalMode::cases() as $m)
                    <label class="block p-3 border border-border rounded-field cursor-pointer has-[:checked]:border-accent has-[:checked]:bg-accent/5">
                        <input type="radio" name="mode" value="{{ $m->value }}" class="form-radio mr-2" {{ $loop->first ? 'checked' : '' }}>
                        <span class="font-medium">{{ $m->label() }}</span>
                        <p class="text-xs text-muted mt-1">{{ $m->hint() }}</p>
                    </label>
                @endforeach
            </div>
        </div>
        <div x-show="step === 5">
            <h2 class="text-xl font-display font-semibold mb-4">Готово</h2>
            <p class="text-sm text-muted">Мы подготовили первый отчёт и открыли кабинет. Поехали!</p>
        </div>

        <div class="flex justify-between mt-6">
            <button type="button" x-show="step > 1" @click="step--" class="btn btn-secondary">Назад</button>
            <span x-show="step === 1"></span>
            <div class="flex gap-2">
                <button type="button" class="btn btn-ghost" @click="$dispatch('toast',{message:'Продолжите позже (демо)',type:'info'})">Закончить позже</button>
                <button type="button" @click="step < total ? step++ : window.location.href = '{{ route('cabinet.dashboard') }}'"
                        class="btn btn-primary" x-text="step === total ? 'В кабинет' : 'Продолжить'"></button>
            </div>
        </div>
    </div>
</div>
@endsection