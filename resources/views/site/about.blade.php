<x-layouts.site title="Our story" :over-hero="true">
    <x-page-hero section="page_about" crumb="About"/>
    <section class="section">
        <div class="wrap two-col">
            <div class="prose" data-reveal>{!! $page?->body ?? '<p>Tell your story from the admin panel: Pages, then "about".</p>' !!}</div>
            <div class="trailmap" data-trailmap data-seed="our-story" style="--photo:url('{{ media(content('page_about.image')) ?: setting('default_photo') }}')" data-reveal data-photo-src="{{ media(content('page_about.image')) ?: setting('default_photo') }}"><span class="trailmap__label" data-trailmap-label>Where it started</span></div>
        </div>
    </section>
    @if ($team->count())
        <section class="section section--bone">
            <div class="wrap">
                <div class="section-head"><div><span class="eyebrow">The crew</span><h2>People behind <span class="serif">the packs</span></h2></div></div>
                <div class="team" data-reveal data-reveal-stagger>
                    @foreach ($team as $m)
                        <div>@if ($m->image_url)<x-media :src="$m->image_url" :alt="$m->name"/>@else<div class="media initials">{{ collect(explode(' ', $m->name))->map(fn ($w) => Str::substr($w, 0, 1))->take(2)->implode('') }}</div>@endif<b>{{ $m->name }}</b><small>{{ $m->role }}</small>@if ($m->bio)<p class="muted" style="font-size:14px;margin-top:8px">{{ $m->bio }}</p>@endif</div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
    @if ($testimonials->count())
        <section class="section">
            <div class="wrap">
                <div class="quotes">
                    @foreach ($testimonials as $q)
                        <figure class="quote"><span class="stars">{{ str_repeat('★', $q->rating) }}</span><blockquote>{{ $q->quote }}</blockquote><footer><span class="av">{{ Str::substr($q->name, 0, 1) }}</span><span><b>{{ $q->name }}</b><small>{{ $q->role }}</small></span></footer></figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
