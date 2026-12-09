<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') · PickBahari</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=1">
    @stack('head')
</head>
<body>
<header class="adm-bar">
    <div class="adm-wrap adm-bar-inner">
        <a class="adm-brand" href="{{ route('admin.orders') }}">PickBahari <span>Admin</span></a>
        @auth
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="adm-btn adm-btn-ghost">Keluar</button>
            </form>
        @endauth
    </div>
</header>

<main class="adm-wrap adm-main">
    @if (session('status'))
        <div class="adm-notice" role="status">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
