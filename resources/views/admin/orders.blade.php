@extends('layouts.admin')
@use('App\Support\Menu')
@section('title', 'Pesanan masuk')
@push('head')
    {{-- Layar dapur tetap segar tanpa harus diklik. --}}
    <meta http-equiv="refresh" content="30">
@endpush
@section('content')
<div class="adm-head">
    <h1>Pesanan masuk</h1>
    <p class="adm-muted">Halaman ini diperbarui otomatis tiap 30 detik.</p>
</div>

<nav class="adm-tabs" aria-label="Filter status pesanan">
    @foreach ($tabs as $key => [$label, $count])
        <a href="{{ route('admin.orders', ['status' => $key]) }}" @if ($filter === $key) aria-current="page" @endif>
            {{ $label }} <span class="adm-count">{{ $count }}</span>
        </a>
    @endforeach
</nav>

@forelse ($orders as $order)
    <article class="adm-order" data-status="{{ $order->status }}">
        <div class="adm-order-id">
            <strong>{{ $order->number }}</strong>
            <time datetime="{{ $order->created_at->toIso8601String() }}">{{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</time>
            <span class="adm-badge" data-status="{{ $order->status }}">{{ $order->statusLabel() }}</span>
            @if ($order->warteg_name)
                <small class="adm-muted">{{ $order->warteg_name }}</small>
            @endif
        </div>

        <div class="adm-order-who">
            <strong>{{ $order->name }}</strong>
            <a href="tel:{{ preg_replace('/[^+0-9]/', '', $order->phone) }}">{{ $order->phone }}</a>
            <span>
                @if ($order->isDelivery())
                    Diantar ke {{ $order->address }}
                @else
                    Diambil sendiri
                @endif
            </span>
            @if ($order->note)
                <span class="adm-note">Catatan: {{ $order->note }}</span>
            @endif
        </div>

        <ul class="adm-items" aria-label="Isi pesanan {{ $order->number }}">
            @foreach ($order->items as $item)
                <li><span>{{ $item['qty'] }} ×</span> {{ $item['name'] }}</li>
            @endforeach
        </ul>

        <div class="adm-order-act">
            <strong class="adm-total">{{ Menu::rp($order->total) }}</strong>
            <small>Bayar tunai</small>
            @if ($order->actionLabel())
                <form method="POST" action="{{ route('admin.orders.advance', $order) }}">
                    @csrf
                    <button class="adm-btn">{{ $order->actionLabel() }}</button>
                </form>
            @endif
        </div>
    </article>
@empty
    <p class="adm-empty">
        @if ($filter === 'aktif')
            Tidak ada pesanan yang menunggu. Pesanan baru akan muncul di sini.
        @else
            Belum ada pesanan dengan status ini.
        @endif
    </p>
@endforelse
@endsection
