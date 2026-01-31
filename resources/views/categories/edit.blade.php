@extends('layouts.app')
@section('content')
<div class="mb-6">
    <a href="{{ route('categories.index') }}" class="text-indigo-600 hover:text-indigo-500">&larr; カテゴリ一覧</a>
</div>
<h1 class="text-2xl font-bold mb-6">カテゴリを編集</h1>
<form action="{{ route('categories.update', $category) }}" method="POST" class="max-w-md space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">カテゴリ名</label>
        <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">更新</button>
</form>
@endsection
