@use('App\Support\Menu')
@forelse ($lines as $id => $line)
    @php $dish = $line['item']; @endphp
    <div class="cart-line">
        @include('partials.thumb', ['item' => $dish, 'class' => 'thumbnail'])
        <div class="line-name">
            <a href="{{ route('menu.show', $id) }}">{{ $dish['name'] }}</a>
            @unless(Menu::isAvailable($dish))<p class="stock-label">Habis di cabang ini</p>@endunless
            @unless($compact)
                <strong class="price">{{ Menu::rp($dish['price']) }}</strong>
                <form method="POST" action="{{ route('plate.remove', $id) }}">
                    @csrf <button class="plain-button muted">Hapus</button>
                </form>
            @endunless
        </div>
        <div class="quantity">
            <form method="POST" action="{{ route('plate.dec', $id) }}">@csrf<button aria-label="Kurangi {{ $dish['name'] }}">−</button></form>
            <strong>{{ $line['qty'] }}</strong>
            <form method="POST" action="{{ route('plate.add', $id) }}">@csrf<button aria-label="Tambah {{ $dish['name'] }}">+</button></form>
        </div>
        @if($compact)
            <strong>{{ Menu::rp($dish['price'] * $line['qty']) }}</strong>
            <form method="POST" action="{{ route('plate.remove', $id) }}">
                @csrf <button class="plain-button muted" aria-label="Hapus {{ $dish['name'] }}">×</button>
            </form>
        @endif
    </div>
@empty
    <p class="muted">Keranjang masih kosong.</p>
@endforelse
