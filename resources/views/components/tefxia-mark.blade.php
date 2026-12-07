@props(['tone' => 'dark'])
{{-- Tefxia Outdoors mark: orange compass arc + north pointer over twin peaks with a winding trail.
     tone="dark" = for dark backgrounds (cream peaks), tone="light" = for light backgrounds (forest peaks). --}}
@php
    $peak = $tone === 'light' ? '#173C32' : '#F5F2EA';
    $snow = $tone === 'light' ? '#F5F2EA' : '#173C32';
    $base = $tone === 'light' ? '#173C32' : '#DBC6A2';
@endphp
<svg {{ $attributes->merge(['class' => 'brand-mark']) }} viewBox="0 0 120 100" fill="none" aria-hidden="true">
    <path d="M13 62 A47 47 0 0 1 107 62" stroke="#C86A3B" stroke-width="5.5" stroke-linecap="round"/>
    <path d="M18 44 l-6 -3 M102 44 l6 -3 M33 24 l-4 -5 M87 24 l4 -5" stroke="#C86A3B" stroke-width="3.5" stroke-linecap="round"/>
    <path d="M60 1 L65.5 15 L60 12 L54.5 15 Z" fill="#C86A3B"/>
    <path d="M6 84 L43 33 L57 51 L73 28 L114 84 Z" fill="{{ $peak }}"/>
    <path d="M43 33 L50.5 43.5 L46 41 L42 46.5 L38.5 40 Z M73 28 L81.5 40.5 L76.5 38 L71.5 44 L67 37 Z" fill="{{ $snow }}" opacity=".9"/>
    <path d="M4 87 Q60 71 116 87 Q60 99 4 87 Z" fill="{{ $base }}"/>
    <path d="M44 90 C56 84 74 86 66 78 C60 72 70 68 80 64" stroke="#C86A3B" stroke-width="3.5" stroke-linecap="round"/>
</svg>
