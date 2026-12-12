<?php

use App\Http\Controllers\Front\CatalogController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\TrackingController;
use App\Http\Controllers\LocaleSwitchController;
use Illuminate\Support\Facades\Route;
use Melbedran\Multira\Facades\Multira;

Route::get('/locale/{locale}', LocaleSwitchController::class)->name('locale.switch');

Multira::routes(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
    Route::post('/tracking', [TrackingController::class, 'search'])->name('tracking.search');

    // Public store catalog (no login)
    Route::get('/store', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/store/{product}', [CatalogController::class, 'show'])->name('catalog.show');
});
require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/user.php';
