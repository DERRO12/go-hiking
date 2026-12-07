@props(['product', 'mode' => 'buy'])
<article class="p-card">
    <a href="{{ route('product', $product) }}" class="media" aria-label="{{ $product->name }}">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <x-gear-art :product="$product"/>
        @endif
    </a>
    <div class="p-card__tags">
        @if ($mode === 'hire')
            <span class="tag tag--pine">Hire</span>
        @elseif ($product->availability === 'in_stock')
            <span class="tag tag--pine">In stock</span>
        @elseif ($product->availability === 'preorder')
            <span class="tag">Pre-order</span>
        @else
            <span class="tag tag--ghost">Sold out</span>
        @endif
        @if ($product->condition === 'used')
            <span class="tag tag--ghost" style="background:var(--paper)">Second Life</span>
        @endif
        @if ($mode !== 'hire' && $product->discount_percent)
            <span class="tag tag--ember">-{{ $product->discount_percent }}%</span>
        @endif
    </div>
    <div class="p-card__quick">
        @if ($mode === 'hire')
            <a href="{{ route('product', $product) }}#hire" class="btn btn--light">Pick dates</a>
        @elseif ($product->hasVariants())
            <a href="{{ route('product', $product) }}" class="btn btn--light" style="flex:1">Choose options</a>
        @elseif ($product->availability !== 'out_of_stock')
            <form method="POST" action="{{ route('cart.add') }}">
                @csrf
                <input type="hidden" name="kind" value="gear"><input type="hidden" name="id" value="{{ $product->id }}">
                <button class="btn btn--light">Add to bag</button>
            </form>
            <a href="{{ wa_link('Hi Tefxia Outdoors, I would like to order: '.$product->name.' ('.ugx($product->price).') '.route('product', $product)) }}" target="_blank" rel="noopener" class="btn btn--wa" style="flex:0 0 42px;padding:0" aria-label="Order on WhatsApp"><x-icon name="whatsapp"/></a>
        @endif
    </div>
    <div class="p-card__body">
        <span class="p-card__brand">{{ $product->brand ?? $product->category?->name }}</span>
        <a href="{{ route('product', $product) }}" class="p-card__name">{{ $product->name }}</a>
        @if ($mode === 'hire')
            <div class="p-card__price">{{ ugx($product->rent_price_per_day) }} <span class="muted" style="font-weight:500;font-size:14px">/ day</span></div>
            <a href="{{ route('product', $product) }}#hire" class="btn btn--ember btn--sm p-card__cart"><span>Pick dates</span></a>
        @else
            @php
                [$minP, $maxP] = $product->priceRange();
            @endphp
            <div class="p-card__price">{{ $minP !== $maxP ? 'From ' : '' }}{{ ugx($minP) }} @if ($product->compare_price && $product->compare_price > $product->price)<s>{{ ugx($product->compare_price) }}</s>@endif</div>
            @if ($product->hasVariants())
                @if ($sw = $product->swatches())<div class="p-card__swatches" aria-label="Colours">@foreach ($sw as $s)<i style="background:{{ $s['hex'] ?? '#999' }}" title="{{ $s['label'] }}"></i>@endforeach</div>@endif
                @foreach ($product->options as $o)
                    @if (($o['type'] ?? '') !== 'color')<span class="p-card__opts">{{ $o['name'] }}: {{ collect($o['values'])->pluck('label')->first() }}@if (count($o['values']) > 1)–{{ collect($o['values'])->pluck('label')->last() }}@endif</span>@endif
                @endforeach
            @endif
            @if ($product->availability === 'preorder')
                <span class="p-card__note">Ships in {{ $product->lead_time_days }} days</span>
            @endif
            @if ($product->hasVariants())
                <a href="{{ route('product', $product) }}" class="btn btn--ember btn--sm p-card__cart"><span>Choose options</span></a>
            @elseif ($product->availability !== 'out_of_stock')
                <form method="POST" action="{{ route('cart.add') }}" class="p-card__cart">
                    @csrf
                    <input type="hidden" name="kind" value="gear"><input type="hidden" name="id" value="{{ $product->id }}">
                    <button class="btn btn--ember btn--sm"><span>Add to cart</span></button>
                </form>
            @endif
        @endif
    </div>
</article>
