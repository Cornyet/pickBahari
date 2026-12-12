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
            <div class="actions mt-4">
                <a class="action action-outline" href="{{ route('menu.index') }}">Tambah Menu</a>
                <a class="action action-outline" href="{{ route('random.show') }}">Acak Lauk</a>
            </div>
        </section>
        <aside class="panel padded">
            <h2>Ringkasan Pesanan</h2>
            <dl class="summary-list">
                <div><dt>Subtotal</dt><dd>{{ Menu::rp($total) }}</dd></div>
                <div><dt>Warteg</dt><dd>{{ $warteg?->name ?? 'Belum dipilih' }}</dd></div>
                <div class="summary-total"><dt>Total</dt><dd>{{ Menu::rp($total) }}</dd></div>
            </dl>
            @include('partials.branch-context')
            @if ($lines->isNotEmpty() && $warteg)
                <a class="action w-100" href="{{ route('plate.checkout') }}">Lanjut ke Checkout</a>
            @endif
        </aside>
    </div>
</div>
@endsection
