@extends('layouts.app')
@section('content')
<div class="mb-6">
    <a href="{{ route('favorites.index') }}" class="text-indigo-600 hover:text-indigo-500">&larr; お気に入り一覧</a>
</div>
<h1 class="text-2xl font-bold mb-6">お気に入り商品を追加</h1>
<form action="{{ route('favorites.store') }}" method="POST" class="space-y-6" id="favorite-form">
    @csrf
    <div class="space-y-4 max-w-md">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">商品名</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
        </div>
        <div>
            <label for="category_id" class="block text-sm font-medium text-gray-700">カテゴリ</label>
            <select id="category_id" name="category_id" required class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
                <option value="">選択してください</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2">
            <input id="is_starred" type="checkbox" name="is_starred" value="1" {{ old('is_starred', $defaultStarred ?? false) ? 'checked' : '' }}
                class="rounded border-gray-300 text-yellow-500 shadow-sm focus:ring-yellow-500">
            <label for="is_starred" class="text-sm font-medium text-gray-700 flex items-center gap-1">
                <span class="text-yellow-500 text-lg">★</span> お気に入りに追加
            </label>
        </div>
    </div>

    <div class="border-t border-gray-200 pt-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-2">最初の店舗を登録（任意）</h2>
        <p class="text-sm text-gray-500 mb-4">商品を購入した店舗の位置と価格を一緒に登録できます。</p>
        <div class="space-y-4 max-w-md">
            <div>
                <label for="shop_name" class="block text-sm font-medium text-gray-700">店舗名</label>
                <input id="shop_name" type="text" name="shop_name" value="{{ old('shop_name') }}"
                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm"
                    placeholder="例: 〇〇スーパー 〇〇店">
            </div>
            <div>
                <label for="shop_url" class="block text-sm font-medium text-gray-700">リンク先（任意）</label>
                <input id="shop_url" type="url" name="shop_url" value="{{ old('shop_url') }}" placeholder="https://..."
                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
            </div>
            <div class="max-w-md">
                <label for="shop_address" class="block text-sm font-medium text-gray-700">住所で検索（任意）</label>
                <div class="mt-1 flex gap-2">
                    <input id="shop_address" type="text" placeholder="例: 東京都渋谷区道玄坂1-1-1"
                        class="block flex-1 rounded-md border border-gray-300 px-3 py-2 shadow-sm">
                    <button type="button" id="btn-shop-geocode" class="rounded-md bg-gray-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-gray-700">地図で表示</button>
                </div>
                <p id="shop-geocode-message" class="mt-1 text-sm text-gray-500 hidden"></p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="shop_latitude" class="block text-sm font-medium text-gray-700">緯度（地図クリックで自動入力）</label>
                    <input id="shop_latitude" type="text" name="shop_latitude" value="{{ old('shop_latitude') }}" readonly
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm bg-gray-50">
                </div>
                <div>
                    <label for="shop_longitude" class="block text-sm font-medium text-gray-700">経度</label>
                    <input id="shop_longitude" type="text" name="shop_longitude" value="{{ old('shop_longitude') }}" readonly
                        class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm bg-gray-50">
                </div>
            </div>
        </div>
        <div class="mt-4 max-w-2xl">
            <label class="block text-sm font-medium text-gray-700 mb-2">地図で位置をクリックすると緯度・経度が入力されます</label>
            <div id="map" class="w-full h-80 rounded-lg border border-gray-300"></div>
        </div>
        <div class="mt-4 space-y-4 max-w-md">
            <div>
                <label for="shop_price" class="block text-sm font-medium text-gray-700">価格（円・任意）</label>
                <input id="shop_price" type="number" name="shop_price" value="{{ old('shop_price') }}" min="0"
                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm"
                    placeholder="例: 298">
            </div>
            <div>
                <label for="shop_recorded_at" class="block text-sm font-medium text-gray-700">記録日時（価格を入力した場合）</label>
                <input id="shop_recorded_at" type="datetime-local" name="shop_recorded_at" value="{{ old('shop_recorded_at', now()->format('Y-m-d\TH:i')) }}"
                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
            </div>
        </div>
    </div>

    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">登録</button>
</form>
<p class="mt-4 text-sm text-gray-500">カテゴリがない場合は <a href="{{ route('categories.create') }}" class="text-indigo-600">カテゴリ管理</a> から先に追加してください。</p>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var map = L.map('map').setView([35.6812, 139.7671], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    var marker = null;
    var latInput = document.getElementById('shop_latitude');
    var lngInput = document.getElementById('shop_longitude');
    var msgEl = document.getElementById('shop-geocode-message');
    if (latInput.value && lngInput.value) {
        var lat = parseFloat(latInput.value);
        var lng = parseFloat(lngInput.value);
        marker = L.marker([lat, lng]).addTo(map);
        map.setView([lat, lng], 15);
    }
    map.on('click', function(e) {
        if (marker) map.removeLayer(marker);
        marker = L.marker(e.latlng).addTo(map);
        latInput.value = e.latlng.lat.toFixed(7);
        lngInput.value = e.latlng.lng.toFixed(7);
    });
    document.getElementById('btn-shop-geocode').addEventListener('click', function() {
        var address = document.getElementById('shop_address').value.trim();
        if (!address) { msgEl.textContent = '住所を入力してください。'; msgEl.classList.remove('hidden'); return; }
        msgEl.textContent = '検索中...';
        msgEl.classList.remove('hidden');
        fetch('https://nominatim.openstreetmap.org/search?q=' + encodeURIComponent(address) + '&format=json&limit=1', {
            headers: { 'Accept': 'application/json', 'Accept-Language': 'ja', 'User-Agent': 'ShoppingApp/1.0' }
        }).then(function(r) { return r.json(); }).then(function(data) {
            if (data && data[0]) {
                var lat = parseFloat(data[0].lat);
                var lon = parseFloat(data[0].lon);
                map.setView([lat, lon], 16);
                if (marker) map.removeLayer(marker);
                marker = L.marker([lat, lon]).addTo(map);
                latInput.value = lat.toFixed(7);
                lngInput.value = lon.toFixed(7);
                msgEl.textContent = '';
            } else {
                msgEl.textContent = '該当する場所が見つかりませんでした。';
            }
        }).catch(function() {
            msgEl.textContent = '検索に失敗しました。';
        });
    });
});
</script>
@endsection
