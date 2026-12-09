@extends('layouts.app')
@use('App\Support\Menu')
@section('title', 'Menu')
@section('content')
@php
    $filters = array_filter(compact('cari', 'harga', 'pedas', 'rasa', 'pantang'), fn ($value) => $value !== '' && $value !== null);
    $featured = ! $filters && ! $kategori;
@endphp
<div class="wrap block">
    <p class="crumb">Beranda / Menu</p>
    <h1>Pilih Laukmu</h1>
    <p class="muted intro">Pilih paket nasi, tambah lauk, dan lengkapi dengan minuman.</p>
    <div class="catalog-bar">
        <nav class="tabs" aria-label="Kategori menu">
            @foreach (['' => 'Semua', 'paket' => 'Paket Nasi', 'lauk' => 'Lauk', 'minuman' => 'Minuman'] as $key => $label)
                <a href="{{ route('menu.index', $key ? [...$filters, 'kategori'=>$key] : $filters) }}" @if((string)$kategori === (string)$key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        <form method="GET" action="{{ route('menu.index') }}" class="search-form">
            @if($kategori)<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
            <label for="cari" class="visually-hidden">Cari makanan atau minuman</label>
            <input id="cari" type="search" name="cari" value="{{ $cari }}" placeholder="Cari makanan atau minuman">
            <button class="visually-hidden">Cari</button>
        </form>
    </div>
    @if($items->isEmpty())
        <p class="panel padded">Belum ada menu yang cocok.</p>
    @else
        <div class="dish-grid">
            @foreach($featured ? $items->take(4) : $items as $item)
                @include('partials.menu-card', ['item'=>$item])
            @endforeach
        </div>
    @endif
    @if($featured && $items->count() > 4)
        <details class="catalog-more"><summary>Lihat menu lainnya</summary><div class="dish-grid mt-3">
            @foreach($items->skip(4) as $item) @include('partials.menu-card', ['item'=>$item]) @endforeach
        </div></details>
    @endif
    <details class="catalog-more" @if(count($filters) > ($cari === '' ? 0 : 1)) open @endif>
        <summary>Filter lanjutan</summary>
        <form method="GET" class="filter-bar mt-3">
            @foreach(['cari'=>$cari,'kategori'=>$kategori] as $key=>$value)
                @if($value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
            @endforeach
            <div><label for="harga">Harga maksimum</label><select id="harga" name="harga"><option value="">Semua</option>
                @foreach([5000,10000,15000,25000,40000] as $amount)<option value="{{ $amount }}" @selected((string)$harga === (string)$amount)>{{ Menu::rp($amount) }}</option>@endforeach
            </select></div>
            <div><label for="pedas">Tingkat pedas</label><select id="pedas" name="pedas"><option value="">Semua</option>
                @foreach(['Tidak pedas','Sedikit pedas','Pedas','Sangat pedas'] as $value=>$label)<option value="{{ $value }}" @selected((string)$pedas === (string)$value)>{{ $label }}</option>@endforeach
            </select></div>
            <div><label for="rasa">Rasa</label><select id="rasa" name="rasa"><option value="">Semua</option>
                @foreach(Menu::TASTES as $value=>$option)<option value="{{ $value }}" @selected($rasa === $value)>{{ $option['label'] }}</option>@endforeach
            </select></div>
            <div><label for="pantang">Pantangan</label><select id="pantang" name="pantang"><option value="">Bebas</option>
                @foreach(['tanpa_santan','vegetarian'] as $value)<option value="{{ $value }}" @selected($pantang === $value)>{{ Menu::PANTANG[$value]['label'] }}</option>@endforeach
            </select></div>
            <button class="action">Terapkan</button>
            @if($filters)<a class="text-link" href="{{ route('menu.index', ['kategori'=>$kategori]) }}">Reset filter</a>@endif
        </form>
    </details>
</div>
@endsection
