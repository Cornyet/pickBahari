@extends('layouts.admin')
@php $editing = $warteg->exists; @endphp
@section('title', $editing ? 'Ubah warteg' : 'Daftarkan warteg')
@section('content')
<div class="adm-crud">
    <div class="adm-head">
        <h1>{{ $editing ? 'Ubah '.$warteg->name : 'Daftarkan warteg' }}</h1>
        <p class="adm-muted">Koordinat dipakai untuk mengurutkan warteg terdekat dari lokasi pembeli. Salin dari Google Maps atau OpenStreetMap.</p>
    </div>

    <form class="adm-form" method="POST" action="{{ $editing ? route('admin.wartegs.update', $warteg) : route('admin.register.submit') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        @unless($editing)
            <fieldset>
                <legend>Akun pengelola</legend>
                <div class="adm-grid">
                    <div class="adm-field wide">
                        <label for="username">Username</label>
                        <input id="username" name="username" autocomplete="username" value="{{ old('username') }}" minlength="3" maxlength="40" required>
                        @error('username')<p class="adm-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="adm-field"><label for="password">Password</label><input id="password" type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                        @error('password')<p class="adm-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="adm-field"><label for="password_confirmation">Ulangi password</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required></div>
                </div>
            </fieldset>
        @endunless
        <div class="adm-grid">
            <div class="adm-field wide">
                <label for="name">Nama warteg</label>
                <input id="name" name="name" value="{{ old('name', $warteg->name) }}" maxlength="100" required @error('name') aria-invalid="true" @enderror>
                @error('name')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field">
                <label for="area">Area</label>
                <input id="area" name="area" value="{{ old('area', $warteg->area) }}" maxlength="100" placeholder="Palmerah, Jakarta Barat" required @error('area') aria-invalid="true" @enderror>
                @error('area')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field">
                <label for="phone">Nomor HP <span class="adm-hint">(opsional)</span></label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone', $warteg->phone) }}" maxlength="24" @error('phone') aria-invalid="true" @enderror>
                @error('phone')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field wide">
                <label for="address">Alamat lengkap <span class="adm-hint">(opsional)</span></label>
                <input id="address" name="address" value="{{ old('address', $warteg->address) }}" maxlength="255" @error('address') aria-invalid="true" @enderror>
                @error('address')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field wide">
                <label for="description">Deskripsi <span class="adm-hint">(opsional)</span></label>
                <textarea id="description" name="description" maxlength="255" @error('description') aria-invalid="true" @enderror>{{ old('description', $warteg->description) }}</textarea>
                @error('description')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field">
                <label for="latitude">Latitude</label>
                <input id="latitude" type="number" name="latitude" step="any" min="-90" max="90" value="{{ old('latitude', $warteg->latitude) }}" placeholder="-6.2071" required @error('latitude') aria-invalid="true" @enderror>
                @error('latitude')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field">
                <label for="longitude">Longitude</label>
                <input id="longitude" type="number" name="longitude" step="any" min="-180" max="180" value="{{ old('longitude', $warteg->longitude) }}" placeholder="106.7969" required @error('longitude') aria-invalid="true" @enderror>
                @error('longitude')<p class="adm-error">{{ $message }}</p>@enderror
            </div>

            <div class="adm-field wide">
                <label class="adm-check"><input type="checkbox" name="is_open" value="1" @checked(old('is_open', $warteg->is_open))> Buka dan menerima pesanan</label>
            </div>
        </div>

        <div class="adm-form-actions">
            <button class="adm-btn">{{ $editing ? 'Simpan perubahan' : 'Daftarkan warteg' }}</button>
            <a class="adm-btn adm-btn-outline" href="{{ $editing ? route('admin.wartegs.index') : route('admin.login') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
