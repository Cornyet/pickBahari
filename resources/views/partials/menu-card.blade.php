@use('App\Support\Menu')
@php
    $name = $item['name'];
    $available = Menu::isAvailable($item);
@endphp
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
        @unless($available)<p class="stock-label">Habis di cabang ini</p>@endunless
        <div class="dish-bottom">
            <strong>{{ Menu::rp($item['price']) }}</strong>
            @if (!$available)
                <a class="text-link stock-link" data-branch-picker href="{{ route('plate.warteg.pick', ['food' => $item['id'], 'check_only' => 1, 'return_to' => request()->getRequestUri()]) }}">Cek cabang lain</a>
            @else
            <form method="POST"  action="{{ route('plate.add', $item['id']) }}" data-quick="add" @if(request()->routeIs('home')) data-refresh-cart @endif data-dish="{{ $name }}">
                @csrf
                <input type="hidden" name="return_to" value="{{ request()->getRequestUri() }}">
                <button class="add-dish" aria-label="Tambah {{ $name }} ke keranjang"><span aria-hidden="true">+</span></button>
            </form>
            @endif
        </div>
    </div>
</article>
