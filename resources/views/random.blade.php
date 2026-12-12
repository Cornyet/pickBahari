@extends('layouts.app')
@use('App\Support\Menu')
@section('title', 'Acak piring')

@section('content')
@php $hasResult = count($result) > 0; @endphp
<section class="page-lead">
    <div class="wrap">
        <h1>Acak piring</h1>
        <p>Pilih kombinasi nasi, lauk, sayur, dan sambal dalam anggaranmu.</p>
    </div>
</section>
<div class="wrap block split">
    <section aria-labelledby="hasil">
        <h2 id="hasil">Isi piring</h2>
        <form method="POST" action="{{ route('random.spin') }}" id="spin-form">
            @csrf
            <div class="line-item">
                @include('partials.thumb', ['item' => ['id' => 'nasi-putih', 'name' => 'Nasi Putih'], 'class' => 'thumbnail'])
                <div class="line-name"><strong>Nasi putih</strong><span>Porsi normal</span></div>
                <strong>{{ Menu::rp($nasi) }}</strong>
            </div>
            @foreach ($slots as $slot => $label)
                @php $item = $result[$slot] ?? null; @endphp
                <div class="line-item">
                    @if ($item)
                        @include('partials.thumb', ['item' => $item, 'class' => 'thumbnail'])
                    @else
                        <span class="thumbnail placeholder-photo" aria-hidden="true">—</span>
                    @endif
                    <div class="line-name">
                        <span>{{ $label }}</span>
                        @if ($item)
                            <a href="{{ route('menu.show', $item['id']) }}">{{ $item['name'] }}</a>
                        @else
                            <strong>Belum diacak</strong>
                        @endif
                    </div>
                    @if ($item)
                        <input type="hidden" name="current[{{ $slot }}]" value="{{ $item['id'] }}">
                        <strong>{{ Menu::rp($item['price']) }}</strong>
                        <label class="lock-choice">
                            <input type="checkbox" name="lock[{{ $slot }}]" value="1" @checked(! empty($locks[$slot]))>
                            Kunci<span class="visually-hidden"> {{ $item['name'] }}</span>
                        </label>
                    @endif
                </div>
            @endforeach
        </form>
    </section>
    <aside class="summary" aria-labelledby="anggaran">
        <h2 id="anggaran">Anggaranmu</h2>
        <label class="budget-picker" for="budget">Ubah batas untuk acakan berikutnya
            <select id="budget" name="budget" form="spin-form">
                @foreach (Menu::BUDGETS as $amount => $option)
                    <option value="{{ $amount }}" @selected($budget === $amount)>{{ Menu::rp($amount) }}</option>
                @endforeach
            </select>
        </label>
        @error('budget')<p class="field-error">{{ $message }}</p>@enderror
        <dl class="summary-list">
            <div><dt>Batas anggaran</dt><dd>{{ Menu::rp($budget) }}</dd></div>
            @if ($hasResult)
                <div><dt>Total piring</dt><dd>{{ Menu::rp($total) }}</dd></div>
                @if ($total > $budget)
                    <div class="field-error"><dt>Melebihi anggaran</dt><dd>{{ Menu::rp($total - $budget) }}</dd></div>
                @else
                    <div><dt>Sisa anggaran</dt><dd>{{ Menu::rp($budget - $total) }}</dd></div>
                @endif
            @endif
        </dl>
        @if ($hasResult)
            <p class="muted">Kunci lauk yang kamu suka sebelum mengacak ulang. Tambahkan hasilnya ke keranjang bersama menu yang sudah kamu pilih.</p>
            <form method="POST" action="{{ route('random.add') }}">
                @csrf
                <button class="action w-100">Tambah hasil acakan ke keranjang</button>
            </form>
        @endif
        <button class="action {{ $hasResult ? 'action-outline mt-2' : '' }} w-100" form="spin-form">{{ $hasResult ? 'Acak ulang' : 'Acak sekarang' }}</button>
    </aside>
</div>
@endsection
