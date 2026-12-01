@props(['seed' => 'topo', 'color' => '#b7c4a5'])
@php
    mt_srand(crc32($seed));
    $cx = mt_rand(300, 900); $cy = mt_rand(150, 450);
    $rings = [];
    for ($i = 1; $i <= 22; $i++) {
        $pts = [];
        $r = $i * 34;
        for ($a = 0; $a <= 36; $a++) {
            $ang = $a / 36 * M_PI * 2;
            $wob = 1 + sin($ang * 3 + $i * 0.4) * 0.08 + sin($ang * 5 + $i) * 0.05;
            $pts[] = round($cx + cos($ang) * $r * 1.35 * $wob).','.round($cy + sin($ang) * $r * $wob);
        }
        $rings[] = 'M'.implode(' L', $pts).'Z';
    }
@endphp
<svg {{ $attributes->merge(['class' => 'topo']) }} viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <g fill="none" stroke="{{ $color }}" stroke-width="1">
        @foreach ($rings as $i => $d)
            <path d="{{ $d }}" stroke-opacity="{{ $i % 5 === 4 ? '.7' : '.35' }}"/>
        @endforeach
    </g>
</svg>
