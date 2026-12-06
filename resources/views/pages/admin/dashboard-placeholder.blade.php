<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Админка — RepoHelp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50">
    <div class="max-w-3xl mx-auto p-8">
        <div class="bg-white rounded-xl shadow p-8">
            <h1 class="text-3xl font-bold mb-4">Админка RepoHelp</h1>
            <p class="text-gray-700 mb-6">Вы вошли как <strong>{{ auth()->user()->email }}</strong>.</p>
            <p class="text-gray-500">Это заглушка. Настоящая админка — на этапе 5.</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">Выйти</button>
            </form>
        </div>
    </div>
</body>
</html>