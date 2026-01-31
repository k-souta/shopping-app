<?php

namespace App\Providers;

use App\Models\PriceHistory;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Route::bind('price', fn ($value) => PriceHistory::findOrFail($value));
    }
}
