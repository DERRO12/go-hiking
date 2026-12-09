@php
    $featuredTrip = $trips->first();
    $bgMode = content('home_hero.bg_mode');
    $bgImage = content('home_hero.bg_image');
    $bgVideo = content('home_hero.bg_video');
    $useSlider = $bgMode === 'slider' && $slides->count() > 0;
    $counts = ['{gear}' => $stats['products'], '{trips}' => $stats['trips'], '{clubs}' => $stats['clubs']];
@endphp
<x-layouts.site :over-hero="true">

    {{-- ================= HERO ================= --}}
    <section @class(['hero', 'hero--overlay-'.content('home_hero.overlay'), 'hero--slider' => $useSlider]) data-hero-scene-wrap @if ($useSlider) data-hero-slider aria-roledescription="carousel" @endif>
        @if ($useSlider)
            @foreach ($slides as $s)
                @php
                    $hsStyle = collect([
                        '--hs-title' => $s->title_size ? $s->title_size.'px' : null,
                        '--hs-title-m' => $s->title_size_mobile ? $s->title_size_mobile.'px' : null,
                        '--hs-text' => $s->text_size ? $s->text_size.'px' : null,
                        '--hs-title-c' => preg_match('/^#[0-9a-fA-F]{6}$/', (string) $s->title_color) ? $s->title_color : null,
                        '--hs-accent-c' => preg_match('/^#[0-9a-fA-F]{6}$/', (string) $s->accent_color) ? $s->accent_color : null,
                        '--hs-text-c' => preg_match('/^#[0-9a-fA-F]{6}$/', (string) $s->text_color) ? $s->text_color : null,
                    ])->filter()->map(fn ($v, $k) => $k.':'.$v)->implode(';');
                @endphp
                <div @class(['hs-slide', 'is-active' => $loop->first]) @if ($hsStyle) style="{{ $hsStyle }}" @endif data-seconds="{{ max(3, $s->seconds) }}" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $slides->count() }}" @unless ($loop->first) aria-hidden="true" @endunless>
                    <div class="hs-media">
                        @if ($s->video)
                            <video src="{{ $s->video_url }}" @if ($s->image) poster="{{ $s->image_url }}" @endif muted loop playsinline preload="{{ $loop->first ? 'auto' : 'none' }}" @if ($loop->first) autoplay @endif></video>
                        @elseif ($s->image)
                            <img src="{{ $s->image_url }}" @if ($set = media_srcset($s->image)) srcset="{{ $set }}" sizes="100vw" @endif alt="" decoding="async" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                        @endif
                    </div>
                    <div @class(['wrap', 'hero__copy', 'hs-copy', 'hs-copy--center' => $s->align === 'center'])>
                        @if ($s->eyebrow)<span class="eyebrow eyebrow--light">{{ $s->eyebrow }}</span>@endif
                        @if ($loop->first)<h1 class="hs-title">{!! fancy($s->title) !!}</h1>@else<p class="hs-title" role="heading" aria-level="2">{!! fancy($s->title) !!}</p>@endif
                        @if ($s->text)<p class="hero__lead">{{ $s->text }}</p>@endif
                        <div class="hero__cta">
                            @if ($s->cta1_label)<a href="{{ url($s->cta1_link ?: '/shop') }}" class="btn btn--ember"><span>{{ $s->cta1_label }}</span><x-icon name="arrow"/></a>@endif
                            @if ($s->cta2_label)<a href="{{ url($s->cta2_link ?: '/trips') }}" class="btn btn--ghost" style="color:var(--bone)"><span>{{ $s->cta2_label }}</span></a>@endif
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="hero__shade"></div>
            @if ($slides->count() > 1)
                <div class="hs-controls wrap">
                    <div class="hs-bars">
                        @foreach ($slides as $s)<button type="button" class="hs-bar" data-go="{{ $loop->index }}" aria-label="Show slide {{ $loop->iteration }}"><i></i></button>@endforeach
                    </div>
                    <span class="hs-count mono"><b data-hs-current>01</b> / {{ str_pad($slides->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    <button type="button" class="hs-arrow" data-prev aria-label="Previous slide"><x-icon name="arrow" style="transform:rotate(180deg)"/></button>
                    <button type="button" class="hs-arrow" data-next aria-label="Next slide"><x-icon name="arrow"/></button>
                    <button type="button" class="hs-arrow" data-pause aria-label="Pause slideshow"><span class="hs-pause-ic"></span></button>
                </div>
            @endif
        @elseif ($bgMode === 'video' && $bgVideo)
            <video class="hero__media" src="{{ media($bgVideo) }}" @if ($bgImage) poster="{{ media($bgImage) }}" @endif autoplay muted loop playsinline aria-hidden="true"></video>
        @elseif ($bgMode === 'image' && $bgImage)
            <img class="hero__media" src="{{ media($bgImage) }}" alt="" aria-hidden="true">
        @else
            {{-- 3D depth effect applied to the real photo (or real video when one is set) --}}
            @php
                $sceneSrc = $bgVideo ? media($bgVideo) : media($bgImage ?: setting('default_photo'));
            @endphp
            @if ($bgImage || setting('default_photo'))<img class="hero__media" src="{{ media($bgImage ?: setting('default_photo')) }}" alt="" aria-hidden="true">@endif
            <div class="hero__scene" data-hero-scene data-src="{{ $sceneSrc }}" data-type="{{ $bgVideo ? 'video' : 'image' }}" data-poster="{{ media($bgImage) }}" aria-hidden="true"></div>
        @endif
        @unless ($useSlider)
        <div class="hero__shade"></div>
        <div class="wrap hero__copy" data-hero-copy>
            @if (content('home_hero.eyebrow'))<span class="eyebrow eyebrow--light">{{ content('home_hero.eyebrow') }}</span>@endif
            <h1 data-split data-delay="0.5">{!! fancy(content('home_hero.title')) !!}</h1>
            @if (content('home_hero.text'))<p class="hero__lead">{{ content('home_hero.text') }}</p>@endif
            <div class="hero__cta">
                @if (content('home_hero.cta1_label'))<a href="{{ url(content('home_hero.cta1_link') ?: '/shop') }}" class="btn btn--ember" data-magnetic><span>{{ content('home_hero.cta1_label') }}</span><x-icon name="arrow"/></a>@endif
                @if (content('home_hero.cta2_label'))<a href="{{ url(content('home_hero.cta2_link') ?: '/trips') }}" class="btn btn--ghost" style="color:var(--bone)"><span>{{ content('home_hero.cta2_label') }}</span></a>@endif
            </div>
        </div>
        @endunless
        <div class="hero__meta">
            <div class="wrap">
                <div class="hero__coords">
                    @foreach (content('home_hero.meta') as $i => $m)
                        <span>{{ $m['label'] ?? '' }}<b>{{ $m['value'] ?? '' }}</b></span>
                        @if ($i === 0 && $featuredTrip && content('home_hero.show_next_trip'))
                            <span>Next trip<b>{{ $featuredTrip->start_date?->format('j M') ?? 'Soon' }} · {{ Str::limit($featuredTrip->title, 26) }}</b></span>
                        @endif
                    @endforeach
                </div>
                @if (content('home_hero.scroll_label'))<div class="scroll-cue"><i></i>{{ content('home_hero.scroll_label') }}</div>@endif
            </div>
        </div>
    </section>

    {{-- ================= TILES (mockup: Shop gear / Book an adventure / Plan a safari) ================= --}}
    @if (content('home_tiles.show') && content('home_tiles.tiles'))
        <section class="pillar-tiles">
            <div class="wrap">
                <div class="grid grid--3" data-reveal data-reveal-stagger>
                    @foreach (content('home_tiles.tiles') as $t)
                        <a href="{{ url($t['link'] ?? '/') }}" class="ptile">
                            @if (! empty($t['image']))<img src="{{ media($t['image']) }}" alt="" loading="lazy">@endif
                            <div class="ptile__body"><div><small>{{ $t['sub'] ?? '' }}</small><b>{{ $t['label'] ?? '' }}</b></div><span class="arrow-dot"><x-icon name="arrow"/></span></div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= STRIP ================= --}}
    @if (content('home_strip.show') && content('home_strip.items'))
        <div class="strip" aria-hidden="true">
            <div class="strip__track" data-marquee="38">
                @foreach (content('home_strip.items') as $s)<span>{{ $s }}</span>@endforeach
            </div>
        </div>
    @endif

    {{-- ================= PROMISE ================= --}}
    @if (content('home_promise.show'))
        <section class="section">
            <div class="wrap">
                <div class="promise">
                    <div data-reveal>
                        <span class="eyebrow">{{ content('home_promise.eyebrow') }}</span>
                        <h2>{!! fancy(content('home_promise.title')) !!}</h2>
                        <p class="promise__lead">{{ content('home_promise.text') }}</p>
                        @if (content('home_promise.link_label'))<a href="{{ url(content('home_promise.link_url') ?: '/about') }}" class="link-arrow">{{ content('home_promise.link_label') }} <x-icon name="arrow"/></a>@endif
                    </div>
                    <div class="pillars" data-reveal data-reveal-stagger>
                        @foreach (content('home_promise.pillars') as $p)
                            <div class="pillar"><span class="pillar__n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div><h3>{{ $p['title'] ?? '' }}</h3><p>{{ $p['text'] ?? '' }}</p></div></div>
                        @endforeach
                    </div>
                </div>
                @if (content('home_promise.stats_show'))
                    <div class="stats" data-reveal data-reveal-stagger>
                        @foreach (content('home_promise.stats') as $s)
                            @php
                                $val = strtr($s['value'] ?? '', $counts);
                                preg_match('/^(\D*)(\d[\d,]*)(.*)$/', $val, $m);
                            @endphp
                            <div class="stat">
                                <b>@if ($m){{ $m[1] }}<span data-count="{{ str_replace(',', '', $m[2]) }}">0</span>{{ $m[3] }}@else{{ $val }}@endif</b>
                                <span>{{ $s['label'] ?? '' }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ================= CATEGORIES + GEAR ================= --}}
    @if (content('home_gear.show'))
        <section class="section section--bone">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow">{{ content('home_gear.eyebrow') }}</span><h2>{!! fancy(content('home_gear.title')) !!}</h2></div>
                    <p>{{ content('home_gear.text') }}</p>
                </div>
                @if (content('home_gear.show_categories') && $categories->count())
                    <div class="cat-tiles" data-reveal data-reveal-stagger>
                        @foreach ($categories as $c)
                            <a href="{{ route('shop', ['category' => $c->slug]) }}" class="cat-tile">
                                @if ($c->image)<span class="cat-tile__img"><img src="{{ media($c->image) }}" alt="{{ $c->name }}" loading="lazy" decoding="async"></span>@endif
                                <span class="cat-tile__body">
                                    <x-icon :name="$c->icon ?: 'leaf'"/>
                                    <b>{{ $c->name }}</b>
                                    @if ($c->description)<small>{{ $c->description }}</small>@else<small>{{ $c->products_count }} items</small>@endif
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
                <div class="grid grid--4" data-reveal data-reveal-stagger>
                    @foreach ($products as $p)<x-product-card :product="$p"/>@endforeach
                </div>
                <div style="text-align:center;margin-top:48px"><a href="{{ route('shop') }}" class="btn"><span>{{ content('home_gear.button') }}</span><x-icon name="arrow"/></a></div>
            </div>
        </section>
    @endif
    {{-- ================= TRUST BAR ================= --}}
    @if (content('home_trust.show'))
        <section class="trust-band">
            <div class="trust-band__bar">
                <div class="wrap trust-band__items">
                    @foreach (content('home_trust.items') as $t)
                        <div class="trust-band__item"><x-icon :name="$t['icon'] ?? 'shield'"/><span>{{ $t['label'] ?? '' }}</span></div>
                    @endforeach
                </div>
            </div>
            <div class="wrap trust-band__foot">
                <p class="trust-band__words">{{ content('home_trust.words') }}</p>
                @if (content('home_trust.button'))<a href="{{ url(content('home_trust.link') ?: '/shop') }}" class="btn btn--ember"><span>{{ content('home_trust.button') }}</span><x-icon name="arrow"/></a>@endif
            </div>
        </section>
    @endif


    {{-- ================= HOW ORDERING WORKS ================= --}}
    @if (content('home_steps.show'))
        <section class="section section--dark on-dark" data-glow>
            <div class="wrap" style="position:relative;z-index:1">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow">{{ content('home_steps.eyebrow') }}</span><h2>{!! fancy(content('home_steps.title')) !!}</h2></div>
                    <p>{{ content('home_steps.text') }}</p>
                </div>
                <div class="steps" data-reveal data-reveal-stagger>
                    @foreach (content('home_steps.steps') as $s)
                        <div class="step"><div class="step__dot">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div><h3>{{ $s['title'] ?? '' }}</h3><p>{{ $s['text'] ?? '' }}</p>@if (! empty($s['tag']))<small>{{ $s['tag'] }}</small>@endif</div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= TRIPS ================= --}}
    @if (content('home_trips.show'))
        <section class="section">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow">{{ content('home_trips.eyebrow') }}</span><h2>{!! fancy(content('home_trips.title')) !!}</h2></div>
                    <a href="{{ route('trips') }}" class="link-arrow">{{ content('home_trips.link') }} <x-icon name="arrow"/></a>
                </div>
                @if ($trips->count())
                    <div class="grid grid--3" data-reveal data-reveal-stagger>
                        @foreach ($trips->take(3) as $t)<x-trip-card :trip="$t"/>@endforeach
                    </div>
                @else
                    <div class="empty"><h3>New trips are being planned</h3><p>Join the list in the footer and we'll text you the moment dates drop.</p></div>
                @endif

                @if ($featuredTrip && content('home_trips.preview_show'))
                    <div class="two-col" style="margin-top:clamp(56px,8vw,110px);align-items:center">
                        <div data-reveal>
                            <span class="eyebrow">{{ content('home_trips.preview_eyebrow') }}</span>
                            <h2 style="font-size:clamp(32px,4vw,54px);margin:16px 0 18px">{!! fancy(content('home_trips.preview_title')) !!}</h2>
                            <p class="muted" style="max-width:44ch">{{ content('home_trips.preview_text') }}</p>
                            <ul class="ticks" style="margin:24px 0 30px">@foreach (content('home_trips.preview_points') as $pt)<li>{{ $pt }}</li>@endforeach</ul>
                            <a href="{{ route('trip', $featuredTrip) }}" class="btn"><span>View {{ Str::limit($featuredTrip->title, 28) }}</span><x-icon name="arrow"/></a>
                        </div>
                        <div class="trailmap" data-trailmap data-seed="{{ $featuredTrip->slug }}" data-photo-src="{{ $featuredTrip->image_url ?: setting('default_photo') }}" style="--photo:url('{{ $featuredTrip->image_url ?: setting('default_photo') }}')" data-reveal>
                            <span class="trailmap__label" data-trailmap-label>{{ $featuredTrip->destination?->name ?? 'Summit' }} {{ $featuredTrip->elevation ? '· '.$featuredTrip->elevation : '' }}</span>
                            <div class="trailmap__hud"><span>{{ $featuredTrip->title }}</span><span>@if ($featuredTrip->distance)Distance <b>{{ $featuredTrip->distance }}</b> · @endif Level <b>{{ ucfirst($featuredTrip->difficulty) }}</b></span></div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ================= MOUNTAINS & TRAILS ================= --}}
    @if (content('home_peaks.show') && $peaks->count() > 1)
        @php
            $maxM = $peaks->max('metres');
        @endphp
        <section class="section section--dark on-dark" data-glow>
            <div class="wrap" style="position:relative;z-index:1">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow">{{ content('home_peaks.eyebrow') }}</span><h2>{!! fancy(content('home_peaks.title')) !!}</h2></div>
                    <p>{{ content('home_peaks.text') }}</p>
                </div>
                <div class="peaks" data-reveal data-reveal-stagger>
                    @foreach ($peaks as $p)
                        @php
                            $diff = $p->trips->pluck('difficulty')->unique()->map(fn ($d) => ucfirst($d))->implode(' · ');
                        @endphp
                        <a href="{{ route('destinations.show', $p) }}" class="peak" style="--h:{{ max(18, round($p->metres / $maxM * 100)) }}%" tabindex="0">
                            <span class="peak__label"><b>{{ $p->name }}</b>{{ number_format($p->metres) }} m</span>
                            <span class="peak__shape"></span>
                            <span class="peak__card"><b>{{ $p->name }}</b>{{ $p->region }}<br>{{ number_format($p->metres) }} m · {{ $p->trips_count }} {{ Str::plural('trip', $p->trips_count) }}@if ($diff)<br>{{ $diff }}@endif</span>
                        </a>
                    @endforeach
                </div>
                <div style="display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-top:28px">
                    <a href="{{ route('calendar') }}" class="btn btn--light"><x-icon name="calendar"/><span>Expedition calendar</span></a>
                    <a href="{{ route('trips') }}" class="link-arrow" style="color:var(--bone)">All trips <x-icon name="arrow"/></a>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= HIRE ================= --}}
    @if (content('home_hire.show') && $rentals->count())
        <section class="section section--pine on-dark">
            <div class="wrap hire">
                <div data-reveal>
                    <span class="eyebrow">{{ content('home_hire.eyebrow') }}</span>
                    <h2 style="font-size:clamp(36px,5vw,66px);margin:16px 0 20px">{!! fancy(content('home_hire.title')) !!}</h2>
                    <p style="color:var(--sage);max-width:42ch">{{ content('home_hire.text') }}</p>
                    <a href="{{ route('rentals') }}" class="btn btn--light" style="margin-top:16px"><span>{{ content('home_hire.button') }}</span><x-icon name="arrow"/></a>
                </div>
                <div class="hire__list" data-reveal data-reveal-stagger>
                    @foreach ($rentals as $r)
                        <a href="{{ route('product', $r) }}#hire" class="hire-row">
                            <div class="media">@if ($r->image_url)<img src="{{ $r->image_url }}" alt="">@else<x-gear-art :product="$r"/>@endif</div>
                            <div><b>{{ $r->name }}</b><small>Deposit {{ ugx($r->rent_deposit ?? 0) }}, refunded on return</small></div>
                            <div class="price">{{ number_format($r->rent_price_per_day) }}<small>UGX / DAY</small></div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= VEHICLES ================= --}}
    @if (content('home_vehicles.show'))
        <section class="section--tight">
            <div class="wrap">
                <div class="cta-band" style="background:var(--ink);grid-template-columns:1.2fr 1fr" data-reveal>
                    <x-topo seed="vehicles"/>
                    <div>
                        <span class="eyebrow eyebrow--light">{{ content('home_vehicles.eyebrow') }}</span>
                        <h2 style="margin-top:16px;font-size:clamp(30px,4vw,52px)">{!! fancy(content('home_vehicles.title')) !!}</h2>
                        <p style="margin-top:14px">{{ content('home_vehicles.text') }}</p>
                        <a href="{{ route('vehicles') }}" class="btn btn--light"><x-icon name="truck"/><span>{{ content('home_vehicles.button') }}</span></a>
                    </div>
                    <div class="grid" style="gap:10px">
                        @forelse ($vehicles as $v)
                            <div class="hire-row" style="grid-template-columns:1fr auto"><div><b>{{ $v->name }}</b><small>{{ $v->seats }} seats{{ $v->with_driver ? ' · with driver' : '' }}</small></div><div class="price">{{ $v->is_available ? ($v->price_per_day ? number_format($v->price_per_day) : 'Ask') : 'Soon' }}@if ($v->is_available && $v->price_per_day)<small>UGX / DAY</small>@endif</div></div>
                        @empty
                            <div class="hire-row" style="grid-template-columns:1fr"><div><b>Fleet coming soon</b><small>Call or WhatsApp to arrange transport.</small></div></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= UGANDA SAFARIS (mockup bento) ================= --}}
    @if (content('home_safaris.show'))
        <section class="section">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow">{{ content('home_safaris.eyebrow') }}</span><h2>{!! fancy(content('home_safaris.title')) !!}</h2></div>
                    <a href="{{ route('safaris') }}" class="link-arrow">All safaris <x-icon name="arrow"/></a>
                </div>
                <div class="safari-bento" data-reveal data-reveal-stagger>
                    @php
                        $sTiles = $safariDestinations->concat($destinations->whereNotIn('id', $safariDestinations->pluck('id')))->take(5)->values();
                    @endphp
                    @if ($sTiles->get(0))
                        <a href="{{ route('destinations.show', $sTiles[0]) }}" class="sb-tile sb-tile--tall">@if ($sTiles[0]->image_url)<img src="{{ $sTiles[0]->image_url }}" alt="{{ $sTiles[0]->name }}" loading="lazy">@endif<div><b>{{ $sTiles[0]->name }}</b><small>{{ $sTiles[0]->region }}</small></div></a>
                    @endif
                    <div class="sb-feature">
                        @if (content('home_safaris.feature_image'))<img src="{{ media(content('home_safaris.feature_image')) }}" alt="" loading="lazy">@endif
                        <span class="subbrand" style="color:var(--sand)"><x-tefxia-mark style="width:26px;height:22px"/>{{ setting('site_name', 'Salama Trail') }} Safaris</span>
                        <h3>{{ content('home_safaris.feature_title') }}</h3>
                        <p>{{ content('home_safaris.feature_text') }}</p>
                        <a href="{{ route('safaris') }}" class="btn btn--ember btn--sm" style="margin-top:8px"><span>{{ content('home_safaris.button') }}</span></a>
                    </div>
                    @foreach ($sTiles->slice(1, 4) as $d)
                        <a href="{{ route('destinations.show', $d) }}" class="sb-tile">@if ($d->image_url)<img src="{{ $d->image_url }}" alt="{{ $d->name }}" loading="lazy">@endif<div><b>{{ $d->name }}</b><small>{{ $d->region }}</small></div></a>
                    @endforeach
                    @foreach ($safariTrips->take(max(0, 5 - $sTiles->count())) as $st)
                        <a href="{{ route('trip', $st) }}" class="sb-tile">@if ($st->image_url)<img src="{{ $st->image_url }}" alt="{{ $st->title }}" loading="lazy">@endif<div><b>{{ $st->title }}</b><small>from {{ ugx($st->fromPrice()) }}</small></div></a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= BRAND BANNER (mockup artwork) ================= --}}
    @if (content('home_banner.show') && content('home_banner.image'))
        <section class="section--tight brand-banner">
            <div class="wrap"><a href="{{ url(content('home_banner.link') ?: '/hikes') }}" data-reveal><img src="{{ media(content('home_banner.image')) }}" @if ($ss = media_srcset(content('home_banner.image'))) srcset="{{ $ss }}" sizes="(max-width: 1400px) 100vw, 1400px" @endif alt="{{ content('home_banner.alt') }}" loading="lazy"></a></div>
        </section>
    @endif

    {{-- ================= UGANDA HIKES (mockup split) ================= --}}
    @if (content('home_hikes.show'))
        <section class="section section--bone">
            <div class="wrap">
                <div class="section-head" data-reveal><div><span class="eyebrow">{{ content('home_hikes.eyebrow') }}</span><h2>{!! fancy(content('home_hikes.title')) !!}</h2></div></div>
                <div class="hike-split" data-reveal @if ($hikeTrips->count() > 1) data-quickbook @endif>
                    @if ($hikeTrips->count())
                        {{-- quick-book viewer: the selected trip's photo with book / WhatsApp actions --}}
                        <div class="hike-split__media qb-stage">
                            @foreach ($hikeTrips as $h)
                                @php
                                    $dep = $h->nextDeparture();
                                    $left = $dep ? $dep->seatsLeft() : $h->seatsLeft();
                                    $needsPkg = $h->activePackages()->count() > 0;
                                    $date = $h->nextDate()?->format('D j M Y') ?? 'Flexible dates';
                                @endphp
                                <div @class(['qb-panel', 'is-active' => $loop->first]) data-qb-panel="{{ $loop->index }}" @unless ($loop->first) aria-hidden="true" @endunless>
                                    @if ($h->image_url)<img src="{{ $h->image_url }}" @if ($set = media_srcset($h->image)) srcset="{{ $set }}" sizes="(max-width: 900px) 100vw, 60vw" @endif alt="{{ $h->title }}" loading="lazy" decoding="async">@endif
                                    <div class="qb-card">
                                        <div class="qb-card__top">
                                            <span class="qb-chip">{{ ucfirst($h->difficulty) }} · {{ $h->duration_days }} {{ Str::plural('day', $h->duration_days) }}</span>
                                            @if ($h->isBookable())<span class="qb-chip qb-chip--seats">{{ $left }} {{ Str::plural('seat', $left) }} left</span>@endif
                                        </div>
                                        <h4>{{ $h->title }}</h4>
                                        <p class="qb-meta"><x-icon name="calendar"/> {{ $date }}<span>from <b>{{ ugx($h->fromPrice()) }}</b></span></p>
                                        @if ($h->isBookable() && ! $needsPkg)
                                            <form method="POST" action="{{ route('cart.add') }}" class="qb-form">
                                                @csrf
                                                <input type="hidden" name="kind" value="trip"><input type="hidden" name="id" value="{{ $h->id }}">
                                                @if ($dep)<input type="hidden" name="departure" value="{{ $dep->id }}">@endif
                                                <div class="stepper qb-stepper" data-stepper aria-label="Hikers"><button type="button" data-step="-1" aria-label="Fewer">−</button><input type="number" name="qty" value="1" min="1" max="{{ max(1, min($left, 20)) }}" aria-label="Hikers"><button type="button" data-step="1" aria-label="More">+</button></div>
                                                <button name="buy_now" value="1" class="btn btn--ember"><span>Book now</span><x-icon name="arrow"/></button>
                                                <a href="{{ wa_link('Hi '.setting('site_name', 'Salama Trail').', I would like to book '.$h->title.' on '.$date.'.') }}" class="btn btn--wa" target="_blank" rel="noopener" aria-label="Book on WhatsApp"><x-icon name="whatsapp"/><span>WhatsApp</span></a>
                                            </form>
                                        @else
                                            <div class="qb-form">
                                                @if ($h->isBookable())
                                                    <a href="{{ route('trip', $h) }}#book" class="btn btn--ember"><span>Choose package &amp; book</span><x-icon name="arrow"/></a>
                                                @else
                                                    <a href="{{ route('trip', $h) }}" class="btn btn--ember"><span>See the trip</span><x-icon name="arrow"/></a>
                                                @endif
                                                <a href="{{ wa_link('Hi '.setting('site_name', 'Salama Trail').', I would like to book '.$h->title.' on '.$date.'.') }}" class="btn btn--wa" target="_blank" rel="noopener" aria-label="Book on WhatsApp"><x-icon name="whatsapp"/><span>WhatsApp</span></a>
                                            </div>
                                        @endif
                                        <a href="{{ route('trip', $h) }}" class="qb-more">Full itinerary &amp; details <x-icon name="arrow"/></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <a href="{{ route('hikes') }}" class="hike-split__media">
                            @if (content('home_hikes.image'))<img src="{{ media(content('home_hikes.image')) }}" alt="" loading="lazy">@endif
                            <span>{{ content('home_hikes.image_label') }}</span>
                        </a>
                    @endif
                    <div>
                        <span class="subbrand"><x-tefxia-mark tone="light" style="width:26px;height:22px"/>{{ setting('site_name', 'Salama Trail') }} Adventures</span>
                        <h3>{!! fancy(content('home_hikes.subtitle')) !!}</h3>
                        <p class="muted">{{ content('home_hikes.text') }}</p>
                        @if ($hikeTrips->count())
                            <ul class="hike-list" role="tablist" aria-label="Upcoming hikes">
                                @foreach ($hikeTrips as $h)
                                    <li><a href="{{ route('trip', $h) }}" role="tab" data-qb-pick="{{ $loop->index }}" @class(['is-active' => $loop->first]) aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                        @if ($h->image_url)<img class="hike-list__thumb" src="{{ $h->image_url }}" alt="" loading="lazy" decoding="async">@endif
                                        <span><b>{{ $h->title }}</b><small>{{ $h->nextDate()?->format('D j M') ?? 'Flexible' }} · {{ $h->duration_days }} {{ Str::plural('day', $h->duration_days) }} · {{ ucfirst($h->difficulty) }}</small></span><em>{{ ugx($h->fromPrice()) }}</em>
                                        <i class="qb-timer" aria-hidden="true"></i>
                                    </a></li>
                                @endforeach
                            </ul>
                        @endif
                        <a href="{{ route('hikes') }}" class="btn btn--ember"><span>{{ content('home_hikes.button') }}</span><x-icon name="arrow"/></a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= DESTINATIONS ================= --}}
    @if (content('home_destinations.show') && $destinations->count())
        <section class="section">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow">{{ content('home_destinations.eyebrow') }}</span><h2>{!! fancy(content('home_destinations.title')) !!}</h2></div>
                    <a href="{{ route('destinations') }}" class="link-arrow">All destinations <x-icon name="arrow"/></a>
                </div>
                <div class="dest-grid" data-reveal data-reveal-stagger>
                    @foreach ($destinations as $d)
                        <a href="{{ route('destinations.show', $d) }}" class="dest"><x-media :src="$d->image_url" :seed="$d->slug" :alt="$d->name"/><div><small>{{ $d->region }} @if ($d->altitude)· {{ $d->altitude }}@endif</small><h3>{{ $d->name }}</h3></div></a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= CAMPSITES ================= --}}
    @if (content('home_campsites.show') && $campsites->count())
        <section class="section section--bone">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow">{{ content('home_campsites.eyebrow') }}</span><h2>{!! fancy(content('home_campsites.title')) !!}</h2></div>
                    <p>{{ content('home_campsites.text') }}</p>
                </div>
                <div class="grid grid--3" data-reveal data-reveal-stagger>
                    @foreach ($campsites as $c)
                        <a href="{{ route('campsite', $c) }}" class="post-card">
                            <x-media :src="$c->image_url" :seed="$c->slug" :alt="$c->name"/>
                            <div class="meta-line"><span>{{ $c->location }}</span><span>Up to {{ $c->max_guests }} / pitch</span></div>
                            <h3>{{ $c->name }}</h3><p>{{ Str::limit($c->summary, 110) }}</p>
                            <b>{{ ugx($c->price_per_night) }} <span class="muted" style="font-weight:500">/ night</span></b>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= CLUBS ================= --}}
    @if (content('home_clubs.show'))
        <section class="section">
            <div class="wrap clubs-band">
                <div data-reveal>
                    <span class="eyebrow">{{ content('home_clubs.eyebrow') }}</span>
                    <h2 style="font-size:clamp(34px,4.6vw,62px);margin:16px 0 18px">{!! fancy(content('home_clubs.title')) !!}</h2>
                    <p class="muted" style="max-width:48ch">{{ content('home_clubs.text') }}</p>
                    <div class="club-perks">@foreach (content('home_clubs.perks') as $p)<div class="club-perk"><b>{{ $p['value'] ?? '' }}</b><span>{{ $p['label'] ?? '' }}</span></div>@endforeach</div>
                    <a href="{{ route('partners') }}" class="btn btn--ember"><span>{{ content('home_clubs.button') }}</span><x-icon name="arrow"/></a>
                </div>
                <div data-reveal>
                    @if ($clubs->count())
                        <p class="eyebrow" style="margin-bottom:18px">{{ content('home_clubs.list_title') }}</p>
                        <div class="club-logos">
                            @foreach ($clubs as $club)
                                <span class="club-chip"><i>@if ($club->image_url)<img src="{{ $club->image_url }}" alt="">@else{{ Str::upper(Str::substr($club->name, 0, 2)) }}@endif</i>{{ $club->name }}</span>
                            @endforeach
                        </div>
                    @endif
                    <div class="trailmap trailmap--light" style="margin-top:28px;aspect-ratio:16/11;--photo:url('{{ media(content('page_clubs.image')) ?: setting('default_photo') }}')" data-trailmap data-theme="light" data-seed="clubs-{{ now()->format('W') }}" data-photo-src="{{ media(content('page_clubs.image')) ?: setting('default_photo') }}">
                        <span class="trailmap__label" data-trailmap-label>{{ content('home_clubs.map_label') }}</span>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- ================= TESTIMONIALS ================= --}}
    @if (content('home_testimonials.show') && $testimonials->count())
        <section class="section">
            <div class="wrap">
                <div class="section-head" data-reveal><div><span class="eyebrow">{{ content('home_testimonials.eyebrow') }}</span><h2>{!! fancy(content('home_testimonials.title')) !!}</h2></div></div>
                <div class="quotes" data-reveal data-reveal-stagger>
                    @foreach ($testimonials->take(3) as $q)
                        <figure class="quote">
                            <span class="stars">{{ str_repeat('★', $q->rating) }}</span>
                            <blockquote>{{ $q->quote }}</blockquote>
                            <footer><span class="av">@if ($q->image_url)<img src="{{ $q->image_url }}" alt="">@else{{ Str::substr($q->name, 0, 1) }}@endif</span><span><b>{{ $q->name }}</b><small>{{ $q->role }}</small></span></footer>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= JOURNAL ================= --}}
    @if (content('home_journal.show') && $posts->count())
        <section class="section">
            <div class="wrap">
                <div class="section-head" data-reveal>
                    <div><span class="eyebrow">{{ content('home_journal.eyebrow') }}</span><h2>{!! fancy(content('home_journal.title')) !!}</h2></div>
                    <a href="{{ route('blog') }}" class="link-arrow">Read the journal <x-icon name="arrow"/></a>
                </div>
                <div class="grid grid--3" data-reveal data-reveal-stagger>
                    @foreach ($posts as $post)
                        <a href="{{ route('blog.show', $post) }}" class="post-card">
                            <x-media :src="$post->image_url" :seed="$post->slug" :alt="$post->title"/>
                            <div class="meta-line"><span>{{ $post->category }}</span><span>{{ $post->published_at?->format('j M Y') }}</span></div>
                            <h3>{{ $post->title }}</h3><p>{{ Str::limit($post->excerpt, 120) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= CTA ================= --}}
    @if (content('home_cta.show'))
        <section class="section--tight" style="padding-bottom:clamp(72px,10vw,120px)">
            <div class="wrap">
                <div class="cta-band" data-reveal>
                    <x-topo seed="cta"/>
                    <div><span class="eyebrow eyebrow--light">{{ content('home_cta.eyebrow') }}</span><h2 style="margin-top:16px">{!! fancy(content('home_cta.title')) !!}</h2></div>
                    <div>
                        <p>{{ content('home_cta.text') }}</p>
                        <div style="display:flex;gap:10px;flex-wrap:wrap">
                            <a href="{{ wa_link(content('home_cta.wa_message') ?? '') }}" target="_blank" rel="noopener" class="btn btn--wa"><x-icon name="whatsapp"/><span>{{ content('home_cta.wa_button') }}</span></a>
                            @if (setting('instagram') && content('home_cta.ig_button'))<a href="{{ setting('instagram') }}" target="_blank" rel="noopener" class="btn btn--ghost" style="color:var(--bone)"><span>{{ content('home_cta.ig_button') }}</span></a>@endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
