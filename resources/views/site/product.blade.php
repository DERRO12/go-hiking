<x-layouts.site :title="$product->name" :description="$product->summary" :og-image="$product->image_url">
    @php
        $images = array_values(array_filter(array_merge([$product->image_url], $product->gallery_urls)));
        $tab = $product->is_for_sale ? 'buy' : 'hire';
    @endphp
    <div class="wrap">
        <div class="pdp">
            <div class="pdp__gallery" data-gallery>
                <div class="media pdp__main">
                    @if ($images)
                        <img src="{{ $images[0] }}" alt="{{ $product->name }}" data-gallery-main>
                    @else
                        <x-gear-art :product="$product"/>
                    @endif
                </div>
                @if (count($images) > 1)
                    <div class="pdp__thumbs">
                        @foreach ($images as $i => $img)
                            <button type="button" data-gallery-thumb="{{ $img }}" @class(['is-active' => $i === 0])><img src="{{ $img }}" alt=""></button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <div class="crumbs" style="color:var(--muted)"><a href="{{ route('shop') }}">Shop</a>@if ($product->category) / <a href="{{ route('shop', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>@endif</div>
                <h1>{{ $product->name }}</h1>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    @if ($product->brand)<span class="tag tag--ghost">{{ $product->brand }}</span>@endif
                    @if ($product->level)<span class="tag tag--ghost">{{ ucfirst($product->level) }}</span>@endif
                    @if ($product->is_rentable)<span class="tag tag--pine">Available to hire</span>@endif
                </div>
                @if ($product->summary)<p class="muted" style="font-size:17px;margin-top:18px">{{ $product->summary }}</p>@endif

                <div class="pdp__box" data-tabs>
                    @if ($product->is_for_sale && $product->is_rentable)
                        <div class="pdp__tabs">
                            <button type="button" class="is-active" data-tab="buy">Buy · {{ ugx($product->price) }}</button>
                            <button type="button" data-tab="hire">Hire · {{ ugx($product->rent_price_per_day) }}/day</button>
                        </div>
                    @endif

                    @if ($product->is_for_sale)
                        <div data-panel="buy" class="grid" style="gap:16px">
                            @php
                                $hasV = $product->hasVariants();
                                [$minP, $maxP] = $product->priceRange();
                            @endphp
                            <div class="pdp__price" style="margin:0"><span data-v-price>{{ $hasV && $minP !== $maxP ? 'From '.ugx($minP) : ugx($product->price) }}</span> <s data-v-compare @if (! ($product->compare_price > $product->price)) hidden @endif>{{ ugx($product->compare_price) }}</s> @if ($product->compare_price > $product->price && ! $hasV)<span class="tag tag--ember">Save {{ $product->discount_percent }}%</span>@endif</div>
                            <div class="eta">
                                <x-icon :name="$product->availability === 'in_stock' ? 'truck' : 'ship'"/>
                                <div>
                                    <b data-v-avail>{{ $product->availability_label }}</b>
                                    <span data-v-eta data-lead="{{ $product->lead_time_days }}" @if ($product->availability === 'out_of_stock' && ! $hasV) hidden @endif>
                                        Order today, expected by <b style="display:inline" data-v-date>{{ $product->expectedDelivery()->format('l j M') }}</b>
                                    </span>
                                </div>
                            </div>
                            @if ($product->availability !== 'out_of_stock' || $hasV)
                                <form method="POST" action="{{ route('cart.add') }}" class="grid" style="gap:12px">
                                    @csrf
                                    <input type="hidden" name="kind" value="gear"><input type="hidden" name="id" value="{{ $product->id }}">
                                    @if ($hasV)
                                        <x-variant-picker :product="$product" mode="buy"/>
                                    @elseif (! empty($product->specs['Sizes']))
                                        <div class="field"><label>Size</label>
                                            <select name="size" class="select">@foreach (explode(',', $product->specs['Sizes']) as $s)<option>{{ trim($s) }}</option>@endforeach</select>
                                        </div>
                                    @endif
                                    <div style="display:flex;gap:10px">
                                        <div class="stepper" data-stepper><button type="button" data-step="-1">−</button><input type="number" name="qty" value="1" min="1" max="20"><button type="button" data-step="1">+</button></div>
                                        <button class="btn btn--ember" style="flex:1" data-v-buy><span>Add to bag</span><x-icon name="bag"/></button>
                                    </div>
                                    <div class="wa-row">
                                        <button name="buy_now" value="1" class="btn btn--ghost" data-v-buy><span>Buy now</span></button>
                                        <a data-v-wa href="{{ wa_link('Hi, I would like to order '.$product->name.' ('.ugx($product->price).'). '.route('product', $product)) }}" target="_blank" rel="noopener" class="btn btn--wa"><x-icon name="whatsapp"/><span>Order on WhatsApp</span></a>
                                    </div>
                                </form>
                            @else
                                <a href="{{ wa_link('Hi, please notify me when '.$product->name.' is back.') }}" class="btn btn--wa" target="_blank" rel="noopener"><x-icon name="whatsapp"/><span>Notify me on WhatsApp</span></a>
                            @endif
                        </div>
                    @endif

                    @if ($product->is_rentable)
                        <div data-panel="hire" id="hire" @if ($product->is_for_sale) hidden @endif>
                            <form method="POST" action="{{ route('cart.add') }}" class="grid" style="gap:14px" data-estimate="{{ $product->rent_price_per_day }}">
                                @csrf
                                <input type="hidden" name="kind" value="rental"><input type="hidden" name="id" value="{{ $product->id }}">
                                <div class="pdp__price" style="margin:0;font-size:26px"><span data-v-rent>{{ ugx($product->rent_price_per_day) }}</span> <span class="muted" style="font-size:15px;font-family:var(--sans)">per day</span></div>
                                @if ($product->hasVariants())<x-variant-picker :product="$product" mode="hire"/>@endif
                                <div class="form-grid">
                                    <div class="field"><label>Pick-up</label><input type="date" name="start" class="input" min="{{ today()->toDateString() }}" value="{{ today()->next('Friday')->toDateString() }}" required></div>
                                    <div class="field"><label>Return</label><input type="date" name="end" class="input" min="{{ today()->addDay()->toDateString() }}" value="{{ today()->next('Friday')->addDays(2)->toDateString() }}" required></div>
                                </div>
                                <div style="display:flex;gap:10px;align-items:center">
                                    <div class="stepper" data-stepper><button type="button" data-step="-1">−</button><input type="number" name="qty" value="1" min="1" max="{{ max(1, $product->rent_units ?: 10) }}"><button type="button" data-step="1">+</button></div>
                                    <div class="estimate" style="flex:1;justify-content:flex-end;gap:10px">Hire total <b data-estimate-out></b></div>
                                </div>
                                @if ($product->rent_deposit)<p class="muted" style="font-size:13.5px;margin:0">+ {{ ugx($product->rent_deposit) }} refundable deposit per item, returned when the gear comes back.</p>@endif
                                <button class="btn btn--ember"><span>Reserve for these dates</span><x-icon name="arrow"/></button>
                            </form>
                        </div>
                    @endif
                </div>

                <ul class="ticks" style="margin-bottom:28px">
                    <li>Pay with MTN / Airtel Mobile Money or card</li>
                    @if ((int) setting('free_delivery_over', 200000))<li>Free Kampala delivery on orders over {{ ugx((int) setting('free_delivery_over', 200000)) }}, or pick up free</li>@endif
                    @if ((int) setting('returns_days', 30))<li>Returns within {{ setting('returns_days', 30) }} days on unused gear</li>@endif
                    @if ($product->condition === 'used')<li>Second Life: pre-loved, checked and cleaned by our team</li>@endif
                    <li>SMS updates from order to pick-up</li>
                    <li>Club members: apply your club code at checkout</li>
                </ul>

                @if ($product->description)
                    <h3 class="block-title" style="font-size:26px;margin-top:36px">About this gear</h3>
                    <div class="prose">{!! $product->description !!}</div>
                @endif

                @if ($product->specs)
                    <h3 class="block-title" style="font-size:26px;margin-top:36px">Specs</h3>
                    <table class="specs">
                        @foreach ($product->specs as $k => $v)
                            <tr><td>{{ $k }}</td><td>{{ $v }}</td></tr>
                        @endforeach
                    </table>
                @endif
            </div>
        </div>

        @if ($related->count())
            <section class="section">
                <div class="section-head"><div><span class="eyebrow">Pairs well with</span><h2 style="font-size:clamp(30px,3.6vw,48px)">Complete the <span class="serif">kit</span></h2></div></div>
                <div class="grid grid--4">
                    @foreach ($related as $p)<x-product-card :product="$p"/>@endforeach
                </div>
            </section>
        @else
            <div style="height:100px"></div>
        @endif
    </div>
    <div class="m-buybar" data-buybar=".pdp__box"><div><small>{{ $product->name }}</small><b>{{ ugx($product->is_for_sale ? $product->priceRange()[0] : $product->rent_price_per_day) }}</b></div><a href="#buy" class="btn btn--ember" data-buybar-go><span>{{ $product->is_for_sale ? 'Add to bag' : 'Hire' }}</span></a></div>
</x-layouts.site>
