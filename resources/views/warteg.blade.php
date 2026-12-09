@extends('layouts.app')
@section('title', 'Cari Warteg')

@section('content')
<section class="page-lead">
    <div class="wrap">
        <h1>Direktori warteg</h1>
        <p>Contoh profil UMKM dan area lokasi untuk demo PickBahari. Nama warung dan profil di bawah ini fiktif.</p>
    </div>
</section>

<section class="wrap block" aria-label="Profil warteg contoh">
    @php
        $warungs = [
            ['Warteg Saji Rasa', 'Kemanggisan, Jakarta Barat', 'Lauk rumahan seperti ayam goreng, sayur asem, dan tempe orek.'],
            ['Warteg Porsi Harian', 'Palmerah, Jakarta Barat', 'Pilihan nasi dan lauk untuk makan siang, termasuk telur balado dan tumis kangkung.'],
            ['Warteg Dapur Pagi', 'Slipi, Jakarta Barat', 'Menu sayur berkuah, lauk nabati, dan gorengan.'],
        ];
    @endphp
    <div class="directory-grid">
        @foreach ($warungs as [$name, $area, $description])
            <article class="warung-card">
                <p class="category">{{ $area }}</p>
                <h2>{{ $name }}</h2>
                <p>{{ $description }}</p>
                <a class="text-link" href="https://www.openstreetmap.org/search?query={{ rawurlencode($area) }}">Lihat area di peta <span aria-hidden="true">↗</span></a>
            </article>
        @endforeach
    </div>
</section>
@endsection
