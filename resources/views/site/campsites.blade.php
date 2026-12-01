<x-layouts.site title="Campsites" :over-hero="true">
    <x-page-hero section="page_campsites" crumb="Campsites"/>
    <section class="section--tight" style="padding-bottom:100px">
        <div class="wrap">
            @if ($campsites->count())
                <div class="grid grid--3" data-reveal data-reveal-stagger>
                    @foreach ($campsites as $c)
                        <a href="{{ route('campsite', $c) }}" class="post-card">
                            <x-media :src="$c->image_url" :seed="$c->slug" :alt="$c->name"/>
                            <div class="meta-line"><span>{{ $c->location ?? $c->destination?->name }}</span><span>{{ $c->pitches }} pitches</span></div>
                            <h3>{{ $c->name }}</h3>
                            <p>{{ Str::limit($c->summary, 120) }}</p>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:12px">@foreach (array_slice($c->amenityList(), 0, 4) as $a)<span class="tag tag--ghost">{{ $a }}</span>@endforeach</div>
                            <b>{{ ugx($c->price_per_night) }} <span class="muted" style="font-weight:500">/ pitch / night</span></b>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="empty"><h3>Campsites are coming soon</h3><p>We are scouting the best spots. Check back shortly.</p></div>
            @endif
        </div>
    </section>
</x-layouts.site>
