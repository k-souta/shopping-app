<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFavoriteRequest;
use App\Http\Requests\UpdateFavoriteRequest;
use App\Models\Favorite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $favorites = $request->user()
            ->favorites()
            ->with(['category', 'shops' => fn ($q) => $q->withMin('priceHistories', 'price')])
            ->latest()
            ->paginate(15);

        return view('favorites.index', [
            'favorites' => $favorites,
            'pageTitle' => '買い物メモ（全商品）',
            'showStarredOnly' => false,
        ]);
    }

    /**
     * お気に入りに登録した商品のみ表示
     */
    public function starred(Request $request): View
    {
        $favorites = $request->user()
            ->favorites()
            ->where('is_starred', true)
            ->with(['category', 'shops' => fn ($q) => $q->withMin('priceHistories', 'price')])
            ->latest()
            ->paginate(15);

        return view('favorites.index', [
            'favorites' => $favorites,
            'pageTitle' => 'お気に入り',
            'showStarredOnly' => true,
        ]);
    }

    /**
     * 星のつけ外し（お気に入り登録/解除）
     */
    public function toggleStar(Favorite $favorite): RedirectResponse
    {
        $this->authorize('update', $favorite);
        $favorite->update(['is_starred' => !$favorite->is_starred]);
        $message = $favorite->is_starred ? 'お気に入りに追加しました。' : 'お気に入りから外しました。';
        $from = request()->headers->get('referer') ? (str_contains(request()->headers->get('referer'), '/favorites/starred') ? 'starred' : 'index') : 'index';
        if ($from === 'starred') {
            return redirect()->route('favorites.starred')->with('success', $message);
        }
        return redirect()->route('favorites.index')->with('success', $message);
    }

    public function create(Request $request): View
    {
        $categories = $request->user()->categories()->orderBy('name')->get();
        $defaultStarred = $request->boolean('starred');
        return view('favorites.create', compact('categories', 'defaultStarred'));
    }

    public function store(StoreFavoriteRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $favoriteData = collect($data)->only(['name', 'category_id'])->all();
        $favoriteData['is_starred'] = $request->boolean('is_starred');
        $favoriteData['user_id'] = $request->user()->id;

        $favorite = $request->user()->favorites()->create($favoriteData);

        if ($request->filled('shop_name')) {
            $shop = $favorite->shops()->create([
                'name' => $request->shop_name,
                'url' => $request->shop_url,
                'latitude' => $request->shop_latitude,
                'longitude' => $request->shop_longitude,
            ]);
            if ($request->filled('shop_price')) {
                $shop->priceHistories()->create([
                    'price' => $request->shop_price,
                    'recorded_at' => $request->shop_recorded_at,
                ]);
            }
        }

        return redirect()->route('favorites.index')->with('success', 'お気に入り商品を登録しました。');
    }

    public function show(Favorite $favorite): View
    {
        $this->authorize('view', $favorite);
        $favorite->load(['shops' => fn ($q) => $q->with('latestPriceHistory')->withMin('priceHistories', 'price')]);
        return view('favorites.show', compact('favorite'));
    }

    public function edit(Request $request, Favorite $favorite): View
    {
        $this->authorize('update', $favorite);
        $categories = $request->user()->categories()->orderBy('name')->get();
        return view('favorites.edit', compact('favorite', 'categories'));
    }

    public function update(UpdateFavoriteRequest $request, Favorite $favorite): RedirectResponse
    {
        $this->authorize('update', $favorite);
        $data = $request->validated();
        $data['is_starred'] = $request->boolean('is_starred');
        $favorite->update($data);
        return redirect()->route('favorites.show', $favorite)->with('success', 'お気に入り商品を更新しました。');
    }

    public function destroy(Favorite $favorite): RedirectResponse
    {
        $this->authorize('delete', $favorite);
        $favorite->delete();
        return redirect()->route('favorites.index')->with('success', 'お気に入り商品を削除しました。');
    }
}
