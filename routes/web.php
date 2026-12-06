<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthPageController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\UiKitController;
use App\Http\Controllers\QrController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

// Юридические страницы
Route::get('/privacy', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/offer',   [LegalController::class, 'offer'])->name('legal.offer');
Route::get('/consent', [LegalController::class, 'consent'])->name('legal.consent');

// QR-страница
Route::get('/q/{code}', [QrController::class, 'show'])->name('qr.show');

// UI-кит (без auth, с noindex)
Route::get('/ui-kit', UiKitController::class)->name('ui-kit');

// Форма заявки (POST) — обработчик демо-режима
Route::post('/lead', [LandingController::class, 'storeLead'])->name('landing.lead');

// Страницы авторизации (GET рисуем мы, POST остаётся на Fortify)
Route::get('/login',           [AuthPageController::class, 'login'])->name('login');
Route::get('/register',        [AuthPageController::class, 'register'])->name('register');
Route::get('/forgot-password', [AuthPageController::class, 'forgot'])->name('password.request');
Route::get('/reset-password/{token}', [AuthPageController::class, 'reset'])->name('password.reset');
Route::get('/invite/{token}',  [AuthPageController::class, 'invite'])->name('invite');

// Защищённые зоны подключаются отдельно
require __DIR__ . '/cabinet.php';
require __DIR__ . '/admin.php';