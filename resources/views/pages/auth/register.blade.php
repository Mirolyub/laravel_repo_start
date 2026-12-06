@extends('layouts.auth')
@section('title', 'Регистрация — RepoHelp')

@section('content')
<div class="card p-6 sm:p-8">
    <h1 class="text-2xl font-display font-semibold mb-1">Регистрация</h1>
    <p class="text-sm text-muted mb-6">Создайте аккаунт для доступа к кабинету</p>

    @if($errors->any())
        <div class="bg-danger-bg text-danger text-sm rounded-field p-3 mb-4">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ url('/register') }}" class="space-y-4">
        @csrf
        <x-ui.input name="name" label="Имя" required autofocus />
        <x-ui.input name="email" type="email" label="Email" required />
        <x-ui.input name="password" type="password" label="Пароль" required
                    hint="Не менее 10 символов" autocomplete="new-password" />
        <x-ui.input name="password_confirmation" type="password" label="Повторите пароль" required
                    autocomplete="new-password" />
        <button type="submit" class="btn btn-primary w-full">Создать аккаунт</button>
    </form>

    <p class="text-sm text-muted text-center mt-6">
        Уже есть аккаунт? <a href="{{ route('login') }}" class="link">Войти</a>
    </p>
</div>
@endsection