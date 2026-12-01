<x-layouts.admin title="Dashboard">
    <div class="page-title">
        <div><h1>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ Str::before(auth()->user()->name, ' ') }}</h1><p>Here's how the shop and trips are doing.</p></div>
        <div style="display:flex;gap:8px"><a href="{{ route('admin.resource.create', 'products') }}" class="btn btn--ghost"><x-icon name="plus"/>Gear</a><a href="{{ route('admin.resource.create', 'trips') }}" class="btn btn--ember"><x-icon name="plus"/>Trip</a></div>
    </div>

    @if (! $smsReady)
        <div class="notice"><x-icon name="sms"/>SMS is off. Customers won't get confirmations or WhatsApp group links by SMS until you add your EgoSMS details. <a href="{{ route('admin.settings') }}#sms">Open SMS settings</a></div>
    @endif
    @if ($lowSetup)
        <div class="notice"><x-icon name="whatsapp"/>Add your WhatsApp order number so "Order on WhatsApp" buttons work. <a href="{{ route('admin.settings') }}#social">Open settings</a></div>
    @endif

    <div class="grid g4" style="margin-bottom:16px">
        <div class="card kpi kpi--dark"><small>Revenue this month</small><b>{{ ugx($revenueMonth) }}</b><span>{{ ugx($revenue) }} all time</span></div>
        <div class="card kpi"><small>Orders</small><b>{{ $ordersCount }}</b><span>{{ $pendingCount }} awaiting payment</span></div>
        <div class="card kpi"><small>Pre-orders in progress</small><b>{{ $preorders }}</b><span>paid, not yet delivered</span></div>
        <div class="card kpi"><small>Commission owed</small><b>{{ ugx($commissionDue) }}</b><span><a href="{{ route('admin.commissions') }}" style="text-decoration:underline">to partner clubs</a></span></div>
    </div>

    <div class="grid g2" style="margin-bottom:16px">
        <div class="card">
            <h3>Paid revenue, last 30 days</h3>
            @php($max = max(1, $chart->max('value')))
            <div class="chart">
                @foreach ($chart as $d)
                    <div class="bar" style="height:{{ max(1, round($d['value'] / $max * 100)) }}%" data-tip="{{ $d['date'] }} · {{ ugx($d['value']) }}"></div>
                @endforeach
            </div>
            <div class="chart-x"><span>{{ $chart->first()['date'] }}</span><span>{{ $chart->last()['date'] }}</span></div>
        </div>
        <div class="card">
            <h3>Sales mix</h3>
            @php($mixTotal = max(1, $mix->sum()))
            <div class="mix">
                @foreach (['gear' => 'Gear', 'rental' => 'Hire', 'trip' => 'Trips', 'campsite' => 'Campsites'] as $k => $label)
                    <div class="mix-row"><span>{{ $label }}</span><span class="track"><i style="width:{{ round(($mix[$k] ?? 0) / $mixTotal * 100) }}%"></i></span><span class="mono" style="text-align:right">{{ ugx($mix[$k] ?? 0) }}</span></div>
                @endforeach
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:22px;padding-top:16px;border-top:1px solid var(--line)">
                <span class="muted">{{ $customers }} customers · {{ $subscribers }} subscribers</span>
                @if ($unread)<a href="{{ route('admin.resource.index', 'contact_messages') }}" style="font-weight:700;color:var(--ember)">{{ $unread }} new enquiries</a>@endif
            </div>
        </div>
    </div>

    <div class="grid g2">
        <div class="card" style="padding:0">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:20px 22px 6px"><h3 style="margin:0">Latest orders</h3><a href="{{ route('admin.orders') }}" class="btn btn--ghost btn--sm">All orders</a></div>
            <table>
                <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($recent as $o)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $o) }}" style="font-weight:700">{{ $o->number }}</a><br><small class="muted">{{ $o->created_at->diffForHumans() }}</small></td>
                            <td>{{ $o->customer_name }}<br><small class="muted">{{ $o->customer_phone }}</small></td>
                            <td style="white-space:nowrap">{{ ugx($o->total) }}</td>
                            <td><span class="pill {{ $o->isPaid() ? 'pill--ok' : 'pill--warn' }}">{{ ucfirst($o->payment_status) }}</span></td>
                            <td><span class="pill">{{ $o->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted" style="text-align:center;padding:30px">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="grid" style="align-content:start">
            <div class="card">
                <h3>Upcoming trips</h3>
                @forelse ($upcomingTrips as $t)
                    @php($booked = $t->bookedSeats())
                    <div class="list-row"><span><a href="{{ route('admin.resource.edit', ['trips', $t->id]) }}" style="font-weight:700">{{ $t->title }}</a><br><small class="muted">{{ $t->start_date->format('D j M') }} @unless ($t->whatsapp_group_link)· <span style="color:var(--clay)">no WhatsApp link</span>@endunless</small></span><span class="mono">{{ $booked }}/{{ $t->capacity }}</span></div>
                @empty
                    <p class="muted">No dated trips coming up.</p>
                @endforelse
            </div>
            <div class="card">
                <h3>Best sellers</h3>
                @forelse ($topProducts as $p)
                    <div class="list-row"><span>{{ $p->name }}<br><small class="muted">{{ $p->qty }} sold</small></span><span class="mono">{{ ugx($p->total) }}</span></div>
                @empty
                    <p class="muted">Sales will show here.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.admin>
