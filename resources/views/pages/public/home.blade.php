@extends('layouts.public')

@section('title', 'RepoHelp — репутация бизнеса под контролем')
@section('description', 'Управляйте отзывами, соцсетями и сайтом клиники в одном окне. Отзывы на картах и в соцсетях, контент, отчёты — под ключ.')

@section('content')

{{-- 2. Hero --}}
<section x-data="reveal" class="py-12 sm:py-20">
    <div class="container-landing grid gap-10 lg:grid-cols-2 items-center">
        <div class="reveal">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-display font-bold text-primary leading-tight">
                Репутация бизнеса под контролем
            </h1>
            <p class="mt-4 text-lg text-muted max-w-xl">
                Собираем отзывы с карт и соцсетей, отвечаем на них и ведём контент клиники — под ключ.
                Владелец видит всё в одном кабинете.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="#lead-form" class="btn btn-primary btn-lg">Бесплатный аудит</a>
                <a href="#how" class="btn btn-secondary btn-lg">Как это работает</a>
            </div>
            <ul class="mt-8 grid grid-cols-2 gap-3 text-sm">
                @foreach(['Ответ на отзыв за 24 часа','Согласование в 1 клик','Отчёты каждую неделю','Гарантия возврата'] as $adv)
                    <li class="flex items-start gap-2">
                        <x-icons.check class="w-4 h-4 text-success shrink-0 mt-0.5" />
                        <span>{{ $adv }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="reveal">
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <p class="font-display font-semibold">Отчёт за неделю</p>
                    <x-ui.badge tone="success">↑ +0,2</x-ui.badge>
                </div>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-muted">Рейтинг на Яндекс.Картах</p>
                        <div class="flex items-center gap-2 mt-1">
                            <p class="text-2xl font-display font-semibold num">4,8</p>
                            <x-ui.stars :value="5" size="sm" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-bg rounded-field p-3">
                            <p class="text-xs text-muted">Новые отзывы</p>
                            <p class="text-lg font-semibold num">12</p>
                        </div>
                        <div class="bg-bg rounded-field p-3">
                            <p class="text-xs text-muted">Отвечено</p>
                            <p class="text-lg font-semibold num">11</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. «Знакомо?» --}}
<section x-data="reveal" class="py-16 bg-bg">
    <div class="container-landing">
        <h2 class="reveal text-2xl sm:text-3xl font-display font-semibold text-center mb-10">Знакомо?</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                'Не хватает времени отвечать на отзывы',
                'Негатив «висит» неделями и портит рейтинг',
                'Соцсети заброшены, нет регулярных постов',
                'Непонятно, что работает, а что нет',
            ] as $pain)
                <div class="reveal card p-6">
                    <p class="text-3xl mb-3" aria-hidden="true">🤔</p>
                    <p class="text-sm">{{ $pain }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. Что делает RepoHelp --}}
<section id="services" x-data="reveal" class="py-16">
    <div class="container-landing">
        <h2 class="reveal text-2xl sm:text-3xl font-display font-semibold text-center mb-10">Что делает RepoHelp</h2>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                ['Отзывы', 'Собираем с Яндекс.Карт, 2ГИС, VK и Telegram. Отвечаем по скриптам и с вашим согласованием.'],
                ['Контент', 'Планируем и публикуем посты в соцсетях — от шаблонов до уникальных текстов.'],
                ['Сайт', 'Ведём тексты, цены и акции на вашем сайте — по заявке за 24 часа.'],
                ['Отчёты', 'Каждую неделю — понятный отчёт с метриками и планом на следующую.'],
                ['Запросы отзывов', 'QR-коды и рассылки пациентам — чтобы довольные клиенты оставляли отзывы.'],
                ['Интеграции', 'Подключаем ваши аккаунты и берём рутину на себя.'],
            ] as [$title, $desc])
                <div class="reveal card p-6">
                    <h3 class="font-display font-semibold text-lg mb-2">{{ $title }}</h3>
                    <p class="text-sm text-muted">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 5. «Ваш сайт тоже ведём» --}}
<section x-data="reveal" class="py-16 bg-bg">
    <div class="container-landing">
        <h2 class="reveal text-2xl sm:text-3xl font-display font-semibold text-center mb-3">Ваш сайт тоже ведём</h2>
        <p class="reveal text-center text-muted mb-10 max-w-2xl mx-auto">
            Правки текстов, цен, расписания и акций — по заявке. Срок — 24 часа в рабочие дни.
        </p>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach(['Тексты услуг','Цены и акции','Расписание','SEO-мета'] as $i => $card)
                <div class="reveal card p-6">
                    <p class="text-xs text-muted mb-2">Пример {{ $i + 1 }}</p>
                    <p class="font-medium mb-3">{{ $card }}</p>
                    <button @click="$dispatch('open-modal-site-{{ $i }}')" class="btn btn-ghost btn-sm">
                        Показать пример <x-icons.arrow-right class="w-4 h-4" />
                    </button>
                    <x-ui.modal :name="'site-' . $i" :title="$card">
                        <p class="text-sm text-muted">Демонстрационный пример — как это выглядит в интерфейсе.</p>
                    </x-ui.modal>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. «Как это работает» --}}
<section id="how" x-data="reveal" class="py-16">
    <div class="container-landing">
        <h2 class="reveal text-2xl sm:text-3xl font-display font-semibold text-center mb-10">Как это работает</h2>
        <ol class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['Бесплатный аудит', 'Смотрим, что сейчас с репутацией и контентом.'],
                ['Подключаем', 'Получаем доступы к картам и соцсетям.'],
                ['Работаем', 'Отвечаем, публикуем, согласовываем с вами.'],
                ['Отчитываемся', 'Раз в неделю — понятный отчёт с метриками.'],
            ] as $i => [$title, $desc])
                <li class="reveal">
                    <div class="w-10 h-10 rounded-full bg-accent text-white font-semibold flex items-center justify-center mb-3">
                        {{ $i + 1 }}
                    </div>
                    <h3 class="font-semibold mb-1">{{ $title }}</h3>
                    <p class="text-sm text-muted">{{ $desc }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- 7. Тарифы --}}
<section id="pricing" x-data="reveal" class="py-16 bg-bg">
    <div class="container-landing">
        <h2 class="reveal text-2xl sm:text-3xl font-display font-semibold text-center mb-10">Тарифы</h2>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach([
                ['Аудит', '0 ₽', 'Один раз', ['Разовый разбор репутации','Список проблем','План на 30 дней'], false],
                ['Старт', '7 000 ₽/мес', '', ['Ответы на отзывы','4 поста в месяц','Еженедельный отчёт','Запросы отзывов'], false],
                ['Под ключ', '12 000 ₽/мес', 'Популярный', ['Всё из «Старт»','Неограниченные посты','Правки сайта','Приоритетная поддержка'], true],
            ] as [$name, $price, $badge, $features, $popular])
                <div class="reveal card p-6 {{ $popular ? 'ring-2 ring-accent' : '' }}">
                    @if($badge)
                        <x-ui.badge tone="accent" class="mb-3">{{ $badge }}</x-ui.badge>
                    @endif
                    <h3 class="font-display font-semibold text-xl">{{ $name }}</h3>
                    <p class="text-2xl font-display font-semibold mt-2 num">{{ $price }}</p>
                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach($features as $f)
                            <li class="flex items-start gap-2">
                                <x-icons.check class="w-4 h-4 text-success shrink-0 mt-0.5" />
                                <span>{{ $f }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="#lead-form" class="btn btn-primary w-full mt-6">Выбрать</a>
                </div>
            @endforeach
        </div>
        <p class="reveal text-xs text-muted text-center mt-4 max-w-2xl mx-auto">
            Правки сверх лимита — 1 500 ₽ за правку.
        </p>
    </div>
</section>

{{-- 8. Гарантии + площадки --}}
<section x-data="reveal" class="py-16">
    <div class="container-landing">
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="reveal card p-6">
                <h3 class="font-display font-semibold text-lg mb-4">Гарантии</h3>
                <ul class="space-y-3 text-sm">
                    @foreach([
                        'Возврат средств за первый месяц, если не подошло',
                        'Сроки ответа на отзыв — 24 часа',
                        'Согласование контента — без ограничений',
                        'Договор и закрывающие документы для бухгалтерии',
                    ] as $g)
                        <li class="flex items-start gap-2">
                            <x-icons.shield class="w-4 h-4 text-success shrink-0 mt-0.5" />
                            <span>{{ $g }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="reveal card p-6">
                <h3 class="font-display font-semibold text-lg mb-4">Площадки</h3>
                <div class="grid grid-cols-2 gap-3">
                    @foreach(['Яндекс.Карты','2ГИС','ВКонтакте','Telegram'] as $p)
                        <div class="bg-bg rounded-field p-3 text-center text-sm font-medium">{{ $p }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 9. Пример отчёта --}}
<section x-data="reveal" class="py-16 bg-bg">
    <div class="container-landing text-center">
        <h2 class="reveal text-2xl sm:text-3xl font-display font-semibold mb-3">Пример недельного отчёта</h2>
        <p class="reveal text-muted mb-8 max-w-2xl mx-auto">
            Каждый понедельник — короткий отчёт: что сделали, что получилось, что планируем. Без «воды».
        </p>
        <a href="#lead-form" class="reveal btn btn-primary">Запросить полный пример</a>
        <p class="reveal text-xs text-muted mt-4">Показатели — пример, результат зависит от исходных данных.</p>
    </div>
</section>

{{-- 10. FAQ --}}
<section id="faq" x-data="{ open: null }" class="py-16">
    <div class="container-landing max-w-3xl">
        <h2 class="text-2xl sm:text-3xl font-display font-semibold text-center mb-10">Частые вопросы</h2>
        <div class="space-y-2">
            @foreach([
                ['Сколько времени занимает запуск?', 'Обычно 3–5 рабочих дней: аудит, подключение доступов, первый ответ на отзыв.'],
                ['Что если отзыв негативный и несправедливый?', 'Готовим корректный ответ по скрипту, согласуем с вами. Публикуем после вашего «ок».'],
                ['Работаете с моей клиникой?', 'Работаем с частными стоматологиями и косметологиями по всей России.'],
                ['Кто пишет посты?', 'Наш контент-менеджер по вашему брендкиту. Вы согласуете или одобряете.'],
                ['Что с безопасностью доступов?', 'Храним в защищённом виде, доступ только у аккаунт-менеджера.'],
                ['Можно приостановить?', 'Да, в любой момент. Списания прекращаются со следующего периода.'],
                ['Есть ли договор?', 'Да, публичная оферта + закрывающие документы для бухгалтерии.'],
                ['Сколько стоит?', 'Аудит — бесплатно. Старт — 7 000 ₽/мес. Под ключ — 12 000 ₽/мес.'],
                ['Как отказаться?', 'Один клик в кабинете или письмо на hello@repohelp.ru.'],
            ] as $i => [$q, $a])
                <div class="card overflow-hidden">
                    <button @click="open = open === {{ $i }} ? null : {{ $i }}"
                            class="w-full flex items-center justify-between text-left p-4 font-medium">
                        <span>{{ $q }}</span>
                        <x-icons.chevron-down class="w-4 h-4 transition-transform"
                            ::class="open === {{ $i }} && 'rotate-180'" />
                    </button>
                    <div x-show="open === {{ $i }}" x-collapse x-cloak class="px-4 pb-4 text-sm text-muted">
                        {{ $a }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 11. Форма заявки --}}
<section id="lead-form" x-data="reveal" class="py-16 bg-bg">
    <div class="container-landing max-w-3xl">
        <h2 class="reveal text-2xl sm:text-3xl font-display font-semibold text-center mb-3">Бесплатный аудит</h2>
        <p class="reveal text-center text-muted mb-8">
            Оставьте заявку — свяжемся в течение рабочего дня и покажем, что можно улучшить.
        </p>
        <form method="POST" action="{{ route('landing.lead') }}" class="reveal card p-6 space-y-4">
            @csrf
            <input type="text" name="_hp" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.input name="name" label="Имя" required />
                <x-ui.input name="phone" label="Телефон" required
                    x-data="phoneMask('{{ old('phone') }}')"
                    x-on:input="onInput($event)" x-on:paste="onPaste($event)" x-ref="input" />
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.input name="city" label="Город" required />
                <x-ui.input name="clinic_name" label="Название клиники" required />
            </div>
            <x-ui.input name="url" label="Ссылка на карты или сайт" type="url"
                placeholder="https://" hint="Необязательно" />

            <div>
                <p class="text-sm font-medium mb-2">Что обновить (необязательно)</p>
                <div class="flex flex-wrap gap-2">
                    @foreach(['Отзывы','Соцсети','Карты','Сайт','SEO'] as $opt)
                        <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-border cursor-pointer has-[:checked]:border-accent has-[:checked]:bg-accent/5">
                            <input type="checkbox" name="updates[]" value="{{ $opt }}" class="form-checkbox">
                            <span class="text-sm">{{ $opt }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <label class="flex items-start gap-2 text-sm">
                <input type="checkbox" name="consent" required class="form-checkbox mt-0.5">
                <span>
                    Согласен с
                    <a href="{{ route('legal.privacy') }}" class="link">политикой обработки персональных данных</a>.
                </span>
            </label>

            @error('consent')<p class="text-sm text-danger">{{ $message }}</p>@enderror

            <button type="submit" class="btn btn-primary w-full">Отправить заявку</button>
            <p class="text-xs text-muted text-center">
                Или напишите в <a href="https://t.me/repohelp" class="link">Telegram</a>
            </p>
        </form>
    </div>
</section>

@endsection