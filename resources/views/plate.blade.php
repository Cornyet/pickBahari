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
                <div><dt>Warteg</dt><dd>{{ $warteg?->name ?? 'Belum dipilih' }}</dd></div>
                <div class="summary-total"><dt>Total</dt><dd>{{ Menu::rp($total) }}</dd></div>
            </dl>
            @if ($lines->isNotEmpty())<a class="action w-100" href="{{ route('plate.checkout') }}">Lanjut ke Checkout</a>@endif

            @if ($wartegs->isNotEmpty())
                <section class="nearby mt-4" data-nearby aria-labelledby="nearby-title">
                    <h2 id="nearby-title">Pilih Warteg Terdekat</h2>
                    <p class="muted" data-nearby-status role="status">Pesananmu akan dibuat dan diambil di warteg yang kamu pilih.</p>
                    <button type="button" class="action action-outline w-100 mb-3" data-nearby-locate hidden>Urutkan dari lokasi saya</button>
                    <form method="POST" action="{{ route('plate.warteg') }}">
                        @csrf
                        <div class="nearby-list" data-nearby-list>
                            @foreach ($wartegs as $w)
                                <label class="choice warteg-choice" data-warteg data-lat="{{ $w->latitude }}" data-lng="{{ $w->longitude }}">
                                    <input type="radio" name="warteg_id" value="{{ $w->id }}" @checked(old('warteg_id', $warteg?->id) == $w->id) required>
                                    <span>
                                        <strong>{{ $w->name }}</strong>
                                        <small>{{ $w->area }}</small>
                                        <small class="warteg-distance" data-distance></small>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('warteg_id')<p class="field-error">{{ $message }}</p>@enderror
                        <button class="action action-outline w-100 mt-2">Pakai warteg ini</button>
                    </form>
                </section>
            @endif
        </aside>
    </div>
</div>
@endsection
