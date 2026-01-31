@extends('layouts.app')
@section('content')
<div class="mb-6">
    <a href="{{ route('shops.prices.index', $shop) }}" class="text-indigo-600 hover:text-indigo-500">&larr; 価格履歴一覧（{{ $shop->name }}）</a>
</div>
<h1 class="text-2xl font-bold mb-6">価格を追加（{{ $shop->name }}）</h1>
<form action="{{ route('shops.prices.store', $shop) }}" method="POST" class="max-w-md space-y-4">
    @csrf
    <div>
        <label for="price" class="block text-sm font-medium text-gray-700">価格（円）</label>
        <input id="price" type="number" name="price" value="{{ old('price') }}" min="0" required
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <div>
        <label for="recorded_at" class="block text-sm font-medium text-gray-700">記録日時</label>
        <input id="recorded_at" type="datetime-local" name="recorded_at" value="{{ old('recorded_at', now()->format('Y-m-d\TH:i')) }}" required
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">登録</button>
</form>
@endsection
