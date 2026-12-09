@extends('layouts.app')
@use('App\Support\Menu')
@section('title', $item['name'])
@section('content')
@php
    $name = $item['name'];
    $others = Menu::featured()->forget($item['id'])->take(4);
@endphp
<div class="wrap block">
    <p class="crumb"><a href="{{ route('home') }}">Beranda</a> / <a href="{{ route('menu.index') }}">Menu</a> / {{ $name }}</p>
    <div class="dish-detail">
        @include('partials.thumb', ['item'=>$item, 'class'=>'detail-photo'])
        <section class="panel padded">
            <p class="category">{{ in_array($item['cat'], ['hewani','nabati'], true) ? 'Lauk' : (Menu::CATEGORIES[$item['cat']] ?? $item['cat']) }}</p>
            <h1 class="mt-3">{{ $name }}</h1>
            <p class="mt-3">{{ $item['description'] ?: ucfirst($item['taste']).' · '.($item['spicy'] ? 'Pedas '.$item['spicy'].'/3' : 'Tidak pedas') }}</p>
            <p class="price detail-price">{{ Menu::rp($item['price']) }}</p>
            <form method="POST" action="{{ route('plate.add', $item['id']) }}" data-quick="add" data-dish="{{ $name }}">
                @csrf
                <label for="quantity" class="mb-2 d-block fw-bold">Jumlah</label>
                <div class="quantity quantity-field" data-quantity>
                    <button type="button" data-delta="-1" aria-label="Kurangi jumlah">−</button>
                    <input id="quantity" type="number" name="quantity" min="1" max="30" value="1" required>
                    <button type="button" data-delta="1" aria-label="Tambah jumlah">+</button>
                </div>
                <button class="action mt-4 detail-add">Tambah ke Keranjang</button>
            </form>
        </section>
    </div>
    <section class="related">
        <h2>Menu lainnya</h2>
        <div class="actions mt-2">
            @foreach($others as $slug => $other)
                <a class="action action-outline" href="{{ route('menu.show', $slug) }}">{{ $other['name'] }}</a>
            @endforeach
        </div>
    </section>
    <details class="catalog-more nutrition-panel">
        <summary>Informasi gizi per porsi</summary>
        <p class="muted mt-3">Angka contoh untuk demo. Nilai sebenarnya bergantung pada resep dan ukuran porsi.</p>
        <dl class="summary-list">
            @foreach(['kcal'=>['Energi','kkal'],'protein_g'=>['Protein','g'],'carbs_g'=>['Karbohidrat','g'],'fat_g'=>['Lemak','g'],'fiber_g'=>['Serat','g'],'sodium_mg'=>['Natrium','mg'],'potassium_mg'=>['Kalium','mg'],'calcium_mg'=>['Kalsium','mg'],'iron_mg'=>['Zat besi','mg']] as $key=>[$label,$unit])
                <div><dt>{{ $label }}</dt><dd>{{ rtrim(rtrim(number_format($item[$key], 2, ',', '.'), '0'), ',') }} {{ $unit }}</dd></div>
            @endforeach
        </dl>
    </details>
</div>
@endsection
