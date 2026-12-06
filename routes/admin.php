<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin as Admin;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/leads',      [Admin\LeadsController::class, 'index'])->name('leads.index');
    Route::get('/leads/{id}', [Admin\LeadsController::class, 'show'])->name('leads.show');

    Route::get('/clinics',       [Admin\ClinicsController::class, 'index'])->name('clinics.index');
    Route::get('/clinics/{id}',  [Admin\ClinicsController::class, 'show'])->name('clinics.show');

    Route::get('/reviews',       [Admin\ReviewsInboxController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/{id}',  [Admin\ReviewsInboxController::class, 'show'])->name('reviews.show');

    Route::get('/content',       [Admin\ContentFactoryController::class, 'kanban'])->name('content.kanban');
    Route::get('/content/calendar', [Admin\ContentFactoryController::class, 'calendar'])->name('content.calendar');
    Route::get('/content/posts/{id}', [Admin\ContentFactoryController::class, 'show'])->name('content.show');
    Route::get('/templates',     [Admin\ContentFactoryController::class, 'templates'])->name('templates.index');
    Route::get('/media',         [Admin\ContentFactoryController::class, 'media'])->name('media.index');

    Route::get('/site-edits',    [Admin\SiteEditsController::class, 'index'])->name('site-edits.index');
    Route::get('/reports',       [Admin\ReportsController::class, 'index'])->name('reports.index');
    Route::get('/billing',       [Admin\BillingController::class, 'index'])->name('billing.index');
    Route::get('/support',       [Admin\SupportController::class, 'index'])->name('support.index');
    Route::get('/users',         [Admin\UsersController::class, 'index'])->name('users.index');
    Route::get('/roles',         [Admin\RolesController::class, 'index'])->name('roles.index');
    Route::get('/integrations',  [Admin\IntegrationsController::class, 'index'])->name('integrations.index');
    Route::get('/settings',      [Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::get('/audit',         [Admin\AuditController::class, 'index'])->name('audit.index');
    Route::get('/profile',       [Admin\ProfileController::class, 'index'])->name('profile.index');
    Route::get('/notifications', [Admin\NotificationsController::class, 'index'])->name('notifications.index');
});