<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f5eb">
    <title>@yield('title', 'Menu warteg') · PickBahari</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/warteg.css') }}?v=status-cabang">
    <script src="{{ asset('js/notifications.js') }}?v=1" defer></script>
    <script src="{{ asset('js/pickbahari.js') }}?v=status-cabang" defer></script>
</head>
<body>
<a class="skip-link" href="#main">Ke isi halaman</a>
<x-navbar />

<main id="main">
    @if (session('status') || session('error'))
        <div class="wrap">
            <div class="notice @if(session('error')) notice-error @endif" role="{{ session('error') ? 'alert' : 'status' }}" data-auto-dismiss>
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
<dialog class="branch-dialog" data-branch-dialog aria-labelledby="branch-choice-title">
    <button class="branch-close" type="button" data-branch-close aria-label="Tutup pilihan warteg">×</button>
    <div data-branch-content></div>
</dialog>
<p class="toast-label" data-toast role="status" aria-atomic="true"></p>
</body>
</html>
