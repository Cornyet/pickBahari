@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<div class="wrap block">
    <p class="crumb">Beranda / Profil</p>
    <h1>Profil Saya</h1>
    <p class="muted intro">Kelola data dan lihat pesananmu.</p>
    <div class="profile">
        <aside class="panel padded">
            <div class="confirmation-mark" aria-hidden="true">{{ strtoupper(substr(session('customer.name', 'WP'), 0, 2)) }}</div>
            <h2 class="mt-3">{{ session('customer.name', 'Pelanggan') }}</h2>
            <a class="action action-outline w-100 mt-3" href="{{ route('profile.history') }}">Riwayat pesanan</a>
        </aside>
        <form class="panel padded fields" method="POST" action="{{ route('profile.save') }}">
            @csrf
            <h2>Data Diri</h2>
            <div class="profile-fields">
                <label>Nama lengkap<input name="name" autocomplete="name" value="{{ old('name', session('customer.name')) }}" required maxlength="100"></label>
                <label>Nomor HP<input type="tel" name="phone" value="{{ old('phone', session('customer.phone')) }}" maxlength="24"></label>
            </div>
            <label>Email<input type="email" name="email" value="{{ old('email', session('customer.email')) }}" maxlength="150"></label>
            @if($errors->any())<p class="field-error">{{ $errors->first() }}</p>@endif
            <button class="action">Simpan Profil</button>
        </form>
    </div>
    @if($favs->isNotEmpty())
        <section class="mt-4"><h2>Favorit</h2><div class="dish-grid mt-3">@foreach($favs as $item) @include('partials.menu-card', ['item'=>$item]) @endforeach</div></section>
    @endif
</div>
@endsection
