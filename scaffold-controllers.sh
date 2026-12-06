#!/usr/bin/env bash
# scaffold-controllers.sh
# Создаёт недостающие контроллеры Cabinet/* и Admin/* + гарантирует папки.
set -e

ROOT="$(cd "$(dirname "$0")" && pwd)"
cd "$ROOT"

# === ГЛАВНОЕ: создать папки, иначе cat падает ===
mkdir -p app/Http/Controllers/Cabinet
mkdir -p app/Http/Controllers/Admin

# ---------- CABINET: простые контроллеры (только index) ----------
declare -A CABINET_SIMPLE=(
  [TeamController]="team"
  [IntegrationsController]="integrations"
  [ReviewRequestsController]="review-requests"
  [NotificationsController]="notifications"
  [ProfileController]="profile"
)

for ctrl in "${!CABINET_SIMPLE[@]}"; do
  file="app/Http/Controllers/Cabinet/$ctrl.php"
  [ -f "$file" ] && { echo "skip $file"; continue; }
  cat > "$file" <<PHP
<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;

class $ctrl extends Controller
{
    public function index()
    {
        return view('pages.cabinet.${CABINET_SIMPLE[$ctrl]}.index');
    }
}
PHP
  echo "created $file"
done

# ---------- CABINET: особые случаи ----------
cat > app/Http/Controllers/Cabinet/SiteEditsController.php <<'PHP'
<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;

class SiteEditsController extends Controller
{
    public function index()       { return view('pages.cabinet.site-edits.index'); }
    public function create()      { return view('pages.cabinet.site-edits.create'); }
    public function show(int $id) { return view('pages.cabinet.site-edits.show', compact('id')); }
}
PHP
echo "created app/Http/Controllers/Cabinet/SiteEditsController.php"

cat > app/Http/Controllers/Cabinet/SupportController.php <<'PHP'
<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;

class SupportController extends Controller
{
    public function index()       { return view('pages.cabinet.support.index'); }
    public function show(int $id) { return view('pages.cabinet.support.show', compact('id')); }
}
PHP
echo "created app/Http/Controllers/Cabinet/SupportController.php"

# ---------- ADMIN: простые контроллеры (только index) ----------
declare -A ADMIN_SIMPLE=(
  [SiteEditsController]="site-edits"
  [ReportsController]="reports"
  [BillingController]="billing"
  [SupportController]="support"
  [UsersController]="users"
  [RolesController]="roles"
  [IntegrationsController]="integrations"
  [SettingsController]="settings"
  [AuditController]="audit"
  [ProfileController]="profile"
  [NotificationsController]="notifications"
)

for ctrl in "${!ADMIN_SIMPLE[@]}"; do
  file="app/Http/Controllers/Admin/$ctrl.php"
  [ -f "$file" ] && { echo "skip $file"; continue; }
  cat > "$file" <<PHP
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class $ctrl extends Controller
{
    public function index()
    {
        return view('pages.admin.${ADMIN_SIMPLE[$ctrl]}.index');
    }
}
PHP
  echo "created $file"
done

# ---------- ADMIN: ContentFactory (kanban/calendar/show/templates/media) ----------
cat > app/Http/Controllers/Admin/ContentFactoryController.php <<'PHP'
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Demo\DemoPosts;

class ContentFactoryController extends Controller
{
    public function kanban()
    {
        return view('pages.admin.content.kanban', ['columns' => DemoPosts::byStatus()]);
    }

    public function calendar()
    {
        return view('pages.admin.content.calendar', ['posts' => DemoPosts::all()]);
    }

    public function show(int $id)
    {
        $post = collect(DemoPosts::all())->firstWhere('id', $id);
        abort_unless($post, 404);
        return view('pages.admin.content.show', compact('post'));
    }

    public function templates()
    {
        return view('pages.admin.templates.index');
    }

    public function media()
    {
        return view('pages.admin.media.index');
    }
}
PHP
echo "created app/Http/Controllers/Admin/ContentFactoryController.php"

# ---------- проверка ----------
echo
echo "=== Проверка синтаксиса ==="
find app/Http/Controllers/Cabinet app/Http/Controllers/Admin -name '*.php' \
  -exec sudo -u www-data php -l {} \; 2>/dev/null | grep -v "No syntax errors" || true

echo
echo "✅ Готово. Теперь запусти:"
echo "   sudo -u www-data php artisan route:list | head -20"