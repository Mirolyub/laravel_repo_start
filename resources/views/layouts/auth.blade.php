<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Вход — RepoHelp')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-bg flex flex-col">
    <header class="container-cabinet py-6">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 font-display font-bold text-xl text-primary">
            <x-icons.logo class="w-8 h-8" />
            RepoHelp
        </a>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-md">
            @yield('content')
        </div>
    </main>

    <footer class="container-cabinet py-6 text-sm text-muted flex flex-wrap gap-4">
        <a href="{{ route('legal.privacy') }}" class="link">Политика</a>
        <a href="{{ route('legal.offer') }}" class="link">Оферта</a>
        <a href="{{ route('legal.consent') }}" class="link">Согласие</a>
        <span class="ml-auto">© {{ date('Y') }} RepoHelp</span>
    </footer>

    <x-ui.toast-container />
    @stack('scripts')
</body>
</html>