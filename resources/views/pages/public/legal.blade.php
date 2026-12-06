@extends('layouts.public')

@php
    $titles = ['privacy'=>'Политика конфиденциальности','offer'=>'Публичная оферта','consent'=>'Согласие на обработку ПД'];
    $title = $titles[$type];
@endphp

@section('title', $title . ' — RepoHelp')

@section('content')
<article class="container-landing max-w-3xl py-12">
    <h1 class="text-3xl font-display font-semibold mb-6">{{ $title }}</h1>
    <p class="text-sm text-muted mb-8">Редакция от 1 декабря 2026 г.</p>

    <div class="prose prose-slate max-w-none">
        <h2>1. Общие положения</h2>
        <p>Настоящий документ описывает порядок обработки персональных данных пользователей сервиса RepoHelp (далее — Сервис).</p>
        <h2>2. Какие данные мы собираем</h2>
        <p>Имя, телефон, email, название клиники, ссылки на карты и соцсети. Данные используются только для оказания услуг.</p>
        <h2>3. Как храним и защищаем</h2>
        <p>Данные хранятся на серверах в РФ, доступ — только у сотрудников, которым он необходим по работе.</p>
        <h2>4. Права пользователя</h2>
        <p>Вы можете запросить удаление данных, написав на hello@repohelp.ru.</p>
    </div>

    <div class="mt-10 flex gap-3 no-print">
        <button onclick="window.print()" class="btn btn-secondary">Версия для печати</button>
        <a href="{{ route('landing') }}" class="btn btn-ghost">На главную</a>
    </div>
</article>
@endsection