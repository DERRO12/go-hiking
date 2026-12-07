@props(['context' => 'auto'])
{{-- context: "dark" (dark background), "light" (light background) or "auto" (header: swaps on scroll) --}}
@php
    $name = setting('site_name', 'Tefxia Outdoors');
    $onDark = setting('logo');                       // logo for dark backgrounds
    $onLight = setting('logo_light_bg') ?: $onDark;  // logo for light backgrounds
    $onDark = $onDark ?: $onLight;
    $h = (int) setting('logo_height', 36);
    $showName = setting('logo_show_name', '0') === '1';
@endphp
@if ($onDark || $onLight)
    @if ($context === 'dark')
        <img src="{{ media($onDark) }}" alt="{{ $name }}" style="height:{{ $h }}px">
    @elseif ($context === 'light')
        <img src="{{ media($onLight) }}" alt="{{ $name }}" style="height:{{ $h }}px">
    @else
        <img src="{{ media($onDark) }}" alt="{{ $name }}" class="logo-on-dark" style="height:{{ $h }}px">
        <img src="{{ media($onLight) }}" alt="" aria-hidden="true" class="logo-on-light" style="height:{{ $h }}px">
    @endif
    @if ($showName)<span>{{ $name }}</span>@endif
@else
    <x-tefxia-mark :tone="$context === 'light' ? 'light' : 'dark'"/>
    <span class="brand-word"><b>{{ strtoupper(strtok($name, ' ')) }}</b>@if (str_contains(trim($name), ' '))<small>{{ strtoupper(trim(substr(trim($name), strpos(trim($name), ' ')))) }}</small>@endif</span>
@endif
