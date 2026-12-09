<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f5eb">
    <title>@yield('title', 'Menu warteg') · PickBahari</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/warteg.css') }}?v=pickbahari-checkout">
    <script src="{{ asset('js/pickbahari.js') }}?v=pickbahari-checkout" defer></script>
</head>
<body>
<a class="skip-link" href="#main">Ke isi halaman</a>
<x-navbar />

<main id="main">
    @if (session('status') || session('error'))
        <div class="wrap">
            <div class="notice @if(session('error')) notice-error @endif" role="{{ session('error') ? 'alert' : 'status' }}">
                {{ session('error') ?? session('status') }}
            </div>
        </div>
    @endif
    @yield('content')
</main>

<footer class="wrap footer">
    <strong>PickBahari</strong>
    <a href="{{ asset('images/menu/CREDITS.md') }}">Kredit foto</a>
</footer>
<p class="toast-label" data-toast role="status" aria-atomic="true"></p>
</body>
</html>
