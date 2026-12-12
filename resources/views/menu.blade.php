@extends('layouts.app')
@use('App\Support\Menu')
@section('title', 'Menu')
@section('content')
@php
    $filters = array_filter(compact('cari', 'harga', 'pedas', 'rasa', 'pantang'), fn ($value) => $value !== '' && $value !== null);
    $featured = !$filters && !$kategori ? $items->where('featured', true)->take(4) : collect();
    $remaining = $items->reject(fn ($item) => $featured->contains('id', $item['id']));
@endphp
<div class="wrap block">
    <p class="crumb">Beranda / Menu</p>
    <div class="section-top">
        <h1>Pilih Laukmu</h1>
        <a class="action action-outline" href="{{ route('random.show') }}">Acak Lauk</a>
    </div>
    <p class="muted intro">Pilih paket nasi, tambah lauk, dan lengkapi dengan minuman.</p>
    @include('partials.branch-context')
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
    <form method="GET" class="filter-bar menu-filters mt-3" aria-label="Filter menu">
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
    @if ($items->isEmpty())
        <p class="panel padded">Belum ada menu yang cocok.</p>
    @else
        @if ($featured->isNotEmpty())
            <section class="mt-4" aria-labelledby="featured-menu">
                <h2 id="featured-menu" class="mb-3">Menu unggulan</h2>
                <div class="dish-grid">
                    @foreach ($featured as $item)
                        @include('partials.menu-card', ['item' => $item])
                    @endforeach
                </div>
            </section>
        @endif

        @if ($remaining->isNotEmpty())
            <section class="mt-4" aria-labelledby="catalog-menu">
                <h2 id="catalog-menu" class="mb-3">{{ $featured->isNotEmpty() ? 'Menu lainnya' : ($filters || $kategori ? 'Hasil pencarian menu' : 'Semua menu') }}</h2>
                <div class="dish-grid">
                    @foreach ($remaining as $item)
                        @include('partials.menu-card', ['item' => $item])
                    @endforeach
                </div>
            </section>
        @endif
    @endif
</div>
@endsection
