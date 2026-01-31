<?php

namespace App\Policies;

use App\Models\Shop;
use App\Models\User;

class ShopPolicy
{
    public function viewAny(User $user, ?\App\Models\Favorite $favorite = null): bool
    {
        if ($favorite) {
            return $favorite->user_id === $user->id;
        }
        return true;
    }

    public function view(User $user, Shop $shop): bool
    {
        return $shop->favorite->user_id === $user->id;
    }

    public function create(User $user, \App\Models\Favorite $favorite): bool
    {
        return $favorite->user_id === $user->id;
    }

    public function update(User $user, Shop $shop): bool
    {
        return $shop->favorite->user_id === $user->id;
    }

    public function delete(User $user, Shop $shop): bool
    {
        return $shop->favorite->user_id === $user->id;
    }

    public function restore(User $user, Shop $shop): bool
    {
        return $shop->favorite->user_id === $user->id;
    }
}
