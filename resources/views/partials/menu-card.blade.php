@use('App\Support\Menu')
@php $name = $item['id'] === 'tempe-orek' ? 'Orek Tempe' : $item['name']; @endphp
<article class="dish-card">
    <div class="photo-frame">
        <a href="{{ route('menu.show', $item['id']) }}" tabindex="-1" aria-hidden="true">
            @include('partials.thumb', ['item' => $item])
        </a>
    </div>
    <div class="dish-content">
        <p class="category">{{ in_array($item['cat'], ['hewani', 'nabati'], true) ? 'Lauk' : (Menu::CATEGORIES[$item['cat']] ?? $item['cat']) }}</p>
        <h3><a href="{{ route('menu.show', $item['id']) }}">{{ $name }}</a></h3>
        <p class="dish-meta">{{ $item['kcal'] }} kkal · {{ rtrim(rtrim(number_format($item['protein_g'], 2, ',', '.'), '0'), ',') }} g protein</p>
        <div class="dish-bottom">
            <strong>{{ Menu::rp($item['price']) }}</strong>
            <form method="POST" action="{{ route('plate.add', $item['id']) }}" @unless(request()->routeIs('home')) data-quick="add" @endunless data-dish="{{ $name }}">
                @csrf
                <button class="add-dish" aria-label="Tambah {{ $name }} ke keranjang"><span aria-hidden="true">+</span></button>
            </form>
        </div>
    </div>
</article>
