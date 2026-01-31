@extends('layouts.guest')
@section('title', '新規登録')
@section('content')
<h2 class="text-lg font-medium text-gray-900 mb-6">新規登録</h2>
<form method="POST" action="{{ route('register') }}" class="space-y-6">
    @csrf
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">名前</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">メールアドレス</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <div>
        <label for="password" class="block text-sm font-medium text-gray-700">パスワード</label>
        <input id="password" type="password" name="password" required
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">パスワード（確認）</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <div class="flex items-center justify-between">
        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">登録</button>
        <a href="{{ route('login') }}" class="text-sm text-indigo-600 hover:text-indigo-500">ログイン</a>
    </div>
</form>
@endsection
