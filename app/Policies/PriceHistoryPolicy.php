<?php

namespace App\Policies;

use App\Models\PriceHistory;
use App\Models\User;

class PriceHistoryPolicy
{
    public function viewAny(User $user, ?\App\Models\Shop $shop = null): bool
    {
        if ($shop) {
            return $shop->favorite->user_id === $user->id;
        }
        return true;
    }

    public function create(User $user, \App\Models\Shop $shop): bool
    {
        return $shop->favorite->user_id === $user->id;
    }

    public function delete(User $user, PriceHistory $priceHistory): bool
    {
        return $priceHistory->shop->favorite->user_id === $user->id;
    }
}
