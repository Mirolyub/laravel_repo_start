<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Вход — RepoHelp</title>
</head>
<body>
    <h1>Вход</h1>
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
        <label>Пароль <input type="password" name="password" required></label>
        <label><input type="checkbox" name="remember"> Запомнить</label>
        <button type="submit">Войти</button>
    </form>
    <a href="{{ route('password.request') }}">Забыли пароль?</a>
</body>
</html>