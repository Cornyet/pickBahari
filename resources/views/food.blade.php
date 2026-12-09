@extends('layouts.app')
@use('App\Support\Menu')
@section('title', $item['name'])
@section('content')
@php
    $labels = ['nasi-ayam-goreng'=>'Nasi Ayam Goreng','telur-balado'=>'Telur Balado','tempe-orek'=>'Orek Tempe','es-teh-manis'=>'Es Teh Manis'];
    $descriptions = ['nasi-ayam-goreng'=>'Nasi putih, ayam goreng gurih, sambal, dan lalapan.','telur-balado'=>'Telur rebus dengan sambal balado merah yang pedas gurih.','tempe-orek'=>'Tempe iris dengan kecap manis dan bumbu gurih.','es-teh-manis'=>'Teh seduh dingin dengan gula dan es batu.'];
    $name = $labels[$item['id']] ?? $item['name'];
@endphp
<div class="wrap block">
    <p class="crumb"><a href="{{ route('home') }}">Beranda</a> / <a href="{{ route('menu.index') }}">Menu</a> / {{ $name }}</p>
    <div class="dish-detail">
        @include('partials.thumb', ['item'=>$item, 'class'=>'detail-photo'])
        <section class="panel padded">
            <p class="category">{{ in_array($item['cat'], ['hewani','nabati'], true) ? 'Lauk' : (Menu::CATEGORIES[$item['cat']] ?? $item['cat']) }}</p>
            <h1 class="mt-3">{{ $name }}</h1>
            <p class="mt-3">{{ $descriptions[$item['id']] ?? ucfirst($item['taste']).' · '.($item['spicy'] ? 'Pedas '.$item['spicy'].'/3' : 'Tidak pedas') }}</p>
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
            @foreach($labels as $slug=>$label)
                @if($slug !== $item['id'] && Menu::find($slug))<a class="action action-outline" href="{{ route('menu.show', $slug) }}">{{ $label }}</a>@endif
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
