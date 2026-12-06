<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Кабинет') — RepoHelp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-bg" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        {{-- Сайдбар (desktop) --}}
        <aside class="hidden lg:flex lg:flex-col w-64 bg-primary text-white shrink-0">
            @include('components.cabinet.sidebar')
        </aside>

        {{-- Мобильный drawer --}}
        <div x-show="sidebarOpen" x-cloak @keydown.escape.window="sidebarOpen=false"
             class="lg:hidden fixed inset-0 z-40 bg-primary/95 text-white flex flex-col p-6">
            <div class="flex items-center justify-between mb-6">
                <span class="font-display font-bold text-xl">Меню</span>
                <button @click="sidebarOpen=false" class="p-2 -m-2" aria-label="Закрыть">
                    <x-icons.x class="w-6 h-6" />
                </button>
            </div>
            @include('components.cabinet.sidebar')
        </div>

        <div class="flex-1 flex flex-col min-w-0">
            {{-- Шапка --}}
            <header class="sticky top-0 z-20 bg-white border-b border-border safe-top">
                <div class="container-cabinet flex items-center gap-3 py-3">
                    <button @click="sidebarOpen=true" class="lg:hidden p-2 -ml-2" aria-label="Меню">
                        <x-icons.menu class="w-6 h-6" />
                    </button>
                    <div class="hidden sm:block">
                        <p class="text-xs text-muted">Клиника</p>
                        <p class="font-medium text-sm">Стоматология «Белая усадьба»</p>
                    </div>
                    <div class="ml-auto flex items-center gap-1">
                        <a href="{{ route('cabinet.notifications.index') }}" class="btn-icon" aria-label="Уведомления">
                            <x-icons.bell class="w-5 h-5" />
                        </a>
                        <div x-data="dropdown" class="relative">
                            <button @click="toggle()" class="btn-icon" aria-label="Профиль">
                                <x-ui.avatar name="АК" size="sm" />
                            </button>
                            <div x-show="open" x-cloak @click.outside="close()" class="dropdown-menu">
                                <a href="{{ route('cabinet.profile.index') }}" class="dropdown-item">Профиль</a>
                                <a href="{{ route('cabinet.billing.index') }}" class="dropdown-item">Биллинг</a>
                                <form method="POST" action="{{ url('/logout') }}">@csrf
                                    <button class="dropdown-item text-danger">Выйти</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Баннер impersonation --}}
            @if(session('impersonating'))
                <div class="bg-warning-bg text-warning px-4 py-2 text-sm text-center">
                    Вы в режиме просмотра от лица клиента.
                    <button type="button" class="underline ml-2">Выйти</button>
                </div>
            @endif

            <main class="flex-1 pb-24 lg:pb-8">
                @yield('content')
            </main>

            {{-- Мобильное нижнее меню --}}
            @include('components.cabinet.bottom-nav')
        </div>
    </div>

    <x-ui.toast-container />
    <x-demo-role-switcher />
    @stack('scripts')
</body>
</html>