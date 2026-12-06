@extends('layouts.cabinet')
@section('title', 'Оплата')

@section('content')
<div class="container-cabinet py-12 max-w-md">
    <div class="card p-8 text-center">
        @if($status === 'success')
            <x-icons.check class="w-12 h-12 mx-auto text-success mb-3" />
            <h1 class="text-xl font-display font-semibold mb-1">Оплата успешна</h1>
            <p class="text-sm text-muted">Спасибо! Чек придёт на email в течение 5 минут.</p>
        @elseif($status === 'pending')
            <x-icons.clock class="w-12 h-12 mx-auto text-warning mb-3" />
            <h1 class="text-xl font-display font-semibold mb-1">Платёж в обработке</h1>
            <p class="text-sm text-muted">Обновим статус автоматически.</p>
        @else
            <x-icons.x class="w-12 h-12 mx-auto text-danger mb-3" />
            <h1 class="text-xl font-display font-semibold mb-1">Оплата не прошла</h1>
            <p class="text-sm text-muted">Попробуйте другой способ оплаты.</p>
        @endif
        <a href="{{ route('cabinet.billing.index') }}" class="btn btn-primary mt-4">К биллингу</a>
    </div>
</div>
@endsection