<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shop extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['favorite_id', 'name', 'url', 'latitude', 'longitude'];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function favorite(): BelongsTo
    {
        return $this->belongsTo(Favorite::class);
    }

    public function priceHistories(): HasMany
    {
        return $this->hasMany(PriceHistory::class, 'shop_id');
    }

    /** ルート scoped バインディング用（prices = priceHistories） */
    public function prices(): HasMany
    {
        return $this->priceHistories();
    }

    /** 最新1件の価格履歴（recorded_at 降順） */
    public function latestPriceHistory()
    {
        return $this->hasOne(PriceHistory::class, 'shop_id')->latestOfMany('recorded_at');
    }
}
