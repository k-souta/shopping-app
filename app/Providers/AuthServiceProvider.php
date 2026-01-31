<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Favorite;
use App\Models\PriceHistory;
use App\Models\Shop;
use App\Policies\CategoryPolicy;
use App\Policies\FavoritePolicy;
use App\Policies\PriceHistoryPolicy;
use App\Policies\ShopPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Category::class => CategoryPolicy::class,
        Favorite::class => FavoritePolicy::class,
        Shop::class => ShopPolicy::class,
        PriceHistory::class => PriceHistoryPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
