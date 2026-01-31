@extends('layouts.guest')
@section('title', 'ログイン')
@section('content')
<h2 class="text-lg font-medium text-gray-900 mb-6">ログイン</h2>
<form method="POST" action="{{ route('login') }}" class="space-y-6">
    @csrf
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">メールアドレス</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <div>
        <label for="password" class="block text-sm font-medium text-gray-700">パスワード</label>
        <input id="password" type="password" name="password" required
            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <div class="flex items-center">
        <input id="remember" type="checkbox" name="remember"
            class="rounded border-gray-300 text-indigo-600 shadow-sm">
        <label for="remember" class="ml-2 text-sm text-gray-600">ログイン状態を保持</label>
    </div>
    <div class="flex items-center justify-between">
        <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">ログイン</button>
        <a href="{{ route('register') }}" class="text-sm text-indigo-600 hover:text-indigo-500">新規登録</a>
    </div>
</form>
@endsection
