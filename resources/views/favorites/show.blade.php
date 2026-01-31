@extends('layouts.app')
@section('content')
<div class="mb-6 flex justify-between items-center">
    <a href="{{ route('favorites.index') }}" class="text-indigo-600 hover:text-indigo-500">&larr; お気に入り一覧</a>
    <div>
        <a href="{{ route('favorites.edit', $favorite) }}" class="text-indigo-600 hover:text-indigo-900 mr-4">編集</a>
        <form action="{{ route('favorites.destroy', $favorite) }}" method="POST" class="inline" onsubmit="return confirm('削除してよろしいですか？');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-600 hover:text-red-900">削除</button>
        </form>
    </div>
</div>
<h1 class="text-2xl font-bold mb-2">{{ $favorite->name }}</h1>
<p class="text-gray-600 mb-6">カテゴリ: {{ $favorite->category->name }}</p>

<div class="flex justify-between items-center mb-4">
    <h2 class="text-lg font-semibold">店舗候補</h2>
    <a href="{{ route('favorites.shops.create', $favorite) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">追加</a>
</div>
<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">店舗名</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">最新価格</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">最安値</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">操作</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($favorite->shops as $shop)
                <tr>
                    <td class="px-6 py-4">
                        <a href="{{ route('favorites.shops.edit', [$favorite, $shop]) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">{{ $shop->name }}</a>
                        @if ($shop->url)
                            <a href="{{ $shop->url }}" target="_blank" rel="noopener" class="ml-2 inline-flex items-center rounded-md border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700 shadow-sm hover:bg-gray-50">リンク</a>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if ($shop->latestPriceHistory)
                            &yen;{{ number_format($shop->latestPriceHistory->price) }} <span class="text-gray-500">({{ $shop->latestPriceHistory->recorded_at->format('Y/m/d') }})</span>
                        @else
                            <span class="text-gray-400">未登録</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if ($shop->price_histories_min_price !== null)
                            &yen;{{ number_format($shop->price_histories_min_price) }}
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                        <a href="{{ route('shops.prices.index', $shop) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">価格履歴</a>
                        <a href="{{ route('favorites.shops.edit', [$favorite, $shop]) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">編集</a>
                        <form action="{{ route('favorites.shops.destroy', [$favorite, $shop]) }}" method="POST" class="inline" onsubmit="return confirm('削除してよろしいですか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">削除</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">店舗がありません。「追加」から登録してください。</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
