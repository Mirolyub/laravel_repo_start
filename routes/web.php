<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', fn () => view('pages.admin.dashboard-placeholder'))->name('admin.dashboard');
    Route::get('/cabinet', fn () => view('pages.cabinet.dashboard-placeholder'))->name('cabinet.dashboard');
});