@extends('layouts.app')
@section('title', 'Rekomendasi')
@section('content')
<div class="wrap block">
    <p class="crumb">Beranda / Kuis Lauk / Hasil</p>
    <h1>Pilihan menu buat kamu</h1>
    <p class="muted intro">Pilih lauk yang cocok dengan anggaranmu, atau coba Acak Lauk.</p>
    @include('partials.branch-context')
    @if ($items->isNotEmpty())
        <div class="dish-grid">
            @foreach ($items as $item)
                @include('partials.menu-card', ['item' => $item])
            @endforeach
        </div>
    @else
        <p class="panel padded">Belum ada menu yang cocok dengan selera dan anggaranmu. Coba ubah jawaban kuis.</p>
    @endif
    <div class="actions mt-4">
        <a class="action" href="{{ route('random.show') }}">Acak Lauk</a>
        <a class="action action-outline" href="{{ route('quiz.show') }}">Ulangi Kuis</a>
    </div>
</div>
@endsection
