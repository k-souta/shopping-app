@extends('layouts.app')
@section('content')
<div class="mb-6">
    <a href="{{ route('favorites.show', $favorite) }}" class="text-indigo-600 hover:text-indigo-500">&larr; 商品詳細</a>
</div>
<h1 class="text-2xl font-bold mb-6">お気に入り商品を編集</h1>
<form action="{{ route('favorites.update', $favorite) }}" method="POST" class="max-w-md space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">商品名</label>
        <input id="name" type="text" name="name" value="{{ old('name', $favorite->name) }}" required
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700">カテゴリ</label>
        <select id="category_id" name="category_id" required class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $favorite->category_id) == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-center gap-2">
        <input id="is_starred" type="checkbox" name="is_starred" value="1" {{ old('is_starred', $favorite->is_starred) ? 'checked' : '' }}
            class="rounded border-gray-300 text-yellow-500 shadow-sm focus:ring-yellow-500">
        <label for="is_starred" class="text-sm font-medium text-gray-700 flex items-center gap-1">
            <span class="text-yellow-500 text-lg">★</span> お気に入りに追加
        </label>
    </div>
    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">更新</button>
</form>
@endsection
