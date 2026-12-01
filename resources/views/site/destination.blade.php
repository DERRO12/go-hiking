<x-layouts.site :title="$destination->name" :description="$destination->summary" :over-hero="true">
    <section class="trip-hero" style="min-height:70svh">
        <x-media :src="$destination->image_url" :seed="$destination->slug" :alt="$destination->name" :dark="true" data-parallax="10"/>
        <div class="wrap">
            <div class="crumbs"><a href="{{ route('destinations') }}">Destinations</a> / <span>{{ $destination->region }}</span></div>
            <h1 data-split>{{ $destination->name }}</h1>
            @if ($destination->summary)<p style="max-width:56ch;font-size:18px;color:rgba(243,240,231,.85)">{{ $destination->summary }}</p>@endif
            <div class="trip-facts">
                @if ($destination->region)<div><small>Region</small><b>{{ $destination->region }}</b></div>@endif
                @if ($destination->altitude)<div><small>Altitude</small><b>{{ $destination->altitude }}</b></div>@endif
                <div><small>Trips</small><b>{{ $trips->count() }}</b></div>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="wrap">
            <div class="two-col">
                <div class="prose">{!! $destination->description !!}</div>
                <div class="trailmap" data-trailmap data-seed="{{ $destination->slug }}" data-photo-src="{{ $destination->image_url ?: setting('default_photo') }}" style="--photo:url('{{ $destination->image_url ?: setting('default_photo') }}')"><span class="trailmap__label" data-trailmap-label>{{ $destination->name }}</span></div>
            </div>
            @if ($trips->count())
                <div class="section-head" style="margin-top:80px"><div><span class="eyebrow">Trips here</span><h2 style="font-size:clamp(30px,3.6vw,48px)">Go with us</h2></div></div>
                <div class="grid grid--3">@foreach ($trips as $t)<x-trip-card :trip="$t"/>@endforeach</div>
            @endif
            @if ($campsites->count())
                <div class="section-head" style="margin-top:80px"><div><span class="eyebrow">Stay</span><h2 style="font-size:clamp(30px,3.6vw,48px)">Campsites nearby</h2></div></div>
                <div class="grid grid--3">
                    @foreach ($campsites as $c)
                        <a href="{{ route('campsite', $c) }}" class="post-card"><x-media :src="$c->image_url" :seed="$c->slug"/><h3>{{ $c->name }}</h3><b>{{ ugx($c->price_per_night) }} / night</b></a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.site>
