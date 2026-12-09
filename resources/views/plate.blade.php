@extends('layouts.app')
@use('App\Support\Menu')
@section('title', 'Keranjang')
@section('content')
<div class="wrap block">
    <p class="crumb">Beranda / Keranjang</p>
    <h1>Keranjang Pesanan</h1>
    <p class="muted intro">Cek lagi pesananmu sebelum lanjut.</p>
    <div class="split">
        <section class="panel padded">
            @include('partials.cart-lines', ['compact' => false])
            <a class="action action-outline mt-4" href="{{ route('menu.index') }}">Tambah Menu</a>
        </section>
        <aside class="panel padded">
            <h2>Ringkasan Pesanan</h2>
            <dl class="summary-list">
                <div><dt>Subtotal</dt><dd>{{ Menu::rp($total) }}</dd></div>
                <div><dt>Pengambilan</dt><dd>Ambil sendiri</dd></div>
                <div class="summary-total"><dt>Total</dt><dd>{{ Menu::rp($total) }}</dd></div>
            </dl>
            @if ($lines->isNotEmpty())<a class="action w-100" href="{{ route('plate.checkout') }}">Lanjut ke Checkout</a>@endif
        </aside>
    </div>
</div>
@endsection
