<x-layouts.site :title="$key === 'safaris' ? 'Uganda safaris' : 'Uganda hikes'" :over-hero="true">
    <x-page-hero :section="$section" :crumb="$key === 'safaris' ? 'Safaris' : 'Hikes'">
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:26px">
            <a href="#trips" class="btn btn--ember"><span>{{ $key === 'safaris' ? 'Explore safaris' : 'Find a hike' }}</span><x-icon name="arrow"/></a>
            <a href="{{ route('inquire', ['type' => $key === 'safaris' ? 'private_trip' : 'group']) }}" class="btn btn--ghost" style="color:var(--paper)"><span>{{ $key === 'safaris' ? 'Plan a private safari' : 'Book a group hike' }}</span></a>
        </div>
    </x-page-hero>

    {{-- why us --}}
    <section class="section--tight">
        <div class="wrap">
            <div class="grid grid--3" data-reveal data-reveal-stagger>
                @foreach (content($section.'.promise') as $p)
                    <div class="pillar" style="border:1px solid var(--line);border-radius:var(--r)"><span class="pillar__n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $p['title'] ?? '' }}</h3><p>{{ $p['text'] ?? '' }}</p></div></div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- destinations bento (mockup layout) --}}
    @if ($destinations->count())
        <section class="section--tight" style="padding-top:0">
            <div class="wrap">
                <div class="section-head" data-reveal><div><span class="eyebrow">Where we go</span><h2>{{ $key === 'safaris' ? 'Parks & reserves' : 'Mountains & forests' }}</h2></div></div>
                <div class="safari-bento" data-reveal data-reveal-stagger>
                    @foreach ($destinations->take(5) as $d)
                        <a href="{{ route('destinations.show', $d) }}" @class(['sb-tile', 'sb-tile--tall' => $loop->first])>
                            @if ($d->image_url)<img src="{{ $d->image_url }}" alt="{{ $d->name }}" loading="lazy">@endif
                            <div><b>{{ $d->name }}</b><small>{{ $d->region }} · {{ $d->trips_count }} {{ Str::plural('trip', $d->trips_count) }}</small></div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- trips --}}
    <section class="section" id="trips" style="padding-top:40px">
        <div class="wrap">
            <div class="section-head" data-reveal>
                <div><span class="eyebrow">{{ setting('site_name', 'Salama Trail') }} {{ $key === 'safaris' ? 'Safaris' : 'Adventures' }}</span><h2>{{ $key === 'safaris' ? 'Upcoming safaris' : 'Upcoming hikes' }}</h2></div>
                <a href="{{ route('calendar') }}" class="link-arrow">Full calendar <x-icon name="arrow"/></a>
            </div>
            @if ($trips->count())
                <div class="grid grid--3" data-reveal data-reveal-stagger>
                    @foreach ($trips as $t)<x-trip-card :trip="$t"/>@endforeach
                </div>
            @else
                <div class="empty"><h3>New dates coming soon</h3><p>Tell us when you'd like to go and we'll plan it around you.</p><a href="{{ route('inquire', ['type' => 'private_trip']) }}" class="btn btn--ember"><span>Request dates</span></a></div>
            @endif
        </div>
    </section>

    <section class="section--tight" style="padding-bottom:clamp(72px,10vw,120px)">
        <div class="wrap">
            <div class="cta-band" data-reveal>
                <x-topo :seed="$key"/>
                <div>
                    <span class="eyebrow eyebrow--light">{{ $key === 'safaris' ? 'Tailor-made' : 'Groups & clubs' }}</span>
                    <h2 style="margin-top:16px">{!! fancy($key === 'safaris' ? 'Your dates. [Your safari.]' : 'Bring the crew. [We bring the gear.]') !!}</h2>
                </div>
                <div>
                    <p>{{ $key === 'safaris' ? 'Tell us who is travelling, your budget and what you want to see. We reply with a plan within 24 hours.' : 'Clubs, schools and teams get group rates, a club code and hire gear for anyone missing kit.' }}</p>
                    <div style="display:flex;gap:10px;flex-wrap:wrap">
                        <a href="{{ route('inquire', ['type' => $key === 'safaris' ? 'private_trip' : 'group']) }}" class="btn btn--ember"><span>Send an enquiry</span></a>
                        <a href="{{ wa_link($key === 'safaris' ? 'Hi '.setting('site_name', 'Salama Trail').', I would like to plan a safari.' : 'Hi '.setting('site_name', 'Salama Trail').', I would like to book a group hike.') }}" target="_blank" rel="noopener" class="btn btn--wa"><x-icon name="whatsapp"/><span>WhatsApp</span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>
