@extends('layouts.admin')
@section('title', 'Masuk admin')
@section('content')
<section class="adm-login">
    <h1>Masuk admin</h1>
    <p class="adm-muted">Khusus pengelola warteg mitra PickBahari.</p>
    <form method="POST" action="{{ route('admin.login.submit') }}" class="adm-form">
        @csrf
        <label for="username">Username</label>
        <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" autofocus required
            @error('username') aria-invalid="true" aria-describedby="login-error" @enderror>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required>

        @error('username')<p class="adm-error" id="login-error" role="alert">{{ $message }}</p>@enderror
        @error('password')<p class="adm-error" role="alert">{{ $message }}</p>@enderror

        <button class="adm-btn">Masuk</button>
    </form>
    <p class="adm-register-link">Baru bergabung? <a href="{{ route('admin.register') }}">Daftarkan warteg</a></p>
</section>
@endsection
