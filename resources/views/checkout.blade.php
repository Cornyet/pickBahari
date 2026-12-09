@extends('layouts.app')
@use('App\Support\Menu')
@section('title', 'Checkout')
@section('content')
<div class="wrap block">
    <p class="crumb">Beranda / Keranjang / Checkout</p>
    <h1>Checkout</h1>
    <p class="intro muted">Lengkapi data dan pilih cara menerima pesanan.</p>
    <form class="split" method="POST" action="{{ route('plate.order') }}">
        @csrf
        <section class="panel padded fields">
            @php $fulfillment = old('fulfillment', 'pickup'); @endphp
            <h2>Data Pemesan</h2>
            <label>Nama pemesan<input name="name" autocomplete="name" value="{{ old('name', session('customer.name')) }}" required maxlength="100"></label>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
            <label>Nomor HP<input type="tel" name="phone" autocomplete="tel" value="{{ old('phone', session('customer.phone')) }}" required maxlength="24"></label>
            @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            <fieldset class="fulfillment-options" data-fulfillment>
                <legend>Cara menerima pesanan</legend>
                <div class="choice-grid">
                    <label class="choice">
                        <input type="radio" name="fulfillment" value="pickup" @checked($fulfillment === 'pickup') required>
                        <span>Ambil sendiri</span>
                    </label>
                    <label class="choice">
                        <input type="radio" name="fulfillment" value="delivery" @checked($fulfillment === 'delivery') required>
                        <span>Diantar ke alamat</span>
                    </label>
                </div>
                @error('fulfillment')<p class="field-error">{{ $message }}</p>@enderror
                <div class="delivery-address">
                    <label for="delivery-address">Alamat pengantaran</label>
                    <input id="delivery-address" name="address" autocomplete="street-address" maxlength="255"
                        value="{{ old('address') }}" placeholder="Jalan, nomor rumah, dan patokan"
                        @error('address') aria-invalid="true" aria-describedby="address-error" @enderror>
                    @error('address')<p class="field-error" id="address-error">{{ $message }}</p>@enderror
                </div>
            </fieldset>
            <label>Catatan pesanan<input name="note" value="{{ old('note', \App\Support\Plate::note()) }}" maxlength="120"></label>
            @error('note')<p class="field-error">{{ $message }}</p>@enderror
        </section>
        <aside class="panel padded">
            <h2>Ringkasan Pesanan</h2>
            <dl class="summary-list">
                @foreach ($lines as $line)
                    <div><dt>{{ $line['qty'] }} × {{ $line['item']['name'] }}</dt><dd>{{ Menu::rp($line['item']['price'] * $line['qty']) }}</dd></div>
                @endforeach
                @if ($warteg)
                    <div><dt>Warteg</dt><dd>{{ $warteg->name }}<br><small class="muted">{{ $warteg->area }}</small></dd></div>
                @endif
                <div><dt>Pembayaran</dt><dd>Bayar saat pesanan diterima</dd></div>
                <div class="summary-total"><dt>Total</dt><dd>{{ Menu::rp($total) }}</dd></div>
            </dl>
            <button class="action w-100">Konfirmasi Pesanan</button>
        </aside>
    </form>
</div>
@endsection
