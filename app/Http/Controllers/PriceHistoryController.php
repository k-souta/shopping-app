<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePriceHistoryRequest;
use App\Models\PriceHistory;
use App\Models\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PriceHistoryController extends Controller
{
    public function index(Shop $shop): View
    {
        $this->authorize('viewAny', [PriceHistory::class, $shop]);
        $shop->load('favorite');
        $priceHistories = $shop->priceHistories()->orderByDesc('recorded_at')->paginate(20);
        return view('prices.index', compact('shop', 'priceHistories'));
    }

    public function create(Shop $shop): View
    {
        $this->authorize('create', [PriceHistory::class, $shop]);
        return view('prices.create', compact('shop'));
    }

    public function store(StorePriceHistoryRequest $request, Shop $shop): RedirectResponse
    {
        $this->authorize('create', [PriceHistory::class, $shop]);
        $shop->priceHistories()->create($request->validated());
        return redirect()->route('shops.prices.index', $shop)->with('success', '価格履歴を追加しました。');
    }

    public function destroy(Shop $shop, PriceHistory $price): RedirectResponse
    {
        $this->authorize('delete', $price);
        $price->delete();
        return redirect()->route('shops.prices.index', $shop)->with('success', '価格履歴を削除しました。');
    }
}
