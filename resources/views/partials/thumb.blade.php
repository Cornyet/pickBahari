@php
    $imageSlug = $item['image_slug'] ?? $item['id'];
    $designImage = 'images/warteg-pojok/' . $imageSlug . '.webp';
    $image = is_file(public_path($designImage)) ? $designImage : 'images/menu/' . $imageSlug . '.jpg';
@endphp
<div class="dish-photo {{ $class ?? '' }}">
    @if (!empty($item['image_path']))
        <img src="{{ route('menu.photo', $item['id']) }}" alt="{{ $item['name'] }}" width="640" height="480" loading="lazy">
    @elseif (is_file(public_path($image)))
        <img src="{{ asset($image) }}" alt="{{ $item['name'] }}" width="640" height="480" loading="lazy">
    @else
        <span>Foto belum tersedia</span>
    @endif
</div>
