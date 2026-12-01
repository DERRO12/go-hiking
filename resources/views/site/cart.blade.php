<x-layouts.site title="Your bag" :inline-errors="true" :hide-wa="true">
    <div class="wrap cart-layout">
        <div>
            <span class="eyebrow">Your bag</span>
            <h1 style="font-size:clamp(38px,5vw,64px);letter-spacing:-.04em;margin:12px 0 24px">Ready to <span class="serif">head out?</span></h1>
            @if ($lines)
                <form method="POST" action="{{ route('cart.update') }}" id="cart-form">@csrf</form>
                @foreach ($lines as $l)
                    <div class="cart-line">
                        <div class="media">@if ($l['image'])<img src="{{ $l['image'] }}" alt="">@elseif ($l['model'] instanceof \App\Models\Product)<x-gear-art :product="$l['model']"/>@else<x-scene-art :seed="$l['model']->slug"/>@endif</div>
                        <div>
                            <span class="kind">{{ ['gear' => 'Gear · '.($l['model']->availability === 'preorder' ? 'pre-order' : 'in stock'), 'rental' => 'Hire', 'trip' => 'Trip', 'campsite' => 'Campsite'][$l['kind']] }}</span>
                            <h3>{{ $l['name'] }}</h3>
                            <small>{{ $l['detail'] }} @if (! empty($l['opts']['size']))· Size {{ $l['opts']['size'] }}@endif</small>
                            @if ($l['deposit'])<small>Refundable deposit {{ ugx($l['deposit']) }}</small>@endif
                        </div>
                        <div class="cart-line__right">
                            <b>{{ ugx($l['line_total']) }}</b>
                            <div style="display:flex;gap:8px;align-items:center">
                                <div class="stepper" data-stepper style="height:40px"><button type="button" data-step="-1">−</button><input form="cart-form" type="number" name="qty[{{ $l['key'] }}]" value="{{ $l['qty'] }}" min="0" max="50" onchange="this.form.submit()"><button type="button" data-step="1">+</button></div>
                                <form method="POST" action="{{ route('cart.remove') }}">@csrf<input type="hidden" name="key" value="{{ $l['key'] }}"><button class="icon-btn" aria-label="Remove"><x-icon name="trash"/></button></form>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div style="display:flex;gap:12px;margin-top:24px;flex-wrap:wrap">
                    <a href="{{ route('shop') }}" class="link-arrow">Keep shopping <x-icon name="arrow"/></a>
                    <a href="{{ route('rentals') }}" class="link-arrow">Add hire gear <x-icon name="arrow"/></a>
                </div>
            @else
                <div class="empty"><h3>Your bag is empty</h3><p>Start with the essentials, or find a trip to join.</p><div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap"><a href="{{ route('shop') }}" class="btn"><span>Shop gear</span></a><a href="{{ route('trips') }}" class="btn btn--ghost"><span>Find a trip</span></a></div></div>
            @endif
        </div>

        @if ($lines)
            <aside class="summary">
                <h3>Summary</h3>
                <form method="POST" action="{{ route('cart.code') }}" class="code-form">
                    @csrf
                    <input class="input" name="code" placeholder="Club or promo code" value="{{ $code?->code }}" aria-label="Discount code">
                    <button class="btn btn--sm">{{ $code ? 'Update' : 'Apply' }}</button>
                </form>
                @error('code')<span class="error-text">{{ $message }}</span>@enderror
                @if ($code)
                    <div class="eta" style="padding:10px 14px"><x-icon name="percent"/><div><b>{{ $code->code }}</b> {{ $code->label() }}@if ($code->club) · {{ $code->club->name }}@endif</div></div>
                @endif
                <div class="sum-row"><span>Subtotal</span><span>{{ ugx($subtotal) }}</span></div>
                @if ($discount)<div class="sum-row"><span>Discount</span><span class="disc">−{{ ugx($discount) }}</span></div>@endif
                @if ($deposit)<div class="sum-row"><span>Hire deposits (refundable)</span><span>{{ ugx($deposit) }}</span></div>@endif
                <div class="sum-row total"><span>Total</span><span>{{ ugx($total) }}</span></div>
                <a href="{{ route('checkout') }}" class="btn btn--ember btn--block"><span>Checkout</span><x-icon name="arrow"/></a>
                @php($waText = "Hi, I'd like to order:\n".collect($lines)->map(fn ($l) => '• '.$l['qty'].' × '.$l['name'].' ('.$l['detail'].') '.ugx($l['line_total']))->implode("\n")."\nTotal: ".ugx($total).($code ? "\nCode: ".$code->code : ''))
                <a href="{{ wa_link($waText) }}" target="_blank" rel="noopener" class="btn btn--wa btn--block"><x-icon name="whatsapp"/><span>Send order on WhatsApp</span></a>
                <div class="trust">
                    <span>✓ MTN &amp; Airtel Mobile Money, cards</span>
                    <span>✓ SMS confirmation and tracking</span>
                    <span>✓ Trip WhatsApp group link sent after payment</span>
                </div>
            </aside>
        @endif
    </div>
    <div style="height:100px"></div>
</x-layouts.site>
