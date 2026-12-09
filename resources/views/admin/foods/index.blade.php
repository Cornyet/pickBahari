@extends('layouts.admin')
@use('App\Support\Menu')
@section('title', 'Kelola menu')
@section('content')
<div class="adm-head adm-head-row">
    <div>
        <h1>Kelola menu</h1>
        <p class="adm-muted">{{ $foods->count() }} hidangan. Perubahan langsung tampil di katalog pembeli.</p>
    </div>
    <a class="adm-btn" href="{{ route('admin.foods.create') }}">+ Tambah menu</a>
</div>

<form class="adm-filter" method="GET" action="{{ route('admin.foods.index') }}" role="search">
    <label class="visually-hidden" for="cari">Cari nama menu</label>
    <input id="cari" name="cari" value="{{ $cari }}" placeholder="Cari nama menu">
    <label class="visually-hidden" for="kategori">Kategori</label>
    <select id="kategori" name="kategori">
        <option value="">Semua kategori</option>
        @foreach (Menu::CATEGORIES as $key => $label)
            <option value="{{ $key }}" @selected($cat === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <button class="adm-btn adm-btn-outline">Terapkan</button>
</form>

@if ($foods->isEmpty())
    <p class="adm-empty">Tidak ada menu yang cocok.</p>
@else
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr><th>Nama</th><th>Kategori</th><th>Rasa</th><th class="num">Harga</th><th class="num">Kalori</th><th><span class="visually-hidden">Aksi</span></th></tr>
            </thead>
            <tbody>
            @foreach ($foods as $food)
                <tr>
                    <td>
                        <strong>{{ $food->name }}</strong>
                        <small>{{ $food->slug }}</small>
                        @if ($food->featured)<span class="adm-tag">Unggulan</span>@endif
                        @if ($food->veg)<span class="adm-tag">Vegetarian</span>@endif
                        @if ($food->santan)<span class="adm-tag">Bersantan</span>@endif
                        @if ($food->spicy)<span class="adm-tag">Pedas {{ $food->spicy }}</span>@endif
                    </td>
                    <td>{{ Menu::CATEGORIES[$food->cat] ?? $food->cat }}</td>
                    <td>{{ ucfirst($food->taste) }}</td>
                    <td class="num">{{ Menu::rp($food->price) }}</td>
                    <td class="num">{{ $food->kcal }} kkal</td>
                    <td>
                        <div class="adm-row-actions">
                            <a class="adm-btn adm-btn-small adm-btn-outline" href="{{ route('admin.foods.edit', $food) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.foods.destroy', $food) }}"
                                onsubmit="return confirm('Hapus {{ addslashes($food->name) }} dari menu?')">
                                @csrf @method('DELETE')
                                <button class="adm-btn adm-btn-small adm-btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
