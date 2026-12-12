<section data-nearby data-branch-form aria-labelledby="branch-choice-title">
    <h2 id="branch-choice-title">{{ $food ? 'Pilih warteg untuk '.$food['name'] : 'Pilih warteg' }}</h2>
    <p class="muted mt-2" data-nearby-status role="status">{{ $hasOpenBranches ? 'Urutkan dari lokasimu atau pilih cabang secara manual.' : 'Belum ada cabang yang bisa menerima pesanan untuk pilihan ini.' }}</p>
    @if ($branches->isEmpty())
        <p>Tidak ada cabang buka dengan menu yang cocok saat ini.</p>
        <a class="action action-outline" href="{{ $returnTo }}">Kembali</a>
    @else
        <button type="button" class="action action-outline mb-3" data-nearby-locate hidden>Gunakan lokasi saya</button>
        <form method="POST" action="{{ route('plate.warteg') }}">
            @csrf
            <input type="hidden" name="return_to" value="{{ $returnTo }}">
            @if ($food)
                <input type="hidden" name="food" value="{{ $food['id'] }}">
                <input type="hidden" name="quantity" value="{{ $quantity }}">
                @if ($checkOnly)<input type="hidden" name="check_only" value="1">@endif
            @endif
            <div class="nearby-list" data-nearby-list>
                @foreach ($branches as $entry)
                    @php $branch = $entry['branch']; @endphp
                    <label class="choice warteg-choice" data-warteg data-open="{{ $branch->is_open ? '1' : '0' }}" data-lat="{{ $branch->latitude }}" data-lng="{{ $branch->longitude }}" data-cart-losses="{{ $entry['cart_losses']->implode(', ') }}">
                        <input type="radio" name="warteg_id" value="{{ $branch->id }}" @disabled(!$branch->is_open) @required($branch->is_open)>
                        <span>
                            <span class="branch-picker-name">
                                <strong>{{ $branch->name }}</strong>
                                <x-branch-status :open="$branch->is_open" />
                            </span>
                            <small>{{ $branch->address ?: $branch->area }}</small>
                            <small class="warteg-distance" data-distance></small>
                            @if ($entry['match_count'])<small>{{ $entry['match_count'] }} rekomendasi tersedia</small>@endif
                            @if ($entry['cart_losses']->isNotEmpty())
                                <small>Habis di sini: {{ $entry['cart_losses']->implode(', ') }}</small>
                            @endif
                        </span>
                    </label>
                @endforeach
            </div>
            <label class="choice mt-3" data-branch-confirm>
                <input type="checkbox" name="confirm_remove" value="1">
                <span>Setuju keluarkan lauk yang habis di cabang pilihan <strong data-branch-losses></strong></span>
            </label>
            <button class="action mt-3" @disabled(!$hasOpenBranches)>{{ $food && !$checkOnly ? 'Pilih dan tambah lauk' : 'Pakai warteg ini' }}</button>
        </form>
    @endif
</section>
