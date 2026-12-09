@extends('layouts.admin')
@use('App\Support\Menu')
@use('App\Models\Food')
@php
    $editing = $food->exists;
    $nutrientLabels = [
        'protein_g' => 'Protein (g)', 'carbs_g' => 'Karbohidrat (g)', 'fat_g' => 'Lemak (g)', 'fiber_g' => 'Serat (g)',
        'sodium_mg' => 'Natrium (mg)', 'potassium_mg' => 'Kalium (mg)', 'calcium_mg' => 'Kalsium (mg)', 'iron_mg' => 'Zat besi (mg)',
    ];
@endphp
@section('title', $editing ? 'Ubah menu' : 'Tambah menu')
@section('content')
<div class="adm-crud">
    <div class="adm-head">
        <h1>{{ $editing ? 'Ubah '.$food->name : 'Tambah menu' }}</h1>
        @if ($editing)
            <p class="adm-muted">Slug <code>{{ $food->slug }}</code> tetap sama supaya foto dan tautan menu tidak putus.</p>
        @else
            <p class="adm-muted">Foto bisa ditambahkan nanti di <code>public/images/menu/{slug}.jpg</code>.</p>
        @endif
    </div>

    <form class="adm-form" method="POST" action="{{ $editing ? route('admin.foods.update', $food) : route('admin.foods.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="adm-grid">
            <div class="adm-field wide">
                <label for="name">Nama menu</label>
                <input id="name" name="name" value="{{ old('name', $food->name) }}" maxlength="100" required @error('name') aria-invalid="true" @enderror>
                @error('name')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field wide">
                <label for="description">Deskripsi <span class="adm-hint">(opsional, tampil di halaman detail)</span></label>
                <textarea id="description" name="description" maxlength="255" @error('description') aria-invalid="true" @enderror>{{ old('description', $food->description) }}</textarea>
                @error('description')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field">
                <label for="cat">Kategori</label>
                <select id="cat" name="cat" required @error('cat') aria-invalid="true" @enderror>
                    @foreach (Menu::CATEGORIES as $key => $label)
                        <option value="{{ $key }}" @selected(old('cat', $food->cat) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('cat')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field">
                <label for="taste">Rasa</label>
                <select id="taste" name="taste" required @error('taste') aria-invalid="true" @enderror>
                    @foreach (Food::TASTES as $taste)
                        <option value="{{ $taste }}" @selected(old('taste', $food->taste) === $taste)>{{ ucfirst($taste) }}</option>
                    @endforeach
                </select>
                @error('taste')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field">
                <label for="price">Harga (Rp)</label>
                <input id="price" type="number" name="price" min="0" max="1000000" step="500" value="{{ old('price', $food->price) }}" required @error('price') aria-invalid="true" @enderror>
                @error('price')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field">
                <label for="kcal">Kalori (kkal)</label>
                <input id="kcal" type="number" name="kcal" min="0" max="5000" value="{{ old('kcal', $food->kcal) }}" required @error('kcal') aria-invalid="true" @enderror>
                @error('kcal')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field">
                <label for="spicy">Tingkat pedas (0–3)</label>
                <input id="spicy" type="number" name="spicy" min="0" max="3" value="{{ old('spicy', $food->spicy) }}" required @error('spicy') aria-invalid="true" @enderror>
                @error('spicy')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field">
                <span class="adm-check-group">
                    <label class="adm-check"><input type="checkbox" name="veg" value="1" @checked(old('veg', $food->veg))> Vegetarian</label>
                    <label class="adm-check"><input type="checkbox" name="santan" value="1" @checked(old('santan', $food->santan))> Mengandung santan</label>
                    <label class="adm-check"><input type="checkbox" name="featured" value="1" @checked(old('featured', $food->featured))> Menu unggulan (tampil di beranda)</label>
                </span>
            </div>
        </div>

        <fieldset>
            <legend>Gizi per porsi</legend>
            <div class="adm-grid">
                @foreach (Food::NUTRIENTS as $key)
                    <div class="adm-field">
                        <label for="{{ $key }}">{{ $nutrientLabels[$key] }}</label>
                        <input id="{{ $key }}" type="number" name="{{ $key }}" min="0" max="99999" step="0.01"
                            value="{{ old($key, $food->{$key} ?? 0) }}" required @error($key) aria-invalid="true" @enderror>
                        @error($key)<p class="adm-error">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
        </fieldset>

        <div class="adm-form-actions">
            <button class="adm-btn">{{ $editing ? 'Simpan perubahan' : 'Tambah menu' }}</button>
            <a class="adm-btn adm-btn-outline" href="{{ route('admin.foods.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
