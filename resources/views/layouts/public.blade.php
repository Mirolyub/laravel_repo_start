<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="index, follow">
    @isset($noindex)<meta name="robots" content="noindex, nofollow">@endisset
    <title>@yield('title', 'RepoHelp — репутация под контролем')</title>
    <meta name="description" content="@yield('description', 'RepoHelp — сервис управления репутацией и контентом для частных клиник. Отзывы, соцсети, сайт — под ключ.')">
    <meta property="og:title" content="@yield('title', 'RepoHelp')">
    <meta property="og:description" content="@yield('description', '')">
    <meta property="og:type" content="website">
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-ink bg-white">
    @include('components.public.header')

    <main>
        @yield('content')
    </main>

    @include('components.public.footer')

    {{-- Cookie-баннер --}}
    <div x-data="{ shown: !localStorage.getItem('cookie_ok') }"
         x-show="shown" x-cloak
         class="fixed bottom-4 left-4 right-4 sm:left-6 sm:right-auto sm:max-w-md z-40 bg-white rounded-card border border-border shadow-pop p-4">
        <p class="text-sm text-ink mb-3">
            Используем куки для аналитики. Продолжая пользоваться сайтом, вы соглашаетесь с
            <a href="{{ route('legal.privacy') }}" class="link">политикой</a>.
        </p>
        <button type="button" @click="localStorage.setItem('cookie_ok','1'); shown = false"
                class="btn btn-primary btn-sm">Понятно</button>
    </div>

    {{-- Мобильная липкая кнопка аудита --}}
    <a href="#lead-form"
       class="sm:hidden fixed bottom-4 left-4 right-4 z-30 btn btn-primary shadow-pop safe-bottom">
        Бесплатный аудит
    </a>

    <x-ui.toast-container />
    @stack('scripts')
</body>
</html>