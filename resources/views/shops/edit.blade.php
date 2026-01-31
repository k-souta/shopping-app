@extends('layouts.app')
@section('content')
@php
    $lat = $shop->latitude !== null && $shop->latitude !== '' ? (float) $shop->latitude : 35.6812;
    $lng = $shop->longitude !== null && $shop->longitude !== '' ? (float) $shop->longitude : 139.7671;
@endphp
<div class="mb-6">
    <a href="{{ route('favorites.show', $favorite) }}" class="text-indigo-600 hover:text-indigo-500">&larr; {{ $favorite->name }} に戻る</a>
</div>
<h1 class="text-2xl font-bold mb-6">店舗を編集（{{ $shop->name }}）</h1>
<form action="{{ route('favorites.shops.update', [$favorite, $shop]) }}" method="POST" class="space-y-4" id="shop-form">
    @csrf
    @method('PUT')
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">店舗名</label>
        <input id="name" type="text" name="name" value="{{ old('name', $shop->name) }}" required
            class="mt-1 block w-full max-w-md rounded-md border border-gray-300 px-3 py-2 shadow-sm">
    </div>
    <div>
        <label for="url" class="block text-sm font-medium text-gray-700">リンク先（任意）</label>
        <input id="url" type="url" name="url" value="{{ old('url', $shop->url) }}" placeholder="https://..."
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
            <input id="latitude" type="text" name="latitude" value="{{ old('latitude', $shop->latitude) }}" readonly
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm bg-gray-50">
        </div>
        <div>
            <label for="longitude" class="block text-sm font-medium text-gray-700">経度</label>
            <input id="longitude" type="text" name="longitude" value="{{ old('longitude', $shop->longitude) }}" readonly
                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm bg-gray-50">
        </div>
    </div>
    <div class="max-w-2xl">
        <label class="block text-sm font-medium text-gray-700 mb-2">地図で位置をクリックすると緯度・経度が入力されます（登録済みの位置にマーカーを表示）</label>
        <div id="shop-map" class="w-full rounded-lg border border-gray-300" style="height: 20rem; min-height: 20rem;"></div>
    </div>
    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow hover:bg-indigo-700">更新</button>
</form>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var lat = {{ json_encode($lat) }};
    var lng = {{ json_encode($lng) }};
    var mapEl = document.getElementById('shop-map');
    if (!mapEl) return;
    var map = L.map(mapEl).setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    var marker = L.marker([lat, lng]).addTo(map);
    var msgEl = document.getElementById('geocode-message');

    map.on('click', function(e) {
        map.removeLayer(marker);
        marker = L.marker(e.latlng).addTo(map);
        document.getElementById('latitude').value = e.latlng.lat.toFixed(7);
        document.getElementById('longitude').value = e.latlng.lng.toFixed(7);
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
                var newLat = parseFloat(data[0].lat);
                var newLng = parseFloat(data[0].lon);
                map.setView([newLat, newLng], 16);
                map.removeLayer(marker);
                marker = L.marker([newLat, newLng]).addTo(map);
                document.getElementById('latitude').value = newLat.toFixed(7);
                document.getElementById('longitude').value = newLng.toFixed(7);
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
