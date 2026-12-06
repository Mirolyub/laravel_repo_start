@extends('layouts.auth')
@section('title', 'Новый пароль — RepoHelp')

@section('content')
<div class="card p-6 sm:p-8">
    <h1 class="text-2xl font-display font-semibold mb-1">Новый пароль</h1>
    <p class="text-sm text-muted mb-6">Придумайте новый пароль от 10 символов</p>
    <form method="POST" action="{{ url('/reset-password') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-ui.input name="email" type="email" label="Email" required />
        <x-ui.input name="password" type="password" label="Новый пароль" required />
        <x-ui.input name="password_confirmation" type="password" label="Повторите" required />
        <button type="submit" class="btn btn-primary w-full">Сохранить пароль</button>
    </form>
</div>
@endsection