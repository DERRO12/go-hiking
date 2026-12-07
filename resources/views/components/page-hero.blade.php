@props(['section', 'crumb' => null, 'title' => null, 'text' => null])
@php
    $img = content($section.'.image');
    $eyebrow = content($section.'.eyebrow');
@endphp
<section {{ $attributes->merge(['class' => 'page-hero'.($img ? ' page-hero--image' : '')]) }}>
    @if ($img)
        <div class="page-hero__bg"><img src="{{ media($img) }}" @if ($set = media_srcset($img)) srcset="{{ $set }}" sizes="100vw" @endif alt="" decoding="async" fetchpriority="high"></div>
    @else
        <x-topo :seed="$section"/>
    @endif
    <div class="wrap">
        <div class="crumbs"><a href="{{ route('home') }}">Home</a> / <span>{{ $crumb }}</span></div>
        @if ($eyebrow)<span class="eyebrow eyebrow--light" style="margin-top:18px;display:flex">{{ $eyebrow }}</span>@endif
        <h1 data-split>{!! $title ?? fancy(content($section.'.title')) !!}</h1>
        @if ($t = $text ?? content($section.'.text'))<p>{{ $t }}</p>@endif
        {{ $slot }}
    </div>
</section>
