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
                ['profile.show', 'profile.*', 'Profil'],
            ] as [$route, $pattern, $label])
                <a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>
                    {{ $label }}
                    @if ($route === 'plate.show')
                        <span class="plate-count" data-plate-count>{{ Plate::count() }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>
</header>
