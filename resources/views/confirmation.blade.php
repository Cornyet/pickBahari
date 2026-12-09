@extends('layouts.app')
@section('title', 'Konfirmasi')
@section('content')
<div class="wrap block">
    <p class="crumb">Beranda / Keranjang / Konfirmasi</p>
    <section class="panel confirmation">
        <div class="confirmation-mark" aria-hidden="true">✓</div>
        <h1>Pesanan berhasil dibuat</h1>
        <strong class="price">{{ $order['number'] }}</strong>
        @if (! empty($order['warteg']))
            <p class="mt-3 mb-0">Dibuat di <strong>{{ $order['warteg']['name'] }}</strong>, {{ $order['warteg']['area'] }}.</p>
        @endif
        @if (($order['fulfillment'] ?? 'pickup') === 'delivery')
            <p class="mt-3">Alamat pengantaran: {{ $order['address'] }}</p>
            <p>Bayar {{ \App\Support\Menu::rp($order['total']) }} saat pesanan diterima.</p>
        @else
        <p class="mt-3">Tunjukkan nomor pesanan saat mengambil makanan.</p>
        <p>Bayar {{ \App\Support\Menu::rp($order['total']) }} di warteg saat pesanan diambil.</p>
        @endif
        <div class="actions justify-content-center mt-4">
            <a class="action" href="{{ route('profile.history') }}">Lihat Pesanan</a>
            <a class="action action-outline" href="{{ route('home') }}">Kembali ke Beranda</a>
        </div>
    </section>
</div>
@endsection
