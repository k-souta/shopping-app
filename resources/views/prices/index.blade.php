@extends('layouts.app')
@section('content')
<div class="mb-6">
    <a href="{{ route('favorites.show', $shop->favorite) }}" class="text-indigo-600 hover:text-indigo-500">&larr; {{ $shop->favorite->name }} に戻る</a>
</div>
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">価格履歴（{{ $shop->name }}）</h1>
    <a href="{{ route('shops.prices.create', $shop) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">価格を追加</a>
</div>
<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">記録日時</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">価格</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">操作</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($priceHistories as $ph)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $ph->recorded_at->format('Y/m/d H:i') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">&yen;{{ number_format($ph->price) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                        <form action="{{ route('shops.prices.destroy', [$shop, $ph]) }}" method="POST" class="inline" onsubmit="return confirm('削除してよろしいですか？');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">削除</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-8 text-center text-gray-500">価格履歴がありません。「価格を追加」から登録してください。</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@if ($priceHistories->hasPages())
    <div class="mt-4">{{ $priceHistories->links() }}</div>
@endif
@endsection
