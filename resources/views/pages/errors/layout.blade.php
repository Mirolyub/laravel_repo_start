@extends('layouts.public')
@section('title', $code . ' — ' . $title)

@section('content')
<div class="container-landing py-24 text-center max-w-md">
    <p class="text-7xl font-display font-bold text-primary/20 num">{{ $code }}</p>
    <h1 class="text-2xl font-display font-semibold mt-2 mb-2">{{ $title }}</h1>
    <p class="text-muted mb-6">{{ $description }}</p>
    <div class="flex justify-center gap-2">
        <a href="{{ route('landing') }}" class="btn btn-primary">На главную</a>
        <a href="{{ route('login') }}" class="btn btn-secondary">Войти</a>
    </div>
</div>
@endsection