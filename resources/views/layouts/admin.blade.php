<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Админка') — RepoHelp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-bg" x-data="{ sidebarCollapsed: localStorage.getItem('admin_sidebar') === '1' }">
    <div class="flex min-h-screen">
        <aside :class="sidebarCollapsed ? 'w-16' : 'w-64'"
               class="hidden lg:flex lg:flex-col bg-primary text-white shrink-0 transition-all">
            @include('components.admin.sidebar')
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-20 bg-white border-b border-border">
                <div class="flex items-center gap-3 px-4 py-2.5">
                    <button @click="sidebarCollapsed = !sidebarCollapsed; localStorage.setItem('admin_sidebar', sidebarCollapsed ? '1' : '0')"
                            class="btn-icon hidden lg:inline-flex" aria-label="Свернуть меню">
                        <x-icons.panel-left class="w-5 h-5" />
                    </button>
                    <div class="relative flex-1 max-w-md">
                        <x-icons.search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted" />
                        <input type="search" placeholder="Поиск (Ctrl+K)"
                               class="form-input pl-9 py-2 text-sm">
                    </div>
                    <div class="ml-auto flex items-center gap-1">
                        <a href="{{ route('admin.notifications.index') }}" class="btn-icon" aria-label="Уведомления">
                            <x-icons.bell class="w-5 h-5" />
                        </a>
                        <x-ui.avatar name="АД" size="sm" />
                    </div>
                </div>
            </header>

            <main class="flex-1">
                @yield('content')
            </main>
        </div>
    </div>

    <x-ui.toast-container />
    <x-demo-role-switcher />
    @stack('scripts')
</body>
</html>