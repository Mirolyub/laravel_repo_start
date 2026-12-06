<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>UI-кит — RepoHelp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bg">
    <header class="bg-white border-b border-border sticky top-0 z-10">
        <div class="container-cabinet flex items-center gap-4 py-3 overflow-x-auto scrollbar-thin">
            <span class="font-display font-bold text-lg text-primary shrink-0">UI-кит</span>
            <nav class="flex gap-1 text-sm shrink-0">
                @foreach(['actions'=>'Действия','forms'=>'Формы','data'=>'Данные','nav'=>'Навигация','layers'=>'Слои'] as $id=>$label)
                    <a href="#{{ $id }}" class="px-3 py-1.5 rounded-field hover:bg-bg">{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main class="container-cabinet py-8 space-y-16">

        <section id="actions" class="space-y-6">
            <h2 class="text-2xl font-display font-semibold">Кнопки и действия</h2>
            <div class="card p-6 space-y-4">
                <div class="flex flex-wrap gap-3">
                    <x-ui.button>Primary</x-ui.button>
                    <x-ui.button variant="secondary">Secondary</x-ui.button>
                    <x-ui.button variant="ghost">Ghost</x-ui.button>
                    <x-ui.button variant="danger">Danger</x-ui.button>
                </div>
                <div class="flex flex-wrap gap-3 items-center">
                    <x-ui.button size="sm">Small</x-ui.button>
                    <x-ui.button size="md">Medium</x-ui.button>
                    <x-ui.button size="lg">Large</x-ui.button>
                </div>
                <div class="flex flex-wrap gap-3 items-center">
                    <x-ui.button loading>Загрузка</x-ui.button>
                    <x-ui.button disabled>Недоступна</x-ui.button>
                    <x-ui.icon-button label="Плюс"><x-icons.plus class="w-5 h-5" /></x-ui.icon-button>
                </div>
                <x-ui.dropdown label="Действия">
                    <a href="#" class="dropdown-item">Редактировать</a>
                    <a href="#" class="dropdown-item">Удалить</a>
                </x-ui.dropdown>
            </div>
        </section>

        <section id="forms" class="space-y-6">
            <h2 class="text-2xl font-display font-semibold">Формы</h2>
            <div class="card p-6 grid gap-6 sm:grid-cols-2">
                <x-ui.input name="demo_name" label="Имя" placeholder="Как к вам обращаться" required />
                <x-ui.input name="demo_email" label="Email" type="email" placeholder="you@example.com" />
                <x-ui.input name="demo_error" label="С ошибкой" value="invalid" error="Поле заполнено неверно" />
                <x-ui.input name="demo_icon" label="С иконкой" icon="search" placeholder="Поиск" />
                <div class="sm:col-span-2">
                    <x-ui.textarea name="demo_ta" label="Описание" maxlength="200" />
                </div>
            </div>
        </section>

        <section id="data" class="space-y-6">
            <h2 class="text-2xl font-display font-semibold">Данные</h2>
            <div class="grid gap-4 sm:grid-cols-3">
                <x-ui.metric-card label="Рейтинг" value="4,8" :delta="2.3" hint="за 30 дней" />
                <x-ui.metric-card label="Отзывы" value="128" :delta="-1.4" hint="за 30 дней" />
                <x-ui.metric-card label="Публикации" value="23" hint="из 30 в плане" />
            </div>
            <div class="flex flex-wrap gap-2">
                <x-ui.badge tone="success">Опубликовано</x-ui.badge>
                <x-ui.badge tone="warning">Ждёт согласования</x-ui.badge>
                <x-ui.badge tone="danger">Просрочено</x-ui.badge>
                <x-ui.badge tone="info">В работе</x-ui.badge>
                <x-ui.badge tone="neutral">Черновик</x-ui.badge>
                <x-ui.badge tone="accent">Активное</x-ui.badge>
            </div>
            <div class="flex flex-wrap gap-4 items-center">
                <x-ui.stars :value="4" />
                <x-ui.stars :value="5" size="lg" />
                <x-ui.avatar name="Алексей К." />
                <x-ui.avatar name="МК" size="sm" />
            </div>
            <x-ui.empty-state title="Пока нет отзывов" description="Как только появятся первые отзывы, вы увидите их здесь."
                icon="inbox" />
        </section>

        <section id="nav" class="space-y-6">
            <h2 class="text-2xl font-display font-semibold">Навигация</h2>
            <div class="card p-6">
                <p class="text-muted">Здесь — хлебные крошки, табы, пагинация, шаги визарда. См. страницы для живых примеров.</p>
            </div>
        </section>

        <section id="layers" class="space-y-6">
            <h2 class="text-2xl font-display font-semibold">Слои</h2>
            <div class="flex flex-wrap gap-3">
                <button @click="$dispatch('open-modal-demo')" class="btn btn-secondary">Открыть модалку</button>
                <button @click="$dispatch('toast', { message: 'Демонстрационный тост', type: 'success' })"
                        class="btn btn-secondary">Показать тост</button>
                <button @click="$dispatch('toast', { message: 'Ошибка с сервера', type: 'danger', ttl: 0 })"
                        class="btn btn-secondary">Показать ошибку</button>
            </div>
            <x-ui.modal name="demo" title="Модальное окно">
                <p class="text-sm text-muted mb-4">Это стандартная модалка. На мобильном выезжает снизу.</p>
                <div class="flex justify-end gap-2">
                    <button @click="$dispatch('close-modal-demo')" class="btn btn-secondary">Отмена</button>
                    <button class="btn btn-primary">Сохранить</button>
                </div>
            </x-ui.modal>
        </section>

        <section class="space-y-3">
            <h2 class="text-2xl font-display font-semibold">Скелетон</h2>
            <x-ui.skeleton class="h-6 w-48" />
            <x-ui.skeleton class="h-4 w-full" />
            <x-ui.skeleton class="h-4 w-2/3" />
        </section>

    </main>
</body>
</html>