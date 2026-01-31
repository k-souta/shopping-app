<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShopRequest;
use App\Http\Requests\UpdateShopRequest;
use App\Models\Favorite;
use App\Models\PriceHistory;
use App\Models\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function create(Favorite $favorite): View
    {
        $this->authorize('create', [Shop::class, $favorite]);
        return view('shops.create', compact('favorite'));
    }

    public function store(StoreShopRequest $request, Favorite $favorite): RedirectResponse
    {
        $this->authorize('create', [Shop::class, $favorite]);
        $data = $request->validated();
        $price = isset($data['price']) && $data['price'] !== '' ? (int) $data['price'] : null;
        $recordedAt = $request->filled('recorded_at') ? $request->input('recorded_at') : null;
        unset($data['price'], $data['recorded_at']);
        $shop = $favorite->shops()->create($data);
        if ($price !== null) {
            $shop->priceHistories()->create([
                'price' => $price,
                'recorded_at' => $recordedAt ? \Carbon\Carbon::parse($recordedAt) : now(),
            ]);
        }
        return redirect()->route('favorites.show', $favorite)->with('success', '店舗を登録しました。');
    }

    public function edit(Favorite $favorite, Shop $shop): View
    {
        $this->authorize('update', $shop);
        return view('shops.edit', compact('favorite', 'shop'));
    }

    public function update(UpdateShopRequest $request, Favorite $favorite, Shop $shop): RedirectResponse
    {
        $this->authorize('update', $shop);
        $shop->update($request->validated());
        return redirect()->route('favorites.show', $favorite)->with('success', '店舗を更新しました。');
    }

    public function destroy(Favorite $favorite, Shop $shop): RedirectResponse
    {
        $this->authorize('delete', $shop);
        $shop->delete();
        return redirect()->route('favorites.show', $favorite)->with('success', '店舗を削除しました。');
    }

    /**
     * 削除した店舗一覧（論理削除済みの保管場所）
     */
    public function deleted(): View
    {
        $shops = Shop::onlyTrashed()
            ->whereHas('favorite', fn ($q) => $q->where('user_id', auth()->id()))
            ->with(['favorite'])
            ->orderByDesc('deleted_at')
            ->paginate(20);

        return view('shops.deleted', compact('shops'));
    }

    /**
     * 削除した店舗を復元
     */
    public function restore(int $id): RedirectResponse
    {
        $shop = Shop::onlyTrashed()->with('favorite')->findOrFail($id);
        $this->authorize('restore', $shop);
        $shop->restore();
        return redirect()->route('shops.deleted')->with('success', '店舗を復元しました。');
    }
}
