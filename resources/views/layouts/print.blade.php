<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Печатная форма')</title>
    <meta name="robots" content="noindex, nofollow">
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4; margin: 20mm; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-bg">
    <div class="no-print bg-white border-b border-border px-4 py-3 flex items-center gap-3">
        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">← Назад</a>
        <button onclick="window.print()" class="btn btn-primary btn-sm">Скачать PDF</button>
    </div>
    <main class="mx-auto max-w-[210mm] bg-white my-6 p-10 shadow-card print:shadow-none print:my-0 print:p-0">
        @yield('content')
    </main>
</body>
</html>