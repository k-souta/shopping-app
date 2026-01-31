@extends('layouts.app')
@section('content')
<div class="mb-6">
    <a href="{{ route('favorites.show', $favorite) }}" class="text-indigo-600 hover:text-indigo-500">&larr; {{ $favorite->name }} に戻る</a>
</div>
<h1 class="text-2xl font-bold mb-6">店舗を追加（{{ $favorite->name }}）</h1>
<form action="{{ route('favorites.shops.store', $favorite) }}" method="POST" class="space-y-4" id="shop-form">
    @csrf
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">店舗名</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required
            class="mt-1 block w-full max-w-md rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <div>
        <label for="url" class="block text-sm font-medium text-gray-700">リンク先（任意）</label>
        <input id="url" type="url" name="url" value="{{ old('url') }}" placeholder="https://..."
            class="mt-1 block w-full max-w-md rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <div class="max-w-md">
        <label for="address" class="block text-sm font-medium text-gray-700">住所で検索（任意）</label>
        <div class="mt-1 flex gap-2">
            <input id="address" type="text" placeholder="例: 東京都渋谷区道玄坂1-1-1"
                class="block flex-1 rounded-md border border-gray-300 px-3 py-2 shadow-sm">
            <button type="button" id="btn-geocode" class="rounded-md bg-gray-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-gray-700">地図で表示</button>
        </div>
        <p id="geocode-message" class="mt-1 text-sm text-gray-500 hidden"></p>
    </div>
    <div class="grid grid-cols-2 gap-4 max-w-md">
        <div>
            <label for="latitude" class="block text-sm font-medium text-gray-700">緯度（地図クリックで自動入力）</label>
            <input id="latitude" type="text" name="latitude" value="{{ old('latitude') }}" readonly
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm bg-gray-50">
        </div>
        <div>
            <label for="longitude" class="block text-sm font-medium text-gray-700">経度</label>
            <input id="longitude" type="text" name="longitude" value="{{ old('longitude') }}" readonly
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm bg-gray-50">
        </div>
    </div>
    <div class="max-w-2xl">
        <label class="block text-sm font-medium text-gray-700 mb-2">地図で位置をクリックすると緯度・経度が入力されます</label>
        <div id="map" class="w-full h-80 rounded-lg border border-gray-300"></div>
    </div>
    <div class="border-t border-gray-200 pt-4 mt-4">
        <h3 class="text-sm font-medium text-gray-700 mb-2">初期価格（任意）</h3>
        <p class="text-xs text-gray-500 mb-2">店舗登録と同時に価格を1件登録できます。空欄の場合は後から「価格履歴」で追加できます。</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-md">
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700">金額（円）</label>
                <input id="price" type="number" name="price" value="{{ old('price') }}" min="0" step="1" placeholder="例: 1980"
                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
            </div>
            <div>
                <label for="recorded_at" class="block text-sm font-medium text-gray-700">記録日</label>
                <input id="recorded_at" type="date" name="recorded_at" value="{{ old('recorded_at', date('Y-m-d')) }}"
                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm">
            </div>
        </div>
    </div>
    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">登録</button>
</form>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var map = L.map('map').setView([35.6812, 139.7671], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    var marker = null;
    var latInput = document.getElementById('latitude');
    var lngInput = document.getElementById('longitude');
    var msgEl = document.getElementById('geocode-message');

    map.on('click', function(e) {
        if (marker) map.removeLayer(marker);
        marker = L.marker(e.latlng).addTo(map);
        latInput.value = e.latlng.lat.toFixed(7);
        lngInput.value = e.latlng.lng.toFixed(7);
    });

    document.getElementById('btn-geocode').addEventListener('click', function() {
        var address = document.getElementById('address').value.trim();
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
