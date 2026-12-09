@extends('layouts.app')
@use('App\Support\Menu')
@section('title', 'Rekomendasi')
@section('content')
<div class="wrap block">
    <p class="crumb">Beranda / Kuis Lauk / Hasil</p>
    <h1>Rekomendasi buat kamu</h1>
    <p class="muted intro">Berdasarkan jawabanmu, ini pilihan makan yang pas.</p>
    @if($item)
        <div class="dish-detail">
            @include('partials.thumb', ['item'=>$item,'class'=>'detail-photo'])
            <section class="panel padded">
                <p class="category">{{ Menu::CATEGORIES[$item['cat']] }}</p>
                <h2 class="mt-3">{{ $item['name'] }}</h2>
                @if($item['id']==='nasi-ayam-goreng')<p class="mt-3">Porsi lengkap dengan ayam gurih dan sambal.</p>@endif
                <p class="price detail-price mt-3">{{ Menu::rp($item['price']) }}</p>
                <div class="actions mt-4"><a class="action" href="{{ route('menu.show',$item['id']) }}">Lihat Menu Ini</a><a class="action action-outline" href="{{ route('quiz.show') }}">Ulangi Kuis</a></div>
            </section>
        </div>
    @else
        <p>Belum ada hidangan yang cocok.</p><a class="action" href="{{ route('quiz.show') }}">Ulangi Kuis</a>
    @endif
</div>
@endsection
