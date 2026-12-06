<footer class="border-t border-border mt-16">
    <div class="container-landing py-12 grid gap-8 md:grid-cols-4 text-sm">
        <div>
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 font-display font-bold text-lg text-primary mb-3">
                <x-icons.logo class="w-7 h-7" /> RepoHelp
            </a>
            <p class="text-muted">Сервис управления репутацией и контентом для частных клиник.</p>
        </div>
        <div>
            <p class="font-semibold mb-3">Документы</p>
            <ul class="space-y-2 text-muted">
                <li><a href="{{ route('legal.privacy') }}" class="hover:text-accent">Политика конфиденциальности</a></li>
                <li><a href="{{ route('legal.offer') }}" class="hover:text-accent">Публичная оферта</a></li>
                <li><a href="{{ route('legal.consent') }}" class="hover:text-accent">Согласие на обработку ПД</a></li>
            </ul>
        </div>
        <div>
            <p class="font-semibold mb-3">Контакты</p>
            <ul class="space-y-2 text-muted">
                <li><a href="tel:+79000000000" class="hover:text-accent">+7 900 000-00-00</a></li>
                <li><a href="mailto:hello@repohelp.ru" class="hover:text-accent">hello@repohelp.ru</a></li>
                <li><a href="https://t.me/repohelp" class="hover:text-accent">Telegram</a></li>
            </ul>
        </div>
        <div>
            <p class="font-semibold mb-3">Реквизиты</p>
            <ul class="space-y-1 text-muted">
                <li>ООО «РепоХелп»</li>
                <li>ИНН 0000000000</li>
                <li>ОГРН 0000000000000</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-border">
        <div class="container-landing py-4 flex items-center justify-between text-xs text-muted">
            <span>© {{ date('Y') }} RepoHelp. Все права защищены.</span>
            <a href="#" onclick="window.scrollTo({top:0,behavior:'smooth'}); return false" class="hover:text-accent">Наверх ↑</a>
        </div>
    </div>
</footer>