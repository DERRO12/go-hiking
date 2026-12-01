<x-layouts.site title="Checkout" :inline-errors="true" :hide-wa="true">
    @php
        $u = auth()->user();
    @endphp
    <form method="POST" action="{{ route('checkout.store') }}" class="wrap cart-layout">
        @csrf
        <div>
            <span class="eyebrow">Checkout</span>
            <h1 style="font-size:clamp(36px,4.6vw,58px);letter-spacing:-.04em;margin:12px 0 10px">Almost <span class="serif">there</span></h1>
            @guest
                <p class="muted">Have an account? <a href="{{ route('login') }}" style="text-decoration:underline">Log in</a> to track this order in your dashboard. Otherwise just check out as a guest.</p>
            @endguest

            <h3 class="block-title" style="font-size:24px;margin-top:32px">Your details</h3>
            <div class="form-grid">
                <div class="field"><label>Full name</label><input class="input" name="name" value="{{ old('name', $u?->name) }}" required autocomplete="name">@error('name')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field"><label>Phone (for SMS &amp; Mobile Money)</label><input class="input" name="phone" value="{{ old('phone', $u?->phone) }}" required placeholder="07XX XXX XXX" autocomplete="tel">@error('phone')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field full"><label>Email (optional)</label><input class="input" type="email" name="email" value="{{ old('email', $u?->email) }}" autocomplete="email">@error('email')<span class="error-text">{{ $message }}</span>@enderror</div>
                @if (collect($lines)->whereIn('kind', ['gear', 'rental'])->count())
                    @php
                        $fee = \App\Services\Cart::deliveryFee($lines, 'delivery');
                        $freeOver = (int) setting('free_delivery_over', 200000);
                    @endphp
                    <div class="full radio-cards" style="grid-template-columns:1fr 1fr" data-fulfilment data-fee="{{ $fee }}" data-base="{{ $total }}">
                        <label class="radio-card"><input type="radio" name="fulfilment" value="pickup" @checked(old('fulfilment', 'pickup') === 'pickup')><span><b>Pick up in Kampala</b><small>{{ setting('address', 'Our Kampala showroom') }} · free</small></span></label>
                        <label class="radio-card"><input type="radio" name="fulfilment" value="delivery" @checked(old('fulfilment') === 'delivery')><span><b>Deliver to me</b><small>{{ $fee ? ugx($fee) : 'Free' }}@if ($freeOver) · free over {{ ugx($freeOver) }}@endif</small></span></label>
                    </div>
                    <div class="field full" data-address><label>Delivery address</label><input class="input" name="address" value="{{ old('address') }}" placeholder="e.g. Ntinda, near Capital Shoppers">@error('address')<span class="error-text">Please add where we should deliver.</span>@enderror</div>
                    @if (setting('returns_days', 30))<p class="full muted" style="margin:0;font-size:13.5px">Returns accepted within {{ setting('returns_days', 30) }} days on unused gear.</p>@endif
                @endif
                <div class="field full"><label>Notes (sizes, dietary needs, who's coming)</label><textarea class="textarea" name="notes" style="min-height:90px">{{ old('notes') }}</textarea></div>
            </div>

            <h3 class="block-title" style="font-size:24px;margin-top:36px">Payment</h3>
            <div class="radio-cards">
                @foreach ($gateways as $key => $label)
                    <label class="radio-card">
                        <input type="radio" name="payment_method" value="{{ $key }}" @checked(old('payment_method', array_key_first($gateways)) === $key)>
                        <span><b>{{ $key === 'manual' ? 'Mobile Money (direct)' : 'Pay online' }}</b><small>{{ $label }}</small></span>
                    </label>
                @endforeach
            </div>
            @error('payment_method')<span class="error-text">{{ $message }}</span>@enderror
        </div>

        <aside class="summary">
            <h3>Order summary</h3>
            @foreach ($lines as $l)
                <div class="sum-row" style="gap:16px"><span>{{ $l['qty'] }} × {{ $l['name'] }}<br><small class="muted">{{ $l['detail'] }}</small></span><span style="white-space:nowrap">{{ ugx($l['line_total']) }}</span></div>
            @endforeach
            <div class="sum-row" style="border-top:1px solid var(--line);padding-top:12px"><span>Subtotal</span><span>{{ ugx($subtotal) }}</span></div>
            @if ($discount)<div class="sum-row"><span>Discount ({{ $code->code }})</span><span class="disc">−{{ ugx($discount) }}</span></div>@endif
            @if ($deposit)<div class="sum-row"><span>Refundable deposits</span><span>{{ ugx($deposit) }}</span></div>@endif
            <div class="sum-row" data-delivery-row hidden><span>Delivery</span><span data-delivery-out></span></div>
            <div class="sum-row total"><span>Total</span><span data-total-out>{{ ugx($total) }}</span></div>
            <button class="btn btn--ember btn--block"><span>Place order</span><x-icon name="arrow"/></button>
            <p class="muted" style="font-size:13px;margin:0">By placing the order you agree to our terms. Pre-order gear typically arrives in 7–10 days; we'll SMS you at every step.</p>
        </aside>
    </form>
    <div style="height:100px"></div>
</x-layouts.site>
