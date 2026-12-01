@props(['embeds' => [], 'title' => 'Video'])
@if ($embeds)
    <div class="videos" {{ $attributes }}>
        @foreach ($embeds as $v)
            @if ($v['type'] === 'iframe')
                <div @class(['video', 'video--portrait' => ! empty($v['portrait'])])><iframe src="{{ $v['src'] }}" title="{{ $title }}" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen></iframe></div>
            @elseif ($v['type'] === 'video')
                <div class="video"><video src="{{ $v['src'] }}" controls playsinline preload="metadata"></video></div>
            @else
                <a href="{{ $v['src'] }}" target="_blank" rel="noopener" class="video video--link"><x-icon name="youtube"/>Watch on {{ Str::of(parse_url($v['src'], PHP_URL_HOST))->replace('www.', '') }}</a>
            @endif
        @endforeach
    </div>
@endif
