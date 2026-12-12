@extends('layouts.app')
@use('App\Support\Menu')
@section('title', 'Kuis Lauk')
@section('content')
<div class="wrap block">
    <p class="crumb">Beranda / Kuis Lauk</p>
    <h1>Lagi pengin makan apa?</h1>
    <p class="muted intro">Jawab tiga pertanyaan untuk dapat rekomendasi menu.</p>
    <div class="split quiz-layout">
        <form class="panel padded" method="POST" action="{{ route('quiz.store') }}" data-quiz>
            @csrf
            @if($errors->any())<p class="field-error">{{ $errors->first() }}</p>@endif
            <p class="category" data-quiz-position hidden>Pertanyaan 1 dari 3</p>
            <progress value="1" max="3" aria-label="Kemajuan kuis" hidden></progress>
            <fieldset data-step>
                <legend>Seberapa lapar kamu?</legend>
                @foreach(['full'=>['Lapar banget','Aku mau makan lengkap dengan nasi.'],'side'=>['Lapar sedikit','Aku mau tambah lauk saja.'],'drink'=>['Haus saja','Aku cari minuman segar.']] as $value=>[$label,$description])
                    <label class="quiz-choice"><span><strong>{{ $label }}</strong><small>{{ $description }}</small></span><input required type="radio" name="appetite" value="{{ $value }}" @checked(old('appetite', session('quiz.appetite', 'full')) === $value)></label>
                @endforeach
            </fieldset>
            <fieldset data-step>
                <legend>Mau yang pedas atau gurih?</legend>
                @foreach(Menu::TASTES as $value=>$option)
                    <label class="quiz-choice"><strong>{{ $option['label'] }}</strong><input required type="radio" name="taste" value="{{ $value }}" @checked(old('taste', session('pref.taste', 'gurih')) === $value)></label>
                @endforeach
                <label class="mt-2 d-block">Pantangan
                    <select name="pantang">
                        @foreach(Menu::PANTANG as $value=>$option)<option value="{{ $value }}" @selected(old('pantang',session('pref.pantang')) === $value)>{{ $option['label'] }}</option>@endforeach
                    </select>
                </label>
            </fieldset>
            <fieldset data-step>
                <legend>Berapa budget makanmu?</legend>
                @foreach(Menu::BUDGETS as $value=>$option)
                    <label class="quiz-choice"><strong>{{ Menu::rp($value) }}</strong><input required type="radio" name="budget" value="{{ $value }}" @checked((int)old('budget', session('pref.budget', 25000)) === $value)></label>
                @endforeach
            </fieldset>
            <div class="actions justify-content-end mt-4">
                <button type="button" class="action action-outline" data-quiz-back hidden>Kembali</button>
                <button class="action detail-add" data-quiz-next>Lihat pilihan menu</button>
            </div>
        </form>
        <aside>
            <img class="quiz-photo" src="{{ asset('images/warteg-pojok/nasi-ayam-goreng.webp') }}" alt="Paket nasi ayam goreng">
            <div class="padded order-status quiz-next">
                <h2>Pertanyaan berikutnya</h2>
                <ol start="2" class="mt-3"><li>Mau yang pedas atau gurih?</li><li>Berapa budget makanmu?</li></ol>
                <a class="text-link" href="{{ route('random.show') }}">Acak lauk</a>
            </div>
        </aside>
    </div>
</div>
@endsection
