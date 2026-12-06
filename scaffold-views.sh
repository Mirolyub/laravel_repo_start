#!/usr/bin/env bash
set -e

# --- определение корня проекта ---
SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
if [ -f "$SCRIPT_DIR/../artisan" ] && [ -d "$SCRIPT_DIR/../resources" ]; then
    ROOT="$(cd "$SCRIPT_DIR/.." && pwd)"
else
    ROOT="$SCRIPT_DIR"
fi
cd "$ROOT"

echo "▶ Проект: $ROOT"

mk_cabinet() {
  local path="$1" title="$2"
  mkdir -p "$(dirname "resources/views/pages/cabinet/$path.blade.php")"
  cat > "resources/views/pages/cabinet/$path.blade.php" <<PHP
@extends('layouts.cabinet')
@section('title', '$title')
@section('content')
<div class="container-cabinet py-6 space-y-4">
    <h1 class="text-2xl font-display font-semibold">$title</h1>
    <div class="card p-6 text-muted">Раздел в разработке — сюда встраивается UI-кит по ТЗ.</div>
</div>
@endsection
PHP
  echo "created resources/views/pages/cabinet/$path.blade.php"
}

mk_admin() {
  local path="$1" title="$2"
  mkdir -p "$(dirname "resources/views/pages/admin/$path.blade.php")"
  cat > "resources/views/pages/admin/$path.blade.php" <<PHP
@extends('layouts.admin')
@section('title', '$title')
@section('content')
<div class="p-6 space-y-4">
    <h1 class="text-2xl font-display font-semibold">$title</h1>
    <div class="card p-6 text-muted">Раздел в разработке — сюда встраивается UI-кит по ТЗ.</div>
</div>
@endsection
PHP
  echo "created resources/views/pages/admin/$path.blade.php"
}

# ---------- Cabinet ----------
mk_cabinet "site-edits/index"       "Правки сайта"
mk_cabinet "site-edits/create"      "Новая правка"
mk_cabinet "site-edits/show"        "Правка"
mk_cabinet "team/index"             "Команда"
mk_cabinet "integrations/index"     "Интеграции"
mk_cabinet "review-requests/index"  "Запросы отзывов"
mk_cabinet "support/index"          "Поддержка"
mk_cabinet "support/show"           "Тикет"
mk_cabinet "notifications/index"    "Уведомления"
mk_cabinet "profile/index"          "Профиль"

# ---------- Admin ----------
mk_admin "content/kanban"      "Контент-фабрика"
mk_admin "content/calendar"    "Календарь публикаций"
mk_admin "content/show"        "Пост"
mk_admin "templates/index"     "Шаблоны"
mk_admin "media/index"         "Медиатека"
mk_admin "site-edits/index"    "Правки сайта"
mk_admin "reports/index"       "Отчёты"
mk_admin "billing/index"       "Биллинг"
mk_admin "support/index"       "Поддержка"
mk_admin "users/index"         "Пользователи"
mk_admin "roles/index"         "Роли"
mk_admin "integrations/index"  "Интеграции"
mk_admin "settings/index"      "Настройки"
mk_admin "audit/index"         "Аудит"
mk_admin "profile/index"       "Профиль"
mk_admin "notifications/index" "Уведомления"

echo
echo "✅ Views scaffolded в $ROOT"