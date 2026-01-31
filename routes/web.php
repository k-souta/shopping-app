<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PriceHistoryController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ViewModeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('view-mode/{mode}', ViewModeController::class)->name('view-mode')->where('mode', 'mobile|desktop');

    Route::resource('categories', CategoryController::class);
    Route::get('favorites/starred', [FavoriteController::class, 'starred'])->name('favorites.starred');
    Route::post('favorites/{favorite}/toggle-star', [FavoriteController::class, 'toggleStar'])->name('favorites.toggle-star');
    Route::resource('favorites', FavoriteController::class);
    Route::resource('favorites.shops', ShopController::class)->only(['create', 'store', 'edit', 'update', 'destroy'])->scoped();
    Route::get('shops/deleted', [ShopController::class, 'deleted'])->name('shops.deleted');
    Route::post('shops/deleted/{id}/restore', [ShopController::class, 'restore'])->name('shops.restore');
    Route::resource('shops.prices', PriceHistoryController::class)->except(['show'])->parameters(['prices' => 'price'])->scoped();
});
