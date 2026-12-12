@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<div class="wrap block">
    <p class="crumb">Beranda / Profil</p>
    <h1>Profil Saya</h1>
    <p class="muted intro">Kelola data diri dan menu favoritmu.</p>
    <div class="profile">
        <aside class="panel padded">
            <div class="confirmation-mark" aria-hidden="true">{{ strtoupper(substr((session('customer.name') ?: 'PB'), 0, 2)) }}</div>
            <h2 class="mt-3">{{ session('customer.name') ?: 'Pelanggan' }}</h2>
        </aside>
        <form class="panel padded fields" method="POST" action="{{ route('profile.save') }}">
            @csrf
            <h2>Data Diri</h2>
            <div class="profile-fields">
                <label>Nama lengkap<input name="name" autocomplete="name" value="{{ old('name', session('customer.name')) }}" maxlength="100"></label>
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
                <label>Nomor HP<input type="tel" name="phone" value="{{ old('phone', session('customer.phone')) }}" maxlength="24"></label>
                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <label for="profile-email">Email <span class="muted">(opsional)</span></label>
            <input id="profile-email" type="email" name="email" autocomplete="email"
                value="{{ old('email', session('customer.email')) }}" maxlength="150"
                @error('email') aria-invalid="true" aria-describedby="profile-email-error" @enderror>
            @error('email')<p class="field-error" id="profile-email-error">{{ $message }}</p>@enderror
            <button class="action">Simpan Profil</button>
        </form>
    </div>
    @if($favs->isNotEmpty())
        <section class="mt-4"><h2>Favorit</h2><div class="dish-grid mt-3">@foreach($favs as $item) @include('partials.menu-card', ['item'=>$item]) @endforeach</div></section>
    @endif
</div>
@endsection
