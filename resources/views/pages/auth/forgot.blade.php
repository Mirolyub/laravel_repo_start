@extends('layouts.auth')
@section('title', 'Восстановление пароля — RepoHelp')

@section('content')
<div class="card p-6 sm:p-8" x-data="{ sent: false }">
    <template x-if="!sent">
        <div>
            <h1 class="text-2xl font-display font-semibold mb-1">Восстановление пароля</h1>
            <p class="text-sm text-muted mb-6">Укажите email — пришлём ссылку для сброса</p>
            <form method="POST" action="{{ url('/forgot-password') }}" class="space-y-4" @submit.prevent="sent = true">
                @csrf
                <x-ui.input name="email" type="email" label="Email" required autofocus />
                <button type="submit" class="btn btn-primary w-full">Отправить ссылку</button>
            </form>
        </div>
    </template>
    <template x-if="sent">
        <div class="text-center py-6">
            <x-icons.mail class="w-12 h-12 mx-auto text-success mb-3" />
            <h2 class="text-lg font-semibold mb-1">Письмо отправлено</h2>
            <p class="text-sm text-muted">Проверьте почту. Ссылка действует 60 минут.</p>
        </div>
    </template>
    <p class="text-sm text-muted text-center mt-6">
        <a href="{{ route('login') }}" class="link">← Назад ко входу</a>
    </p>
</div>
@endsection