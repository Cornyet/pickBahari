@php
    $designImage = 'images/warteg-pojok/' . $item['id'] . '.webp';
    $image = is_file(public_path($designImage)) ? $designImage : 'images/menu/' . $item['id'] . '.jpg';
@endphp
<div class="dish-photo {{ $class ?? '' }}">
    @if (is_file(public_path($image)))
        <img src="{{ asset($image) }}" alt="{{ $item['name'] }}" width="640" height="480" loading="lazy">
    @else
        <span>Foto belum tersedia</span>
    @endif
</div>
