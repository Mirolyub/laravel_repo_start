<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Cabinet as Cabinet;

Route::middleware(['auth'])->prefix('cabinet')->name('cabinet.')->group(function () {
    Route::get('/', [Cabinet\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/onboarding', [Cabinet\DashboardController::class, 'onboarding'])->name('onboarding');

    // Отзывы
    Route::get('/reviews',        [Cabinet\ReviewsController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/{id}',   [Cabinet\ReviewsController::class, 'show'])->name('reviews.show');
    Route::post('/reviews/{id}/approve', [Cabinet\ReviewsController::class, 'approve'])->name('reviews.approve');
    Route::post('/reviews/{id}/reject',  [Cabinet\ReviewsController::class, 'reject'])->name('reviews.reject');

    // Контент
    Route::get('/content',              [Cabinet\ContentController::class, 'calendar'])->name('content.calendar');
    Route::get('/content/pending',      [Cabinet\ContentController::class, 'pending'])->name('content.pending');
    Route::get('/content/posts/{id}',   [Cabinet\ContentController::class, 'show'])->name('content.show');
    Route::get('/content/templates',    [Cabinet\ContentController::class, 'templates'])->name('content.templates');
    Route::get('/content/media',        [Cabinet\ContentController::class, 'media'])->name('content.media');
    Route::get('/content/published',    [Cabinet\ContentController::class, 'published'])->name('content.published');

    // Отчёты
    Route::get('/reports',       [Cabinet\ReportsController::class, 'index'])->name('reports.index');
    Route::get('/reports/{id}',  [Cabinet\ReportsController::class, 'show'])->name('reports.show');

    // Правки сайта
    Route::get('/site-edits',        [Cabinet\SiteEditsController::class, 'index'])->name('site-edits.index');
    Route::get('/site-edits/create', [Cabinet\SiteEditsController::class, 'create'])->name('site-edits.create');
    Route::get('/site-edits/{id}',   [Cabinet\SiteEditsController::class, 'show'])->name('site-edits.show');

    // Биллинг
    Route::get('/billing',        [Cabinet\BillingController::class, 'index'])->name('billing.index');
    Route::get('/billing/result', [Cabinet\BillingController::class, 'result'])->name('billing.result');

    // Команда / интеграции / запросы отзывов / поддержка / уведомления / профиль
    Route::get('/team',            [Cabinet\TeamController::class, 'index'])->name('team.index');
    Route::get('/integrations',    [Cabinet\IntegrationsController::class, 'index'])->name('integrations.index');
    Route::get('/review-requests', [Cabinet\ReviewRequestsController::class, 'index'])->name('review-requests.index');
    Route::get('/support',         [Cabinet\SupportController::class, 'index'])->name('support.index');
    Route::get('/support/{id}',    [Cabinet\SupportController::class, 'show'])->name('support.show');
    Route::get('/notifications',   [Cabinet\NotificationsController::class, 'index'])->name('notifications.index');
    Route::get('/profile',         [Cabinet\ProfileController::class, 'index'])->name('profile.index');
});