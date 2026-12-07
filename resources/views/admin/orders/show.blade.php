<x-layouts.admin :title="'Order '.$order->number">
    <div class="page-title">
        <div><a href="{{ route('admin.orders') }}" class="muted mono">← Orders</a><h1 style="margin-top:6px">{{ $order->number }}</h1><p>{{ $order->created_at->format('l j F Y, H:i') }}</p></div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="https://wa.me/{{ \App\Services\SmsService::normalizePhone($order->customer_phone) }}?text={{ rawurlencode('Hi '.$order->customer_name.', this is '.setting('site_name', 'Tefxia Outdoors').' about your order '.$order->number.'.') }}" target="_blank" class="btn btn--wa"><x-icon name="whatsapp"/>WhatsApp customer</a>
            <a href="{{ route('orders.show', [$order, 'token' => $order->access_token]) }}" target="_blank" class="btn btn--ghost"><x-icon name="eye"/>Customer view</a>
        </div>
    </div>

    <div class="grid g2">
        <div class="grid" style="align-content:start">
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Item</th><th>Type</th><th>Dates</th><th>Qty</th><th>Total</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $i)
                            <tr>
                                X
                                <td><span class="pill">{{ ucfirst($i->kind) }}</span></td>
                                <td class="mono">{{ $i->start_date?->format('j M') }}{{ $i->end_date ? ' → '.$i->end_date->format('j M') : '' }}</td>
                                <td>{{ $i->quantity }}</td>
                                <td style="white-space:nowrap">{{ ugx($i->line_total) }}</td>
                            </tr>
                        @endforeach
                        <tr><td colspan="4" style="text-align:right">Subtotal</td><td>{{ ugx($order->subtotal) }}</td></tr>
                        @if ($order->discount)<tr><td colspan="4" style="text-align:right">Discount {{ $order->discountCode?->code }}</td><td>−{{ ugx($order->discount) }}</td></tr>@endif
                        @if ($order->deposit)<tr><td colspan="4" style="text-align:right">Refundable deposits</td><td>{{ ugx($order->deposit) }}</td></tr>@endif
                        @if ($order->delivery_fee)<tr><td colspan="4" style="text-align:right">Delivery</td><td>{{ ugx($order->delivery_fee) }}</td></tr>@endif
                        <tr><td colspan="4" style="text-align:right;font-weight:800">Total</td><td style="font-weight:800">{{ ugx($order->total) }}</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h3>Update order</h3>
                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="form">
                    @csrf
                    <div class="f c4"><label>Status</label><select name="status" class="select">@foreach (\App\Models\Order::STATUSES as $k => $v)<option value="{{ $k }}" @selected($order->status === $k)>{{ $v }}</option>@endforeach</select></div>
                    <div class="f c4"><label>Expected delivery</label><input type="date" name="expected_delivery" value="{{ $order->expected_delivery?->format('Y-m-d') }}" class="input"></div>
                    <div class="f c4"><label>Commission</label><select name="commission_status" class="select">@foreach (['none' => 'None', 'pending' => 'Owed', 'paid' => 'Settled'] as $k => $v)<option value="{{ $k }}" @selected($order->commission_status === $k)>{{ $v }}</option>@endforeach</select></div>
                    <div class="f"><label>Notes</label><textarea name="notes" class="textarea">{{ $order->notes }}</textarea></div>
                    <div class="f"><button class="btn">Save</button><small>Customers get an SMS on status change when that's enabled in Settings.</small></div>
                </form>
            </div>

            @if ($order->payments->count())
                <div class="card">
                    <h3>Payment attempts</h3>
                    @foreach ($order->payments as $p)
                        <div class="list-row"><span><b>{{ ucfirst($p->gateway) }}</b> <span class="mono muted">{{ $p->reference }}</span><br><small class="muted">{{ $p->created_at->format('j M H:i') }}</small></span><span class="pill {{ in_array($p->status, ['successful']) ? 'pill--ok' : 'pill--warn' }}">{{ $p->status }}</span></div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="grid" style="align-content:start">
            <div class="card">
                <h3>Customer</h3>
                <p style="margin:0 0 4px"><b>{{ $order->customer_name }}</b></p>
                <p style="margin:0 0 4px"><span class="pill">{{ $order->fulfilment === 'delivery' ? 'Delivery' : 'Pick-up' }}</span></p>
                <p style="margin:0 0 4px"><a href="tel:{{ $order->customer_phone }}">{{ $order->customer_phone }}</a></p>
                @if ($order->customer_email)<p style="margin:0 0 4px">{{ $order->customer_email }}</p>@endif
                @if ($order->delivery_address)<p class="muted" style="margin:8px 0 0">{{ $order->delivery_address }}</p>@endif
                @if ($order->user)<p class="muted" style="margin:8px 0 0">Account: {{ $order->user->email }}</p>@endif
            </div>
            <div class="card">
                <h3>Payment</h3>
                <p><span class="pill {{ $order->isPaid() ? 'pill--ok' : 'pill--warn' }}">{{ ucfirst($order->payment_status) }}</span> @if ($order->paid_at)<span class="muted">{{ $order->paid_at->format('j M H:i') }} · {{ $order->payment_method }}</span>@endif</p>
                @if (! $order->isPaid())
                    <form method="POST" action="{{ route('admin.orders.paid', $order) }}" class="form" data-confirm="Mark this order as paid? The customer will get an SMS with their confirmation and WhatsApp group link.">
                        @csrf
                        <div class="f c6"><label>Method</label><select name="method" class="select"><option value="mtn_momo">MTN MoMo</option><option value="airtel_money">Airtel Money</option><option value="cash">Cash</option><option value="bank">Bank</option></select></div>
                        <div class="f c6"><label>Transaction ID</label><input name="reference" class="input"></div>
                        <div class="f"><button class="btn btn--ember"><x-icon name="check"/>Mark as paid &amp; notify</button></div>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.orders.sms', $order) }}">@csrf<button class="btn btn--ghost btn--sm"><x-icon name="sms"/>Resend confirmation SMS</button></form>
                @endif
            </div>
            @if ($order->club)
                <div class="card">
                    <h3>Partner club</h3>
                    <div class="list-row"><span>{{ $order->club->name }}</span><span class="mono">{{ $order->club->commission_rate }}%</span></div>
                    <div class="list-row"><span>Commission</span><b>{{ ugx($order->commission_amount) }}</b></div>
                    <div class="list-row"><span>Status</span><span class="pill">{{ ['none' => 'None', 'pending' => 'Owed', 'paid' => 'Settled'][$order->commission_status] }}</span></div>
                </div>
            @endif
            @php($links = $order->groupLinks())
            <div class="card">
                <h3>WhatsApp group links</h3>
                @if ($links)
                    @foreach ($links as $l)<div class="list-row"><span>{{ $l['name'] }}</span><a href="{{ $l['link'] }}" target="_blank" class="mono" style="text-decoration:underline">open</a></div>@endforeach
                @elseif ($order->isPaid())
                    <p class="muted" style="margin:0">No trip or campsite in this order, or no link set on it.</p>
                @else
                    <p class="muted" style="margin:0">Unlocked for the customer once the order is paid.</p>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
