<x-layouts.admin title="Orders">
    <div class="page-title"><div><h1>Orders &amp; bookings</h1><p>{{ $orders->total() }} total</p></div></div>
    <form class="toolbar" method="GET">
        <input class="input" name="q" value="{{ request('q') }}" placeholder="Order #, name or phone">
        <select name="payment_status" class="select" onchange="this.form.submit()">
            <option value="">Any payment</option>
            @foreach (['unpaid' => 'Unpaid', 'paid' => 'Paid', 'failed' => 'Failed', 'refunded' => 'Refunded'] as $k => $v)<option value="{{ $k }}" @selected(request('payment_status') === $k)>{{ $v }}</option>@endforeach
        </select>
        <select name="status" class="select" onchange="this.form.submit()">
            <option value="">Any status</option>
            @foreach (\App\Models\Order::STATUSES as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach
        </select>
        <select name="kind" class="select" onchange="this.form.submit()">
            <option value="">Any type</option>
            @foreach (['gear' => 'Gear', 'rental' => 'Hire', 'trip' => 'Trips', 'campsite' => 'Campsites'] as $k => $v)<option value="{{ $k }}" @selected(request('kind') === $k)>{{ $v }}</option>@endforeach
        </select>
        <button class="btn btn--ghost">Filter</button>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Club</th><th>Payment</th><th>Status</th><th>ETA</th></tr></thead>
            <tbody>
                @forelse ($orders as $o)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $o) }}" style="font-weight:700">{{ $o->number }}</a><br><small class="muted">{{ $o->created_at->format('j M, H:i') }}</small></td>
                        <td>{{ $o->customer_name }}<br><small class="muted">{{ $o->customer_phone }}</small></td>
                        <td>{{ Str::limit($o->items->map(fn ($i) => $i->quantity.'× '.$i->name)->implode(', '), 50) }}</td>
                        <td style="white-space:nowrap">{{ ugx($o->total) }}@if ($o->discount)<br><small class="muted">−{{ ugx($o->discount) }}</small>@endif</td>
                        <td>{{ $o->club?->name ?? '–' }}</td>
                        <td><span class="pill {{ $o->isPaid() ? 'pill--ok' : 'pill--warn' }}">{{ ucfirst($o->payment_status) }}</span><br><small class="muted">{{ $o->payment_method }}</small></td>
                        <td><span class="pill">{{ $o->status_label }}</span></td>
                        <td class="mono">{{ $o->expected_delivery?->format('j M') ?? '–' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="muted" style="text-align:center;padding:40px">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links('partials.pagination') }}
</x-layouts.admin>
