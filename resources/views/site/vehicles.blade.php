<x-layouts.site title="Vehicle hire" :over-hero="true">
    <x-page-hero section="page_vehicles" crumb="Vehicles"/>
    <section class="section" style="padding-top:60px">
        <div class="wrap">
            @if ($vehicles->count())
                <div class="grid grid--3" data-reveal data-reveal-stagger>
                    @foreach ($vehicles as $v)
                        <article class="vehicle">
                            <x-media :src="$v->image_url" :seed="$v->slug" :alt="$v->name" variant="moss"/>
                            <div class="vehicle__body">
                                <div class="meta-line"><span>{{ str_replace('_', ' ', $v->type) }}</span><span>{{ $v->seats }} seats</span>@if ($v->with_driver)<span>With driver</span>@endif</div>
                                <h3>{{ $v->name }}</h3>
                                @if ($v->summary)<p class="muted">{{ $v->summary }}</p>@endif
                                @if ($f = $v->featureList())<div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:14px">@foreach ($f as $x)<span class="tag tag--ghost">{{ $x }}</span>@endforeach</div>@endif
                                <div class="vehicle__foot">
                                    <b>{{ $v->price_per_day ? ugx($v->price_per_day).' / day' : 'Price on request' }}</b>
                                    @if ($v->is_available)
                                        <a href="{{ route('inquire', ['type' => 'vehicle', 'item' => $v->name]) }}" class="btn btn--sm btn--ember"><span>Request</span></a>
                                    @else
                                        <span class="tag">Coming soon</span>
                                    @endif
                                </div>
                                <a href="{{ wa_link('Hi, I would like to hire the '.$v->name.'.') }}" target="_blank" rel="noopener" class="link-arrow" style="font-size:13px;margin-top:12px">Ask on WhatsApp <x-icon name="arrow"/></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty"><h3>Fleet coming soon</h3><p>{{ content('page_vehicles.empty') }}</p><div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">@if (setting('contact_phone'))<a href="tel:{{ setting('contact_phone') }}" class="btn"><x-icon name="phone"/><span>{{ setting('contact_phone') }}</span></a>@endif<a href="{{ wa_link('Hi, I need transport for a trip.') }}" target="_blank" rel="noopener" class="btn btn--wa"><x-icon name="whatsapp"/><span>WhatsApp us</span></a></div></div>
            @endif
        </div>
    </section>
</x-layouts.site>
