@extends('layouts.app')
@section('content')
<div class="mb-6">
    <a href="{{ route('favorites.index') }}" class="text-indigo-600 hover:text-indigo-500">&larr; お気に入り一覧</a>
</div>
<h1 class="text-2xl font-bold mb-6">削除した店舗（保管一覧）</h1>
<p class="text-sm text-gray-500 mb-4">論理削除した店舗はここに表示されます。必要に応じて復元できます。</p>
<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">店舗名</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">お気に入り商品</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">削除日時</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">操作</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($shops as $shop)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $shop->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $shop->favorite->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $shop->deleted_at?->format('Y/m/d H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                        <form action="{{ route('shops.restore', $shop->id) }}" method="POST" class="inline" onsubmit="return confirm('この店舗を復元しますか？');">
                            @csrf
                            <button type="submit" class="text-indigo-600 hover:text-indigo-900">復元</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">削除した店舗はありません。</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@if ($shops->hasPages())
    <div class="mt-4">{{ $shops->links() }}</div>
@endif
@endsection
