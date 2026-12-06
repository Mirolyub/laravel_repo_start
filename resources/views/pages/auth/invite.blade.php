@extends('layouts.auth')
@section('title', 'Приглашение — RepoHelp')

@section('content')
@if($errors->has('expired') || request('expired'))
    <div class="card p-8 text-center">
        <x-icons.x class="w-12 h-12 mx-auto text-danger mb-3" />
        <h1 class="text-xl font-display font-semibold mb-2">Ссылка истекла</h1>
        <p class="text-sm text-muted mb-4">Приглашение действует 72 часа. Попросите администратора выслать новое.</p>
        <a href="{{ route('login') }}" class="btn btn-primary">Ко входу</a>
    </div>
@else
    <div class="card p-6 sm:p-8">
        <h1 class="text-2xl font-display font-semibold mb-1">Принять приглашение</h1>
        <p class="text-sm text-muted mb-6">Задайте пароль — и вы в кабинете</p>
        <form method="POST" action="{{ url('/invite/' . $token) }}" class="space-y-4">
            @csrf
            <x-ui.input name="name" label="Ваше имя" required />
            <x-ui.input name="password" type="password" label="Пароль" required />
            <x-ui.input name="password_confirmation" type="password" label="Повторите пароль" required />
            <button type="submit" class="btn btn-primary w-full">Принять приглашение</button>
        </form>
    </div>
@endif
@endsection