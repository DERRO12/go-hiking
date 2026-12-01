<x-layouts.site title="My dashboard">
    <div class="wrap acct">
        <div class="acct__head">
            <div>
                <span class="eyebrow">Dashboard</span>
                <h1 style="margin-top:10px">Hey {{ Str::before($user->name, ' ') }}, <span class="serif">ready to go?</span></h1>
            </div>
            <div class="acct-nav">
                <a href="{{ route('account.profile') }}" class="btn btn--ghost btn--sm"><span>Profile</span></a>
                @if ($user->isAdmin())<a href="{{ route('admin.dashboard') }}" class="btn btn--sm"><span>Admin</span></a>@endif
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn--ghost btn--sm"><span>Log out</span></button></form>
            </div>
        </div>

        <div class="kpis">
            <div class="kpi kpi--dark"><small>Upcoming adventures</small><b>{{ $upcoming->count() }}</b></div>
            <div class="kpi"><small>Orders</small><b>{{ $orders->count() }}</b></div>
            <div class="kpi"><small>Active hires</small><b>{{ $activeRentals->count() }}</b></div>
            <div class="kpi"><small>Total spent</small><b style="font-size:24px">{{ ugx($spent) }}</b></div>
        </div>

        <div class="acct-grid">
            <div class="grid" style="gap:20px">
                <div class="panel">
                    <h3>Orders &amp; bookings</h3>
                    @if ($orders->count())
                        <div class="table-wrap">
                            <table class="table">
                                <thead><tr><th>Order</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
                                <tbody>
                                    @foreach ($orders as $o)
                                        <tr>
                                            <td><b>{{ $o->number }}</b><br><small class="muted">{{ $o->created_at->format('j M Y') }}</small></td>
                                            <td>{{ Str::limit($o->items->pluck('name')->implode(', '), 46) }}</td>
                                            <td style="white-space:nowrap">{{ ugx($o->total) }}</td>
                                            <td><span class="status-pill status-pill--{{ $o->isPaid() ? 'paid' : 'unpaid' }}">{{ $o->isPaid() ? $o->status_label : 'Unpaid' }}</span></td>
                                            <td><a href="{{ route('orders.show', $o) }}" class="link-arrow" style="font-size:13px">View</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="muted">No orders yet. Your first piece of gear is waiting.</p>
                        <a href="{{ route('shop') }}" class="btn btn--sm"><span>Shop gear</span></a>
                    @endif
                </div>

                @if ($activeRentals->count())
                    <div class="panel">
                        <h3>Gear on hire</h3>
                        @foreach ($activeRentals as $r)
                            <div class="sum-row" style="padding:10px 0;border-bottom:1px solid var(--line)"><span><b>{{ $r->name }}</b> × {{ $r->quantity }}</span><span class="muted">Return by {{ $r->end_date->format('D j M') }}</span></div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="grid" style="gap:20px;align-content:start">
                <div class="panel" style="background:var(--ink);color:var(--bone);border:0">
                    <h3>Your trip groups</h3>
                    @forelse ($groupLinks as $l)
                        <a href="{{ $l['link'] }}" target="_blank" rel="noopener" class="hire-row" style="grid-template-columns:40px 1fr auto;margin-bottom:8px">
                            <span style="width:40px;height:40px;border-radius:50%;background:#1f7a4a;display:grid;place-items:center"><x-icon name="whatsapp" style="width:20px"/></span>
                            <b style="font-size:15px">{{ $l['name'] }}</b>
                            <x-icon name="arrow-ur" style="width:18px"/>
                        </a>
                    @empty
                        <p style="color:var(--sage);margin:0">Book a trip and its WhatsApp group appears here once you've paid.</p>
                    @endforelse
                </div>

                <div class="panel">
                    <h3>Upcoming</h3>
                    @forelse ($upcoming as $u)
                        <div style="display:flex;gap:14px;align-items:center;padding:10px 0;border-bottom:1px solid var(--line)">
                            <div class="t-card__date" style="background:var(--bone)"><b style="font-size:20px">{{ $u->start_date?->format('d') ?? '–' }}</b><span>{{ $u->start_date?->format('M') }}</span></div>
                            <div><b>{{ $u->name }}</b><br><small class="muted">{{ $u->quantity }} {{ $u->kind === 'campsite' ? 'pitch(es)' : 'seat(s)' }}</small></div>
                        </div>
                    @empty
                        <p class="muted" style="margin:0 0 12px">Nothing booked yet.</p>
                    @endforelse
                </div>

                @if ($suggested->count())
                    <div class="panel">
                        <h3>Coming up</h3>
                        @foreach ($suggested as $t)
                            <a href="{{ route('trip', $t) }}" style="display:flex;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid var(--line)"><span><b>{{ $t->title }}</b><br><small class="muted">{{ $t->start_date?->format('j M') }}</small></span><span style="white-space:nowrap">{{ ugx($t->price) }}</span></a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div style="height:100px"></div>
</x-layouts.site>
