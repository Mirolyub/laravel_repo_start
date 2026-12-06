@extends('layouts.public')
@section('title', 'Оставить отзыв — RepoHelp')

@section('content')
<div class="container-landing max-w-md py-16 text-center">
    <div class="card p-8">
        <x-icons.logo class="w-12 h-12 mx-auto text-primary mb-4" />
        <h1 class="text-2xl font-display font-semibold mb-2">Стоматология «Белая усадьба»</h1>
        <p class="text-muted mb-6">Спасибо, что выбрали нас. Поделитесь впечатлением — это помогает нам быть лучше.</p>

        @if($active)
            <a href="#" class="btn btn-primary w-full mb-3">Оставить отзыв на Яндекс.Картах</a>
            <a href="#" class="btn btn-secondary w-full">Оставить отзыв на 2ГИС</a>
        @else
            <p class="text-sm text-muted mb-4">Ссылка неактивна. Пожалуйста, свяжитесь с клиникой:</p>
            <a href="tel:+79000000000" class="btn btn-primary w-full">+7 900 000-00-00</a>
        @endif
    </div>
</div>
@endsection