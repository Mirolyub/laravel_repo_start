<header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-border safe-top" x-data="{ open: false }">
    <div class="container-landing flex items-center gap-6 py-3">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 font-display font-bold text-xl text-primary shrink-0">
            <x-icons.logo class="w-8 h-8" /> RepoHelp
        </a>
        <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
            <a href="#services" class="hover:text-accent">Услуги</a>
            <a href="#how" class="hover:text-accent">Как работает</a>
            <a href="#pricing" class="hover:text-accent">Тарифы</a>
            <a href="#faq" class="hover:text-accent">Вопросы</a>
        </nav>
        <div class="hidden md:flex items-center gap-3 ml-auto">
            <a href="tel:+79000000000" class="text-sm font-medium">+7 900 000-00-00</a>
            <a href="https://t.me/repohelp" class="text-sm font-medium">Telegram</a>
            <a href="#lead-form" class="btn btn-primary btn-sm">Бесплатный аудит</a>
            <a href="{{ route('login') }}" class="text-sm font-medium hover:text-accent">Войти</a>
        </div>
        <button @click="open = !open" class="md:hidden btn-icon ml-auto" aria-label="Меню">
            <x-icons.menu class="w-6 h-6" />
        </button>
    </div>
    <div x-show="open" x-cloak @click.away="open = false" class="md:hidden border-t border-border bg-white">
        <div class="container-landing py-3 space-y-1">
            <a href="#services" @click="open=false" class="block px-2 py-2 hover:bg-bg rounded">Услуги</a>
            <a href="#how" @click="open=false" class="block px-2 py-2 hover:bg-bg rounded">Как работает</a>
            <a href="#pricing" @click="open=false" class="block px-2 py-2 hover:bg-bg rounded">Тарифы</a>
            <a href="#faq" @click="open=false" class="block px-2 py-2 hover:bg-bg rounded">Вопросы</a>
            <a href="{{ route('login') }}" class="block px-2 py-2 hover:bg-bg rounded">Войти</a>
        </div>
    </div>
</header>