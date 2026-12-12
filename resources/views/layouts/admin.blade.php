<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') · PickBahari</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=status-cabang">
    <script src="{{ asset('js/notifications.js') }}?v=1" defer></script>
    <script src="{{ asset('js/pickbahari-admin.js') }}?v=mitra" defer></script>
    @stack('head')
</head>
<body>
<header class="adm-bar">
    <div class="adm-wrap adm-bar-inner">
        <a class="adm-brand" href="{{ route('admin.orders') }}">
            <img src="{{ asset('images/warteg-pojok/logo.webp') }}" alt="" width="42" height="32">
            <span class="adm-brand-name">PickBahari<small>Panel Mitra</small></span>
        </a>
        @auth
            <nav class="adm-nav" aria-label="Menu admin">
                <a href="{{ route('admin.orders') }}" @if (request()->routeIs('admin.orders')) aria-current="page" @endif>Pesanan</a>
                <a href="{{ route('admin.foods.index') }}" @if (request()->routeIs('admin.foods.*')) aria-current="page" @endif>Menu</a>
                <a href="{{ route('admin.wartegs.index') }}" @if (request()->routeIs('admin.wartegs.*')) aria-current="page" @endif>Warteg</a>
            </nav>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="adm-btn adm-btn-ghost">Keluar</button>
            </form>
        @endauth
    </div>
</header>

<main class="adm-wrap adm-main">
    @if (session('status'))
        <div class="adm-notice" role="status" data-auto-dismiss>
            {{ session('status') }}
            @if (session('undo_food'))
                <form method="POST" action="{{ route('admin.foods.restore', session('undo_food')) }}">
                    @csrf <button class="adm-btn adm-btn-small adm-btn-outline">Urungkan</button>
                </form>
            @endif
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
