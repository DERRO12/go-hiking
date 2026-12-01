<x-layouts.site :title="$campsite->name" :description="$campsite->summary" :og-image="$campsite->image_url" :over-hero="true">
    <section class="trip-hero" style="min-height:72svh">
        <x-media :src="$campsite->image_url" :seed="$campsite->slug" :alt="$campsite->name" :dark="true" data-parallax="10"/>
        <div class="wrap">
            <div class="crumbs"><a href="{{ route('campsites') }}">Campsites</a> / <span>{{ $campsite->location }}</span></div>
            <h1 data-split>{{ $campsite->name }}</h1>
            @if ($campsite->summary)<p style="max-width:56ch;font-size:18px;color:rgba(243,240,231,.85)">{{ $campsite->summary }}</p>@endif
            <div class="trip-facts">
                <div><small>Per night</small><b>{{ ugx($campsite->price_per_night) }}</b></div>
                <div><small>Guests / pitch</small><b>{{ $campsite->max_guests }}</b></div>
                <div><small>Pitches</small><b>{{ $campsite->pitches }}</b></div>
                @if ($campsite->destination)<div><small>Area</small><b>{{ $campsite->destination->name }}</b></div>@endif
            </div>
        </div>
    </section>
    <section class="section">
        <div class="wrap trip-layout">
            <div>
                @if ($campsite->description)<div class="prose">{!! $campsite->description !!}</div>@endif
                @if ($am = $campsite->amenityList())
                    <h3 class="block-title" style="font-size:28px;margin-top:40px">On site</h3>
                    <ul class="ticks" style="columns:2;display:block">@foreach ($am as $a)<li style="margin-bottom:10px">{{ $a }}</li>@endforeach</ul>
                @endif
                @if ($campsite->video_embeds)
                    <h3 class="block-title" style="font-size:28px;margin-top:40px">See the site</h3>
                    <x-videos :embeds="$campsite->video_embeds" :title="$campsite->name"/>
                @endif
                @if ($campsite->map_link)
                    <a href="{{ $campsite->map_link }}" target="_blank" rel="noopener" class="btn btn--ghost" style="margin-top:28px"><x-icon name="pin"/><span>Open in Google Maps</span></a>
                @endif
                @if ($campsite->gallery_urls)
                    <div class="masonry" style="margin-top:40px">@foreach ($campsite->gallery_urls as $g)<figure><img src="{{ $g }}" alt="" loading="lazy"></figure>@endforeach</div>
                @endif
                @if ($rentals->count())
                    <h3 class="block-title" style="font-size:28px;margin-top:56px">Hire the camp kit</h3>
                    <div class="grid grid--4">@foreach ($rentals as $g)<x-product-card :product="$g" mode="hire"/>@endforeach</div>
                @endif
            </div>
            <aside class="book-card on-dark">
                <span class="eyebrow eyebrow--light">Reserve a pitch</span>
                <form method="POST" action="{{ route('cart.add') }}" class="grid" style="gap:14px" data-estimate="{{ $campsite->price_per_night }}" data-unit="night">
                    @csrf
                    <input type="hidden" name="kind" value="campsite"><input type="hidden" name="id" value="{{ $campsite->id }}">
                    <div class="form-grid">
                        <div class="field"><label>Arrive</label><input type="date" name="start" class="input" min="{{ today()->toDateString() }}" value="{{ today()->next('Friday')->toDateString() }}" required></div>
                        <div class="field"><label>Leave</label><input type="date" name="end" class="input" value="{{ today()->next('Friday')->addDays(2)->toDateString() }}" required></div>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center"><span style="font-size:14px;font-weight:700">Pitches</span>
                        <div class="stepper" data-stepper><button type="button" data-step="-1">−</button><input type="number" name="qty" value="1" min="1" max="{{ $campsite->pitches }}"><button type="button" data-step="1">+</button></div>
                    </div>
                    <div class="estimate">Total <b data-estimate-out></b></div>
                    <button name="buy_now" value="1" class="btn btn--ember btn--block"><span>Book &amp; pay</span><x-icon name="arrow"/></button>
                    <button class="btn btn--ghost btn--block" style="color:var(--bone)"><span>Add to bag</span></button>
                </form>
                <div class="perk-line"><x-icon name="whatsapp"/><span>Directions and the camp WhatsApp group arrive by SMS after payment.</span></div>
            </aside>
        </div>
    </section>
</x-layouts.site>
