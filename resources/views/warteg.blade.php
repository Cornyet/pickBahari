@extends('layouts.app')
@section('title', 'Cari Warteg')

@section('content')
<section class="page-lead">
    <div class="wrap">
        <h1>Direktori warteg</h1>
        <p>Contoh profil UMKM dan area lokasi untuk demo PickBahari. Nama warung dan profil di bawah ini fiktif.</p>
    </div>
</section>

<section class="wrap block" aria-label="Profil warteg contoh" data-nearby>
    <p class="muted" data-nearby-status role="status"></p>
    <button type="button" class="action action-outline mb-3" data-nearby-locate hidden>Urutkan dari lokasi saya</button>
    <div class="directory-grid" data-nearby-list>
        @forelse ($wartegs as $w)
            <article class="warung-card" data-warteg data-lat="{{ $w->latitude }}" data-lng="{{ $w->longitude }}">
                <p class="category">{{ $w->area }} <span class="warteg-distance" data-distance></span></p>
                <h2>{{ $w->name }}</h2>
                @if ($w->description)<p>{{ $w->description }}</p>@endif
                @if ($w->address)<p class="muted">{{ $w->address }}</p>@endif
                <a class="text-link" href="{{ $w->mapUrl() }}">Lihat di peta <span aria-hidden="true">↗</span></a>
            </article>
        @empty
            <p class="muted">Belum ada warteg yang terdaftar.</p>
        @endforelse
    </div>
</section>
@endsection
