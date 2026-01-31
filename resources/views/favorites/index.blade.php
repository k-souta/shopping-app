@extends('layouts.app')
@section('content')
<div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-4 sm:mb-6">
    <h1 class="text-xl sm:text-2xl font-bold">{{ $pageTitle ?? '買い物メモ' }}</h1>
    <a href="{{ route('favorites.create', $showStarredOnly ?? false ? ['starred' => 1] : []) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700 w-fit">商品を追加</a>
</div>

@if (session('view_mode') === 'mobile')
    {{-- 携帯表示: カード一覧で見切れ防止 --}}
    <div class="product-list-cards space-y-3">
        @forelse ($favorites as $favorite)
            @php
                $cheapestShop = $favorite->shops->filter(fn($s) => $s->price_histories_min_price !== null)->sortBy('price_histories_min_price')->first();
                $linkUrl = $cheapestShop && !empty($cheapestShop->url) ? $cheapestShop->url : null;
            @endphp
            <div class="bg-white rounded-lg shadow border border-gray-200 p-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0 flex-1">
                        <form action="{{ route('favorites.toggle-star', $favorite) }}" method="POST" class="inline shrink-0" title="{{ $favorite->is_starred ? 'お気に入りから外す' : 'お気に入りに追加' }}">
                            @csrf
                            <button type="submit" class="text-base leading-none {{ $favorite->is_starred ? 'text-yellow-500' : 'text-gray-300 hover:text-yellow-400' }}">{{ $favorite->is_starred ? '★' : '☆' }}</button>
                        </form>
                        <a href="{{ route('favorites.show', $favorite) }}" class="text-indigo-600 hover:text-indigo-900 font-medium truncate">{{ $favorite->name }}</a>
                        @if ($linkUrl)
                            <a href="{{ $linkUrl }}" target="_blank" rel="noopener" class="shrink-0 inline-flex items-center rounded-md border border-gray-300 bg-white px-2 py-0.5 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50">リンク</a>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 shrink-0 text-xs">
                        <a href="{{ route('favorites.edit', $favorite) }}" class="text-indigo-600 hover:text-indigo-900">編集</a>
                        <form action="{{ route('favorites.destroy', $favorite) }}" method="POST" class="inline" onsubmit="return confirm('削除してよろしいですか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">削除</button>
                        </form>
                    </div>
                </div>
                <div class="mt-2 flex flex-wrap gap-x-3 gap-y-1 text-xs text-gray-600">
                    <span>カテゴリ: {{ $favorite->category->name }}</span>
                    @if ($cheapestShop)
                        <span>最安: {{ $cheapestShop->name }} &yen;{{ number_format($cheapestShop->price_histories_min_price) }}</span>
                    @endif
                    <span>{{ $favorite->created_at->format('Y/m/d') }}</span>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow border border-gray-200 p-6 text-center text-sm text-gray-500">
                @if ($showStarredOnly ?? false)
                    お気に入りに登録した商品がありません。「買い物メモ」一覧の☆をクリックしてお気に入りに追加できます。
                @else
                    商品がありません。追加してください。
                @endif
            </div>
        @endforelse
    </div>
@else
    {{-- PC表示: テーブル --}}
    <div class="bg-white shadow rounded-lg overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase w-10">★</th>
                <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">商品名</th>
                <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden sm:table-cell">カテゴリ</th>
                <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden md:table-cell">最安（店舗・価格）</th>
                <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase hidden lg:table-cell">登録日</th>
                <th class="px-3 sm:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">操作</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($favorites as $favorite)
                @php
                    $cheapestShop = $favorite->shops->filter(fn($s) => $s->price_histories_min_price !== null)->sortBy('price_histories_min_price')->first();
                    $linkUrl = $cheapestShop && !empty($cheapestShop->url) ? $cheapestShop->url : null;
                @endphp
                <tr>
                    <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                        <form action="{{ route('favorites.toggle-star', $favorite) }}" method="POST" class="inline" title="{{ $favorite->is_starred ? 'お気に入りから外す' : 'お気に入りに追加' }}">
                            @csrf
                            <button type="submit" class="text-lg leading-none focus:outline-none {{ $favorite->is_starred ? 'text-yellow-500' : 'text-gray-300 hover:text-yellow-400' }}">
                                {{ $favorite->is_starred ? '★' : '☆' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('favorites.show', $favorite) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">{{ $favorite->name }}</a>
                        @if ($linkUrl)
                            <a href="{{ $linkUrl }}" target="_blank" rel="noopener" class="ml-2 inline-flex items-center rounded-md border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50">リンク</a>
                        @endif
                    </td>
                    <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-600 hidden sm:table-cell">{{ $favorite->category->name }}</td>
                    <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-600 hidden md:table-cell">
                        @if ($cheapestShop)
                            {{ $cheapestShop->name }} &yen;{{ number_format($cheapestShop->price_histories_min_price) }}
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500 hidden lg:table-cell">{{ $favorite->created_at->format('Y/m/d') }}</td>
                    <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-right text-sm">
                        <a href="{{ route('favorites.edit', $favorite) }}" class="text-indigo-600 hover:text-indigo-900 mr-2 sm:mr-4">編集</a>
                        <form action="{{ route('favorites.destroy', $favorite) }}" method="POST" class="inline" onsubmit="return confirm('削除してよろしいですか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">削除</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        @if ($showStarredOnly ?? false)
                            お気に入りに登録した商品がありません。「買い物メモ」一覧の☆をクリックしてお気に入りに追加できます。
                        @else
                            商品がありません。追加してください。
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif

@if ($favorites->hasPages())
    <div class="mt-4">{{ $favorites->links() }}</div>
@endif
@endsection
