<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? '買い物メモ' }} - {{ config('app.name', '商品お気に入り管理') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* 携帯表示モード時: ナビ・メインを狭くしてスマホ風に */
        body.view-mode-mobile nav .view-mode-container { max-width: 28rem; margin-left: auto; margin-right: auto; }
        body.view-mode-mobile main .view-mode-container { max-width: 28rem; margin-left: auto; margin-right: auto; font-size: 0.8125rem; }
        /* 携帯表示モード時: 一番上（ナビ）をコンパクトに */
        body.view-mode-mobile nav .nav-inner { min-height: 2.25rem; height: auto; padding-top: 0.375rem; padding-bottom: 0.375rem; }
        body.view-mode-mobile nav .nav-links a { font-size: 0.6875rem; padding: 0.25rem 0.5rem; }
        body.view-mode-mobile nav .nav-right span { font-size: 0.6875rem; max-width: 4rem; }
        body.view-mode-mobile nav .nav-right .view-toggle a { font-size: 0.625rem; padding: 0.125rem 0.375rem; }
        body.view-mode-mobile nav .nav-right button { font-size: 0.6875rem; padding: 0.125rem 0.375rem; }
        body.view-mode-mobile nav #nav-toggle svg { width: 1.125rem; height: 1.125rem; }
        body.view-mode-mobile nav .nav-links.open a { font-size: 0.75rem; padding: 0.5rem 0.75rem; }
        /* 携帯表示モード時: メイン内のテキストを小さく（商品追加ボタンはそのまま） */
        body.view-mode-mobile main .view-mode-container table { font-size: 0.75rem; }
        body.view-mode-mobile main .view-mode-container table th,
        body.view-mode-mobile main .view-mode-container table td { padding: 0.375rem 0.5rem; }
        body.view-mode-mobile main .view-mode-container > .rounded-md { font-size: 0.75rem; padding: 0.5rem 0.75rem; }
        /* 商品追加ボタンなど主なCTAはそのまま */
        body.view-mode-mobile main .view-mode-container a.bg-indigo-600,
        body.view-mode-mobile main .view-mode-container button.bg-indigo-600 { font-size: 0.875rem; }
        /* ナビの開閉 */
        @media (max-width: 640px) {
            nav .nav-links { display: none; }
            nav .nav-links.open { display: flex; flex-direction: column; position: absolute; top: 100%; left: 0; right: 0; background: white; border-bottom: 1px solid #e5e7eb; padding: 0.5rem; z-index: 50; }
            nav .nav-links.open a { padding: 0.75rem 1rem; border-bottom: 1px solid #f3f4f6; }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased {{ session('view_mode') === 'mobile' ? 'view-mode-mobile' : '' }}">
    <nav class="bg-white border-b border-gray-200 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 view-mode-container">
            <div class="nav-inner flex justify-between items-center h-14 sm:h-16 min-h-[3rem]">
                <div class="flex items-center gap-1 sm:gap-2">
                    <button type="button" id="nav-toggle" class="sm:hidden p-1.5 sm:p-2 rounded-md text-gray-600 hover:bg-gray-100" aria-label="メニュー">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div id="nav-links" class="nav-links flex flex-wrap items-center gap-x-1">
                        <a href="{{ route('favorites.index') }}" class="inline-flex items-center px-3 py-2 text-gray-700 font-medium rounded hover:bg-gray-100 text-sm">買い物メモ</a>
                        <a href="{{ route('favorites.starred') }}" class="inline-flex items-center px-3 py-2 text-sm text-gray-500 hover:text-gray-700 rounded hover:bg-gray-100">お気に入り</a>
                        <a href="{{ route('categories.index') }}" class="inline-flex items-center px-3 py-2 text-sm text-gray-500 hover:text-gray-700 rounded hover:bg-gray-100">カテゴリ</a>
                        <a href="{{ route('shops.deleted') }}" class="inline-flex items-center px-3 py-2 text-sm text-gray-500 hover:text-gray-700 rounded hover:bg-gray-100">削除した店舗</a>
                    </div>
                </div>
                <div class="nav-right flex items-center gap-1 sm:gap-4 shrink-0">
                    <span class="text-xs sm:text-sm text-gray-600 truncate max-w-[100px] sm:max-w-none">{{ auth()->user()->name }}</span>
                    <div class="view-toggle flex items-center gap-0.5">
                        <a href="{{ route('view-mode', 'desktop') }}" class="px-2 py-1 rounded text-xs {{ session('view_mode') !== 'mobile' ? 'bg-gray-200 font-medium' : 'text-gray-500 hover:bg-gray-100' }}" title="PC表示">PC</a>
                        <a href="{{ route('view-mode', 'mobile') }}" class="px-2 py-1 rounded text-xs {{ session('view_mode') === 'mobile' ? 'bg-gray-200 font-medium' : 'text-gray-500 hover:bg-gray-100' }}" title="携帯表示">携帯</a>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-xs sm:text-sm text-gray-500 hover:text-gray-700 px-2 py-1">ログアウト</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 view-mode-container">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-50 p-4 text-green-800 text-sm sm:text-base">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-md bg-red-50 p-4 text-red-800 text-sm sm:text-base">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 p-4 text-red-800 text-sm sm:text-base">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <script>
        document.getElementById('nav-toggle')?.addEventListener('click', function() {
            document.getElementById('nav-links').classList.toggle('open');
        });
    </script>
</body>
</html>
