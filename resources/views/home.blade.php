@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<section class="pojok-hero">
    <div class="pojok-copy">
        <h1>Makan enak,<br><em>harga merakyat.</em></h1>
        <p>Hidangan warteg rumahan yang lezat, lengkap, dan ramah di kantong.</p>
        <a class="action" href="{{ route('menu.index') }}">Lihat Menu <span aria-hidden="true">→</span></a>
    </div>
    <picture>
        <source media="(max-width:650px)" srcset="{{ asset('images/warteg-pojok/hero-mobile.webp') }}">
        <img src="{{ asset('images/warteg-pojok/hero.webp') }}" alt="Nasi, ayam goreng, tempe orek dan sambal di etalase Warteg Pojok">
    </picture>
</section>
<div class="checker" aria-hidden="true"></div>
<div class="home-market">
    <section>
        <h2>Pilih Laukmu</h2>
        <nav class="tabs" aria-label="Kategori menu">
            <a href="{{ route('menu.index') }}" aria-current="page">Semua</a>
            <a href="{{ route('menu.index', ['kategori'=>'paket']) }}">Paket Nasi</a>
            <a href="{{ route('menu.index', ['kategori'=>'lauk']) }}">Lauk</a>
            <a href="{{ route('menu.index', ['kategori'=>'minuman']) }}">Minuman</a>
        </nav>
        <div class="dish-grid">
            @foreach ($recs as $item)
                @include('partials.menu-card', ['item' => $item])
            @endforeach
        </div>
    </section>
    <aside class="home-cart panel">
        <h2>Keranjang</h2>
        <div class="home-cart-main">
            @include('partials.cart-lines', ['compact' => true])
            <div class="summary-total total-line"><strong>Total</strong><strong>{{ \App\Support\Menu::rp($total) }}</strong></div>
            <a class="action w-100" href="{{ route('plate.checkout') }}">Pesan Sekarang →</a>
        </div>
    </aside>
</div>
@endsection
