@props(['product'])
@if (setting("default_photo") && setting("effects_3d", "0") !== "1")
<img src="{{ setting("default_photo") }}" alt="{{ $product->name }}" class="photo-fallback" loading="lazy" style="width:100%;height:100%;object-fit:cover">
@else
@php
    // Studio-style placeholder for gear without a photo: soft backdrop, contour lines and a large line icon.
    $icon = $product->category->icon ?? 'backpack';
    $h = crc32($product->slug ?? 'x');
    $bgs = [['#e9ece2', '#d9dfcf'], ['#efe9dc', '#e2d8c3'], ['#e2e8e1', '#cfd9cf'], ['#ece7e0', '#ddd3c7']];
    [$a, $b] = $bgs[$h % count($bgs)];
    $id = 'ga'.substr(md5($product->slug ?? 'x'), 0, 6);
@endphp
<svg {{ $attributes->merge(['class' => 'scene-art']) }} viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" role="img" aria-label="{{ $product->name }}">
    <defs>
        <radialGradient id="{{ $id }}" cx=".5" cy=".42" r=".7"><stop offset="0" stop-color="{{ $a }}"/><stop offset="1" stop-color="{{ $b }}"/></radialGradient>
    </defs>
    <rect width="400" height="500" fill="url(#{{ $id }})"/>
    <g fill="none" stroke="#2f5a3a" stroke-opacity=".09">
        @for ($i = 1; $i < 12; $i++)
            <ellipse cx="{{ 200 + ($h % 60) - 30 }}" cy="{{ 220 + ($h % 40) - 20 }}" rx="{{ $i * 26 }}" ry="{{ $i * 19 }}" transform="rotate({{ $h % 50 - 25 }} 200 220)"/>
        @endfor
    </g>
    <ellipse cx="200" cy="395" rx="96" ry="12" fill="#0e1f17" opacity=".08"/>
    <g transform="translate(110 130) scale(7.5)" color="#173726">
        <x-icon :name="$icon" width="24" height="24" stroke-width="0.9"/>
    </g>
    <text x="24" y="474" font-family="JetBrains Mono, monospace" font-size="11" letter-spacing="2" fill="#5d6b61">{{ strtoupper($product->brand ?? 'GO HIKING') }}</text>
</svg>

@endif
