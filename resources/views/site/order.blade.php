<x-layouts.site :title="'Order '.$order->number" :inline-errors="true">
    @php
        $flow = ['pending' => 'Order placed', 'confirmed' => 'Payment confirmed', 'ordered' => 'Ordered from supplier', 'in_transit' => 'On its way to Kampala', 'ready' => 'Ready for pick-up / delivery', 'completed' => 'Completed'];
        $hasGear = in_array('gear', $order->kinds());
        if (! $hasGear) { $flow = ['pending' => 'Booking placed', 'confirmed' => 'Payment confirmed', 'completed' => 'Trip done']; }
        $keys = array_keys($flow);
        $idx = array_search($order->status, $keys);
        $links = $order->groupLinks();
    @endphp
    <div class="wrap cart-layout">
        <div>
            <span class="eyebrow">Order {{ $order->number }}</span>
            <h1 style="font-size:clamp(36px,4.6vw,60px);letter-spacing:-.04em;margin:12px 0 14px">
                @if ($order->isPaid()) Thank you, <span class="serif">{{ Str::before($order->customer_name, ' ') }}.</span>
                @else One step left: <span class="serif">payment</span>
                @endif
            </h1>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:28px">
                <span class="status-pill status-pill--{{ $order->isPaid() ? 'paid' : 'unpaid' }}">{{ $order->isPaid() ? 'Paid' : 'Awaiting payment' }}</span>
                @if ($order->status !== 'pending')<span class="status-pill">{{ $order->status_label }}</span>@endif
                @if ($order->expected_delivery && $hasGear)<span class="status-pill">Expected {{ $order->expected_delivery->format('D j M') }}</span>@endif
            </div>

            @error('payment')<div class="flash flash--error" style="position:static;margin-bottom:20px">{{ $message }}</div>@enderror

            @foreach ($order->joiningDetails() as $d)
                <div class="joining" style="margin-bottom:24px">
                    <div class="joining__head">
                        <span class="eyebrow">{{ $d['kind'] === 'trip' ? 'Your trip' : 'Your stay' }}@isset($d['date']) · {{ $d['date'] }}@endisset</span>
                        <h3>{{ $d['name'] }}</h3>
                    </div>
                    @isset($d['link'])
                        <a href="{{ $d['link'] }}" target="_blank" rel="noopener" class="group-link">
                            <x-icon name="whatsapp"/>
                            <div style="flex:1"><b>Join the WhatsApp group</b><br><small class="muted">Meeting updates, lifts and photos are shared here.</small></div>
                            <span class="btn btn--wa btn--sm">Join</span>
                        </a>
                    @endisset
                    <div class="joining__facts">
                        @isset($d['meeting_point'])<div><small>Meeting point</small><b>{{ $d['meeting_point'] }}</b>@isset($d['map'])<a href="{{ $d['map'] }}" target="_blank" rel="noopener" class="link-arrow" style="font-size:13px;margin-top:4px">Open map <x-icon name="arrow-ur"/></a>@endisset</div>@endisset
                        @isset($d['departure_time'])<div><small>Departure</small><b>{{ $d['departure_time'] }}</b></div>@endisset
                        @isset($d['return_time'])<div><small>Back</small><b>{{ $d['return_time'] }}</b></div>@endisset
                        @if (! empty($d['guide']))<div><small>Trip leader</small><b>{{ $d['guide'] }}</b></div>@endif
                    </div>
                    @isset($d['info'])<div class="joining__info">{!! nl2br(e($d['info'])) !!}</div>@endisset
                    @if (! empty($d['gear_list']))
                        <details class="joining__pack"><summary>What to bring ({{ count($d['gear_list']) }} items)</summary><ul class="ticks" style="margin-top:12px">@foreach ($d['gear_list'] as $g)<li>{{ $g }}</li>@endforeach</ul><a href="{{ route('rentals') }}" class="link-arrow" style="margin-top:12px;font-size:14px">Hire what you're missing <x-icon name="arrow"/></a></details>
                    @endif
                </div>
            @endforeach

            @if (! $order->isPaid() && $order->status !== 'cancelled')
                <div class="pay-box" style="margin-bottom:28px">
                    <h3 style="font-size:22px">Pay {{ ugx($order->total) }}</h3>
                    @if (setting('momo_mtn_number') || setting('momo_airtel_number'))
                        <p class="muted" style="margin:0">Send Mobile Money to one of these numbers using <b>{{ $order->number }}</b> as the reason, then tap "I've paid" to send us the confirmation.</p>
                        <div class="momo">
                            @if (setting('momo_mtn_number'))<div><small>MTN MoMo</small><b>{{ setting('momo_mtn_number') }}</b></div>@endif
                            @if (setting('momo_airtel_number'))<div><small>Airtel Money</small><b>{{ setting('momo_airtel_number') }}</b></div>@endif
                        </div>
                        @if (setting('momo_account_name'))<small class="muted">Registered name: {{ setting('momo_account_name') }}</small>@endif
                        <a href="{{ wa_link('Hi, I have paid '.ugx($order->total).' for order '.$order->number.'. Name: '.$order->customer_name) }}" target="_blank" rel="noopener" class="btn btn--wa"><x-icon name="whatsapp"/><span>I've paid, send confirmation</span></a>
                    @endif
                    @if ($gateways)
                        <form method="POST" action="{{ route('orders.pay', [$order, 'token' => request('token')]) }}" style="display:flex;gap:10px;flex-wrap:wrap">
                            @csrf
                            @foreach ($gateways as $k => $label)
                                <button name="payment_method" value="{{ $k }}" class="btn btn--ember"><span>Pay online · {{ ucfirst($k) }}</span><x-icon name="arrow"/></button>
                            @endforeach
                        </form>
                    @endif
                    <small class="muted">Your WhatsApp group link and confirmation SMS are sent as soon as payment is confirmed.</small>
                </div>
            @endif

            <h3 class="block-title" style="font-size:24px">Progress</h3>
            <div class="timeline">
                @foreach ($flow as $k => $label)
                    @php($i = $loop->index)
                    <div @class(['tl', 'done' => $idx !== false && $i < $idx || ($order->status === 'completed'), 'now' => $i === $idx && $order->status !== 'completed'])>
                        <i>@if (($idx !== false && $i < $idx) || $order->status === 'completed')<x-icon name="check"/>@endif</i>
                        <div><b>{{ $label }}</b>@if ($k === 'confirmed' && $order->paid_at)<small>{{ $order->paid_at->format('j M, H:i') }}</small>@elseif ($k === 'pending')<small>{{ $order->created_at->format('j M, H:i') }}</small>@endif</div>
                    </div>
                @endforeach
            </div>
            @if ($order->status === 'cancelled')<p class="error-text">This order was cancelled.</p>@endif
        </div>

        <aside class="summary">
            <h3>Details</h3>
            @foreach ($order->items as $i)
                <div class="sum-row" style="gap:16px"><span>{{ $i->quantity }} × {{ $i->name }}<br><small class="muted">{{ $i->meta['detail'] ?? '' }}</small></span><span style="white-space:nowrap">{{ ugx($i->line_total) }}</span></div>
            @endforeach
            <div class="sum-row" style="border-top:1px solid var(--line);padding-top:12px"><span>Subtotal</span><span>{{ ugx($order->subtotal) }}</span></div>
            @if ($order->discount)<div class="sum-row"><span>Discount @if ($order->discountCode)({{ $order->discountCode->code }})@endif</span><span class="disc">−{{ ugx($order->discount) }}</span></div>@endif
            @if ($order->deposit)<div class="sum-row"><span>Deposits</span><span>{{ ugx($order->deposit) }}</span></div>@endif
            @if ($order->delivery_fee)<div class="sum-row"><span>Delivery</span><span>{{ ugx($order->delivery_fee) }}</span></div>@endif
            <div class="sum-row total"><span>Total</span><span>{{ ugx($order->total) }}</span></div>
            <div class="trust">
                <span>{{ $order->customer_name }} · {{ $order->customer_phone }}</span>
                @if ($order->delivery_address)<span>{{ $order->delivery_address }}</span>@endif
            </div>
            @guest
                <a href="{{ route('register') }}" class="btn btn--ghost btn--block"><span>Create an account to track orders</span></a>
            @endguest
            <a href="{{ wa_link('Hi, question about order '.$order->number) }}" target="_blank" rel="noopener" class="link-arrow" style="justify-self:start">Questions? WhatsApp us <x-icon name="arrow"/></a>
        </aside>
    </div>
    <div style="height:100px"></div>
</x-layouts.site>
