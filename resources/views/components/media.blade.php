@props(['src' => null, 'seed' => 'x', 'alt' => '', 'variant' => null, 'dark' => false])
<div {{ $attributes->merge(['class' => 'media']) }}>
    @if ($src)
        <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy">
    @else
        <x-scene-art :seed="$seed" :variant="$variant" :dark="$dark"/>
    @endif
</div>
