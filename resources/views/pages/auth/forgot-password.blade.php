<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Сброс пароля — RepoHelp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="w-full max-w-md p-8 bg-white rounded-xl shadow">
        <h1 class="text-2xl font-semibold mb-6">Сброс пароля</h1>
        @if (session('status'))
            <div class="mb-4 p-3 bg-green-50 text-green-700 rounded">{{ session('status') }}</div>
        @endif
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-3 py-2 border rounded-lg">
            </div>
            <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded-lg">Отправить ссылку</button>
        </form>
        <div class="mt-4 text-sm">
            <a href="{{ route('login') }}" class="text-blue-600">← Назад ко входу</a>
        </div>
    </div>
</body>
</html>