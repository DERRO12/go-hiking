@props(['seed' => 'go', 'variant' => null, 'label' => null, 'dark' => false])
@if (setting("default_photo") && setting("effects_3d", "0") !== "1")
<img src="{{ setting("default_photo") }}" alt="{{ $label ?? "" }}" class="photo-fallback" loading="lazy" style="width:100%;height:100%;object-fit:cover">
@else
@php
    // Hand-tuned illustrated landscape used whenever the admin has not uploaded a photo.
    // Deterministic per seed so each item keeps its own look.
    $h = crc32((string) $seed);
    mt_srand($h);
    $palettes = [
        'dusk' => ['#1b2f2a', '#2c4a42', '#e7a46a', '#f2c69a', ['#3b574a', '#2c4639', '#1f3729', '#14261c']],
        'mist' => ['#c9d3c4', '#e7eadf', '#f4efe2', '#ffffff', ['#9fb09a', '#7b9278', '#536d53', '#2e4a33']],
        'dawn' => ['#2b3d4f', '#7d8f99', '#f0b48a', '#ffe3c4', ['#5b6f6c', '#425a50', '#2c4637', '#1a2f22']],
        'moss' => ['#dfe5d3', '#eef0e6', '#e9d9b8', '#fff6e0', ['#a9b99a', '#6b8f5e', '#3d6243', '#1f3a26']],
        'night' => ['#0a1711', '#173726', '#355a4a', '#cfe0b8', ['#22402f', '#1a3324', '#12261a', '#0b1a11']],
    ];
    $keys = $dark ? ["dusk", "dawn", "night"] : array_keys($palettes);
    $pal = $palettes[$variant && isset($palettes[$variant]) ? $variant : $keys[$h % count($keys)]];
    [$skyTop, $skyBot, $sunC, $glow, $ridges] = $pal;
    $id = 'sa'.substr(md5($seed.$variant), 0, 8);
    $sunX = mt_rand(180, 620);
    $sunY = mt_rand(150, 250);

    $ridge = function ($base, $amp, $rough) {
        $pts = [];
        $n = 24;
        $y = $base;
        for ($i = 0; $i <= $n; $i++) {
            $x = $i * (800 / $n);
            $y = $base - abs(sin($i * 0.55 + mt_rand(0, 100) / 30)) * $amp + mt_rand(-$rough, $rough);
            $pts[] = round($x).','.round($y);
        }
        return 'M0,600 L'.implode(' L', $pts).' L800,600 Z';
    };
    $layers = [
        [$ridges[0], $ridge(330, 120, 18)],
        [$ridges[1], $ridge(390, 90, 14)],
        [$ridges[2], $ridge(450, 70, 10)],
    ];
    $trees = [];
    for ($i = 0; $i < 38; $i++) {
        $x = mt_rand(-10, 810);
        $s = mt_rand(18, 46);
        $y = 520 + mt_rand(-30, 20);
        $trees[] = "M{$x},".($y - $s * 2)." L".($x + $s * 0.55).",{$y} L".($x - $s * 0.55).",{$y} Z";
    }
@endphp
<svg {{ $attributes->merge(['class' => 'scene-art']) }} viewBox="0 0 800 600" preserveAspectRatio="xMidYMid slice" role="img" aria-label="{{ $label ?? 'Illustrated landscape' }}">
    <defs>
        <linearGradient id="{{ $id }}s" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="{{ $skyTop }}"/>
            <stop offset="1" stop-color="{{ $skyBot }}"/>
        </linearGradient>
        <radialGradient id="{{ $id }}g" cx="{{ $sunX / 800 }}" cy="{{ $sunY / 600 }}" r=".5">
            <stop offset="0" stop-color="{{ $glow }}" stop-opacity=".75"/>
            <stop offset="1" stop-color="{{ $glow }}" stop-opacity="0"/>
        </radialGradient>
        <linearGradient id="{{ $id }}m" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#fff" stop-opacity="0"/>
            <stop offset="1" stop-color="#fff" stop-opacity=".16"/>
        </linearGradient>
    </defs>
    <rect width="800" height="600" fill="url(#{{ $id }}s)"/>
    <rect width="800" height="600" fill="url(#{{ $id }}g)"/>
    <circle cx="{{ $sunX }}" cy="{{ $sunY }}" r="{{ mt_rand(26, 44) }}" fill="{{ $sunC }}" opacity=".95"/>
    @foreach ($layers as $i => [$c, $d])
        <path d="{{ $d }}" fill="{{ $c }}"/>
        <rect y="{{ 300 + $i * 60 }}" width="800" height="120" fill="url(#{{ $id }}m)"/>
    @endforeach
    <path d="{{ $ridge(520, 30, 6) }}" fill="{{ $ridges[3] }}"/>
    <g fill="{{ $ridges[3] }}">
        @foreach ($trees as $t)<path d="{{ $t }}"/>@endforeach
    </g>
    @if ($label)
        <text x="28" y="570" font-family="JetBrains Mono, monospace" font-size="13" letter-spacing="2" fill="{{ $glow }}" opacity=".8">{{ strtoupper($label) }}</text>
    @endif
</svg>

@endif
