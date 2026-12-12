@use('App\Support\Plate')

<header class="masthead">
    <div class="wrap masthead-inner">
        <a class="wordmark" href="{{ route('home') }}">
            <img src="{{ asset('images/warteg-pojok/logo.webp') }}" alt="" width="55" height="42">
            PickBahari
        </a>
        <nav class="main-nav" aria-label="Navigasi utama">
            @foreach ([
                ['home', 'home', 'Beranda'],
                ['menu.index', 'menu.*', 'Menu'],
                ['quiz.show', 'quiz.*', 'Kuis Lauk'],
                ['plate.show', 'plate.*', 'Keranjang'],
                ['profile.history', 'profile.history', 'Pesanan'],
            ] as [$route, $pattern, $label])
                <a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>
                    {{ $label }}
                    @if ($route === 'plate.show')
                        <span class="plate-count" data-plate-count>{{ Plate::count() }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <a class="profile-link" href="{{ route('profile.show') }}" aria-label="Profil" title="Profil"
            @if(request()->routeIs('profile.show')) aria-current="page" @endif>
            <span aria-hidden="true" class="profile-icon"></span><span class="profile-link-label">Profil</span>
        </a>
    </div>
</header>
