@props(['context' => 'auto'])
{{-- context: "dark" (dark background), "light" (light background) or "auto" (header: swaps on scroll) --}}
@php
    $name = setting('site_name', 'Go Hiking');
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
    <svg viewBox="0 0 34 34" fill="none"><circle cx="17" cy="17" r="16" stroke="currentColor" stroke-opacity=".35"/><path d="M6 24l7.5-11.5 4.2 6.2 2.8-3.7L28 24H6z" fill="currentColor"/><circle cx="23.5" cy="10" r="2.3" fill="#e07a2f"/></svg>
    <span>{{ $name }}</span>
@endif
