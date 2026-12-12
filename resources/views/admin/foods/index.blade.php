@extends('layouts.admin')
@use('App\Support\Menu')
@section('title', 'Kelola menu')
@section('content')
<div class="adm-head adm-head-row">
    <div>
        <h1>{{ $removed ? 'Menu terhapus' : 'Kelola menu' }}</h1>
        <p class="adm-muted">{{ $foods->count() }} hidangan di daftar ini.</p>
    </div>
    <div class="adm-form-actions">
        <a class="adm-btn adm-btn-outline" href="{{ route('admin.foods.index', $removed ? [] : ['terhapus' => 1]) }}">{{ $removed ? 'Menu aktif' : 'Menu terhapus' }}</a>
        @unless($removed)<a class="adm-btn" href="{{ route('admin.foods.create') }}">+ Tambah menu</a>@endunless
    </div>
</div>

<form class="adm-filter" method="GET" action="{{ route('admin.foods.index') }}" role="search">
    @if($removed)<input type="hidden" name="terhapus" value="1">@endif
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
    <p class="adm-empty">{{ $removed ? 'Belum ada menu terhapus.' : 'Tidak ada menu yang cocok.' }}</p>
@else
    <div class="adm-table-wrap">
        <table class="adm-table adm-food-table">
            <thead><tr><th>Hidangan</th><th>Harga</th><th>Stok</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
            <tbody>
            @foreach ($foods as $food)
                @php $available = $overrides->get($food->id)?->is_available ?? true; @endphp
                <tr>
                    <td>
                        <div class="adm-food-info">
                            @include('partials.thumb', ['item' => ['id' => $food->slug, 'image_slug' => $food->sourceFood?->slug ?? $food->slug, 'image_path' => $food->image_path, 'name' => $food->name], 'class' => 'adm-food-photo'])
                            <div><strong>{{ $food->name }}</strong><small>{{ Menu::CATEGORIES[$food->cat] ?? $food->cat }}</small>
                                @if ($food->featured)<span class="adm-tag">Unggulan</span>@endif
                            </div>
                        </div>
                    </td>
                    <td><strong>{{ Menu::rp($food->price) }}</strong></td>
                    <td>
                        @if($removed)
                            <span class="adm-tag adm-tag-off">Terhapus</span>
                        @else
                            <form method="POST" action="{{ route('admin.foods.stock', $food) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="available" value="{{ $available ? 0 : 1 }}">
                                <button class="adm-stock {{ $available ? 'adm-stock-on' : '' }}" type="submit"
                                    aria-label="{{ $food->name }} {{ $available ? 'tersedia, tandai habis' : 'habis, tandai tersedia' }}">
                                    {{ $available ? 'Tersedia' : 'Habis' }}
                                </button>
                            </form>
                        @endif
                    </td>
                    <td class="adm-food-actions">
                        @if ($removed)
                            <form method="POST" action="{{ route('admin.foods.restore', $food) }}">
                                @csrf <button class="adm-btn adm-btn-small">Pulihkan</button>
                            </form>
                        @else
                            <div class="adm-row-actions">
                                <a class="adm-btn adm-btn-small adm-btn-outline" href="{{ route('admin.foods.edit', $food) }}">Ubah</a>
                                <form method="POST" action="{{ route('admin.foods.destroy', $food) }}">
                                    @csrf @method('DELETE')
                                    <button class="adm-btn adm-btn-small adm-btn-danger">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
