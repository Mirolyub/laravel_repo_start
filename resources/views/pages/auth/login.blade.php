@extends('layouts.auth')
@section('title', 'Вход — RepoHelp')

@section('content')
<div class="card p-6 sm:p-8">
    <h1 class="text-2xl font-display font-semibold mb-1">Вход в кабинет</h1>
    <p class="text-sm text-muted mb-6">Введите email и пароль</p>

    @if($errors->any())
        <div class="bg-danger-bg text-danger text-sm rounded-field p-3 mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}" class="space-y-4" x-data="{ show: false }">
        @csrf
        <x-ui.input name="email" type="email" label="Email" required autofocus autocomplete="username" />
        <div class="space-y-1.5">
            <label for="password" class="block text-sm font-medium">Пароль</label>
            <div class="relative">
                <input :type="show ? 'text' : 'password'" id="password" name="password"
                       class="form-input pr-10" required autocomplete="current-password">
                <button type="button" @click="show = !show"
                        class="absolute right-2 top-1/2 -translate-y-1/2 p-1 text-muted hover:text-ink"
                        :aria-label="show ? 'Скрыть пароль' : 'Показать пароль'">
                    <x-icons.eye class="w-4 h-4" />
                </button>
            </div>
        </div>
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember" class="form-checkbox">
                <span>Запомнить</span>
            </label>
            <a href="{{ route('password.request') }}" class="link">Забыли пароль?</a>
        </div>
        <button type="submit" class="btn btn-primary w-full">Войти</button>
    </form>

    <p class="text-sm text-muted text-center mt-6">
        Нет аккаунта?
        <a href="{{ route('register') }}" class="link">Зарегистрироваться</a>
    </p>
</div>
@endsection