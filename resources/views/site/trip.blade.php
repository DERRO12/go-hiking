<x-layouts.site :title="$trip->title" :description="$trip->summary" :og-image="$trip->image_url" :over-hero="true">
    @php
        $left = $trip->seatsLeft();
    @endphp
    <section class="trip-hero">
        <x-media :src="$trip->image_url" :seed="$trip->slug" :alt="$trip->title" :dark="true" data-parallax="10"/>
        <div class="wrap">
            <div class="crumbs"><a href="{{ route('trips') }}">Trips</a> / <span>{{ $trip->destination?->name ?? 'Uganda' }}</span></div>
            <h1 data-split>{{ $trip->title }}</h1>
            @if ($trip->summary)<p style="max-width:56ch;font-size:18px;color:rgba(243,240,231,.85)">{{ $trip->summary }}</p>@endif
            <div class="trip-facts">
                <div><small>Date</small><b>{{ $trip->start_date?->format('j M') ?? 'Flexible' }}@if ($trip->end_date && ! $trip->end_date->eq($trip->start_date))–{{ $trip->end_date->format('j M') }}@endif</b></div>
                <div><small>Duration</small><b>{{ $trip->duration_days }} {{ Str::plural('day', $trip->duration_days) }}</b></div>
                <div><small>Level</small><b>{{ ucfirst($trip->difficulty) }}</b></div>
                @if ($trip->distance)<div><small>Distance</small><b>{{ $trip->distance }}</b></div>@endif
                @if ($trip->elevation)<div><small>Elevation</small><b>{{ $trip->elevation }}</b></div>@endif
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap trip-layout">
            <div>
                @if ($trip->description)
                    <div class="prose" data-reveal>{!! $trip->description !!}</div>
                @endif

                <div class="trailmap" data-trailmap data-seed="{{ $trip->slug }}" data-photo-src="{{ $trip->image_url ?: setting('default_photo') }}" style="margin:48px 0;--photo:url('{{ $trip->gallery_urls[0] ?? $trip->image_url ?? setting('default_photo') }}')" data-reveal>
                    <span class="trailmap__label" data-trailmap-label>{{ $trip->destination?->name ?? 'Summit' }} {{ $trip->elevation ? '· '.$trip->elevation : '' }}</span>
                    <div class="trailmap__hud">
                        <span>{{ setting('effects_3d') === '1' ? 'Route preview · drag to rotate' : $trip->title }}</span>
                        <span>@if ($trip->meeting_point)Start <b>{{ $trip->meeting_point }}</b>@endif</span>
                    </div>
                </div>

                @if ($trip->video_embeds)
                    <h2 class="block-title">Watch the trail</h2>
                    <div class="videos" style="margin-bottom:56px" data-reveal>
                        @foreach ($trip->video_embeds as $v)
                            @if ($v['type'] === 'iframe')
                                <div @class(['video', 'video--portrait' => ! empty($v['portrait'])])><iframe src="{{ $v['src'] }}" title="{{ $trip->title }} video" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen></iframe></div>
                            @elseif ($v['type'] === 'video')
                                <div class="video"><video src="{{ $v['src'] }}" controls playsinline preload="metadata"></video></div>
                            @else
                                <a href="{{ $v['src'] }}" target="_blank" rel="noopener" class="video video--link"><x-icon name="youtube"/>Watch on {{ Str::of(parse_url($v['src'], PHP_URL_HOST))->replace('www.', '') }}</a>
                            @endif
                        @endforeach
                    </div>
                @endif

                @if ($trip->activePackages()->count())
                    <h2 class="block-title" id="packages">Choose your package</h2>
                    <div class="packages" data-reveal data-reveal-stagger>
                        @foreach ($trip->activePackages() as $pk)
                            <div @class(['package', 'package--popular' => $pk->is_popular])>
                                @if ($pk->is_popular)<span class="tag tag--ember package__badge">Most popular</span>@endif
                                <div><h3>{{ $pk->name }}</h3>@if ($pk->tagline)<p class="muted" style="margin:4px 0 0;font-size:14.5px">{{ $pk->tagline }}</p>@endif</div>
                                <div class="package__price">{{ ugx($pk->price) }} <small>/ person</small></div>
                                @if ($pk->price_fr || $pk->price_fnr)<div class="package__tiers">Foreign resident {{ ugx($pk->priceFor('fr')) }} · Non-resident {{ ugx($pk->priceFor('fnr')) }}</div>@endif
                                @if ($pk->accommodation)<div style="font-size:14px"><b>Stay:</b> {{ $pk->accommodation }}</div>@endif
                                @if ($inc = $pk->inclusionList())<ul class="ticks">@foreach ($inc as $i)<li>{{ $i }}</li>@endforeach</ul>@endif
                                <a href="#book" class="btn {{ $pk->is_popular ? 'btn--ember' : 'btn--ghost' }} btn--sm" data-pick-package="{{ $pk->id }}"><span>Choose {{ $pk->name }}</span></a>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($trip->itinerary)
                    <h2 class="block-title">Day by day</h2>
                    <div class="itinerary" data-reveal data-reveal-stagger>
                        @foreach ($trip->itinerary as $d)
                            <div class="day"><span class="day__n">Day {{ $d['day'] ?? $loop->iteration }}</span><div><h4>{{ $d['title'] }}</h4><p>{!! nl2br(e($d['details'])) !!}</p></div></div>
                        @endforeach
                    </div>
                @endif

                <div class="grid grid--2" style="margin-top:56px;gap:40px">
                    @if ($inc = $trip->listItems('includes'))
                        <div><h3 class="block-title" style="font-size:26px">What's included</h3><ul class="ticks">@foreach ($inc as $i)<li>{{ $i }}</li>@endforeach</ul></div>
                    @endif
                    @if ($exc = $trip->listItems('excludes'))
                        <div><h3 class="block-title" style="font-size:26px">Not included</h3><ul class="ticks ticks--x">@foreach ($exc as $i)<li>{{ $i }}</li>@endforeach</ul></div>
                    @endif
                </div>

                @if ($bring = $trip->listItems('gear_list'))
                    <div class="panel" style="margin-top:48px;background:var(--bone);border:0">
                        <div style="display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap">
                            <div><span class="eyebrow">Pack list</span><h3 style="font-size:28px;margin-top:10px">What to bring</h3></div>
                            <a href="{{ route('rentals') }}" class="btn btn--sm"><span>Hire what you're missing</span><x-icon name="arrow"/></a>
                        </div>
                        <ul class="ticks" style="columns:2;display:block;margin-top:18px">@foreach ($bring as $i)<li style="margin-bottom:10px;break-inside:avoid">{{ $i }}</li>@endforeach</ul>
                    </div>
                @endif

                <div class="info-cards">
                    <div class="info-card">
                        <h4><x-icon name="clock"/>Logistics</h4>
                        <ul class="ticks">
                            @if ($trip->meeting_point)<li>Meet at {{ $trip->meeting_point }}</li>@endif
                            @if ($trip->departure_time)<li>Departure {{ $trip->departure_time }}</li>@endif
                            @if ($trip->return_time)<li>Back {{ $trip->return_time }}</li>@endif
                            @if ($trip->min_age)<li>Age {{ $trip->min_age }}</li>@endif
                            @if ($trip->booking_deadline)<li>Bookings close {{ $trip->booking_deadline->format('D j M, H:i') }}</li>@endif
                        </ul>
                    </div>
                    @if ($req = $trip->listItems('requirements'))
                        <div class="info-card"><h4><x-icon name="shield"/>Requirements</h4><ul class="ticks">@foreach ($req as $r)<li>{{ $r }}</li>@endforeach</ul></div>
                    @endif
                    @if ($trip->cancellation_policy)
                        <div class="info-card"><h4><x-icon name="calendar"/>Cancellation</h4><p style="margin:0">{!! nl2br(e($trip->cancellation_policy)) !!}</p></div>
                    @endif
                </div>

                <div class="private-note">
                    <x-icon name="whatsapp"/>
                    <div><b>Unlocked after payment:</b> the trip WhatsApp group{{ $trip->guide_name ? ', your trip leader\'s contact' : '' }}{{ $trip->meeting_map_link ? ', the pick-up map pin' : '' }}{{ $trip->joining_info ? ' and joining instructions' : '' }}. Sent by SMS and shown on your order page and dashboard.</div>
                </div>

                @if ($trip->faqs)
                    <h3 class="block-title" style="font-size:28px;margin-top:56px">Questions about this trip</h3>
                    @foreach ($trip->faqs as $f)
                        <details class="faq-item" @if ($loop->first) open @endif><summary>{{ $f['question'] }}<i>+</i></summary><p>{!! nl2br(e($f['answer'])) !!}</p></details>
                    @endforeach
                @endif

                @if ($gear->count())
                    <h3 class="block-title" style="font-size:28px;margin-top:56px">Gear for this trip</h3>
                    <div class="grid grid--4">@foreach ($gear as $g)<x-product-card :product="$g"/>@endforeach</div>
                @endif
            </div>

            <aside class="book-card on-dark" id="book">
                <div>
                    <span class="eyebrow eyebrow--light">Book your seat</span>
                    <div style="display:flex;align-items:baseline;gap:10px;margin-top:10px">
                        @if ($trip->activePackages()->count())<span style="color:var(--sage);font-size:14px">from</span>@endif
                        <span style="font-family:var(--display);font-size:38px;font-weight:600;letter-spacing:-.03em">{{ ugx($trip->fromPrice()) }}</span>
                        <span style="color:var(--sage)">/ person</span>
                    </div>
                    @if ($trip->compare_price > $trip->price && ! $trip->activePackages()->count())<s style="color:var(--sage)">{{ ugx($trip->compare_price) }}</s>@endif
                    @if ($trip->hasTiers() && ! $trip->activePackages()->count())
                        <div class="tiers">
                            @foreach (\App\Models\Trip::TIERS as $k => $label)<div><small>{{ $label }}</small><b>{{ ugx($trip->priceFor($k)) }}</b></div>@endforeach
                        </div>
                    @endif
                    @if ($trip->price_note)<small style="color:var(--sage);display:block;margin-top:8px">{{ $trip->price_note }}</small>@endif
                </div>
                @php
                    $deps = $trip->openDepartures();
                    $pkgs = $trip->activePackages();
                    $tierKeys = array_keys(\App\Models\Trip::TIERS);
                    $showTiers = $trip->hasTiers() || $pkgs->contains(fn ($p) => $p->price_fr || $p->price_fnr);
                    $prices = [];
                    foreach (collect(['default' => null])->union($deps->keyBy('id')) as $dk => $d) {
                        foreach (collect(['default' => null])->union($pkgs->keyBy('id')) as $pk => $pkg) {
                            if ($pkgs->count() && $pk === 'default') continue;
                            $prices[$dk][$pk] = collect($tierKeys)->mapWithKeys(fn ($k) => [$k => $trip->priceFor($k, $d, $pkg)]);
                        }
                    }
                    $selPkg = $pkgs->firstWhere('id', (int) request('package')) ?? $pkgs->firstWhere('is_popular', true) ?? $pkgs->first();
                    $selected = request('dep') ? $deps->firstWhere('id', (int) request('dep')) : null;
                    $selected = ($selected && $selected->isBookable()) ? $selected : $trip->nextDeparture();
                @endphp
                @unless ($deps->count())
                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--sage);margin-bottom:8px"><span>{{ $left }} of {{ $trip->capacity }} seats left</span>@if ($trip->club)<span>Led by {{ $trip->club->name }}</span>@endif</div>
                        <div class="seats-bar"><i style="width:{{ $trip->capacity ? round(($trip->capacity - $left) / $trip->capacity * 100) : 0 }}%"></i></div>
                    </div>
                @endunless
                @if ($trip->isBookable())
                    <form method="POST" action="{{ route('cart.add') }}" class="grid" style="gap:14px" data-trip-book data-prices='@json($prices)'>
                        @csrf
                        <input type="hidden" name="kind" value="trip"><input type="hidden" name="id" value="{{ $trip->id }}">
                        @if ($pkgs->count())
                            <div class="dep-list pkg-list" role="radiogroup" aria-label="Package">
                                <span style="font-size:14px;font-weight:700">Choose a package</span>
                                @foreach ($pkgs as $pk)
                                    <label class="dep">
                                        <input type="radio" name="package" value="{{ $pk->id }}" @checked($selPkg?->id === $pk->id)>
                                        <span><b>{{ $pk->name }}@if ($pk->is_popular) <i class="pop">Popular</i>@endif</b><small>{{ $pk->tagline ?? $pk->accommodation }}</small></span>
                                        <em>{{ ugx($pk->price) }}</em>
                                    </label>
                                @endforeach
                            </div>
                            @error('package')<span class="error-text">{{ $message }}</span>@enderror
                        @endif
                        @if ($deps->count())
                            <div class="dep-list" role="radiogroup" aria-label="Departure date">
                                <span style="font-size:14px;font-weight:700">Choose a date</span>
                                @foreach ($deps as $d)
                                    @php($dl = $d->seatsLeft())
                                    <label @class(['dep', 'is-off' => ! $d->isBookable()])>
                                        <input type="radio" name="departure" value="{{ $d->id }}" data-left="{{ $dl }}" @checked($selected?->id === $d->id) @disabled(! $d->isBookable())>
                                        <span><b>{{ $d->label() }}</b><small>{{ $d->isBookable() ? $dl.' '.Str::plural('seat', $dl).' left' : ($dl ? 'Booking closed' : 'Full') }}@if ($d->note) · {{ $d->note }}@endif</small></span>
                                        <em>{{ $pkgs->count() ? ($d->price !== null && $d->price != $trip->price ? (($d->price > $trip->price ? '+' : '−').number_format(abs($d->price - $trip->price))) : '') : ugx($trip->priceFor('eac', $d)) }}</em>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                        @if ($showTiers)
                            <div class="field"><label style="color:var(--bone)">I am a</label><select name="tier" class="select">@foreach (\App\Models\Trip::TIERS as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach</select></div>
                        @endif
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                            <span style="font-size:14px;font-weight:700">Hikers</span>
                            <div class="stepper" data-stepper><button type="button" data-step="-1">−</button><input type="number" name="qty" value="1" min="1" max="{{ min($left, 20) }}"><button type="button" data-step="1">+</button></div>
                        </div>
                        <div class="estimate"><span>Per person <b data-each-out style="font-size:15px"></b></span><span>Total <b data-estimate-out></b></span></div>
                        <button name="buy_now" value="1" class="btn btn--ember btn--block"><span>Book &amp; pay</span><x-icon name="arrow"/></button>
                        <button class="btn btn--ghost btn--block" style="color:var(--bone)"><span>Add to bag, add gear</span></button>
                    </form>
                @else
                    <p style="color:var(--sage)">{{ $left <= 0 ? 'This trip is full.' : 'Bookings for this trip are closed.' }}</p>
                    <a href="{{ wa_link('Hi, please add me to the waitlist for '.$trip->title) }}" class="btn btn--wa" target="_blank" rel="noopener"><x-icon name="whatsapp"/><span>Join the waitlist</span></a>
                @endif
                <div class="grid" style="gap:10px;border-top:1px solid var(--line-l);padding-top:16px">
                    <div class="perk-line"><x-icon name="whatsapp"/><span>The trip WhatsApp group link is sent by SMS as soon as you pay.</span></div>
                    <div class="perk-line"><x-icon name="percent"/><span>Hiking with a club? Use your club code at checkout.</span></div>
                    <div class="perk-line"><x-icon name="tent"/><span>Add hire tents or bags to the same booking.</span></div>
                </div>
                <a href="{{ wa_link('Hi, I have a question about '.$trip->title.' '.route('trip', $trip)) }}" target="_blank" rel="noopener" style="font-size:14px;color:var(--sage);text-decoration:underline">Questions? Ask on WhatsApp</a>
            </aside>
        </div>
    </section>

    @if ($more->count())
        <section class="section section--bone">
            <div class="wrap">
                <div class="section-head"><div><span class="eyebrow">Also coming up</span><h2 style="font-size:clamp(30px,3.6vw,48px)">More trips</h2></div></div>
                <div class="grid grid--3">@foreach ($more as $t)<x-trip-card :trip="$t"/>@endforeach</div>
            </div>
        </section>
    @endif
    @if ($trip->isBookable())
        <div class="m-buybar" data-buybar="#book"><div><small>{{ $trip->title }}</small><b>{{ $trip->activePackages()->count() ? 'from ' : '' }}{{ ugx($trip->fromPrice()) }}</b></div><a href="#book" class="btn btn--ember"><span>Book now</span></a></div>
    @endif
</x-layouts.site>
