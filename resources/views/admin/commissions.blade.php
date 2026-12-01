<x-layouts.admin title="Commissions">
    <div class="page-title"><div><h1>Club commissions</h1><p>Sales made with each club's discount code, and what's owed to the organiser.</p></div><a href="{{ route('admin.resource.create', 'discount_codes') }}" class="btn btn--ember"><x-icon name="plus"/>New club code</a></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Club</th><th>Rate</th><th>Paid orders</th><th>Sales</th><th>Owed</th><th>Settled</th><th></th></tr></thead>
            <tbody>
                @forelse ($clubs as $c)
                    <tr>
                        <td><b>{{ $c->name }}</b><br><small class="muted">{{ $c->contact_name }} {{ $c->phone }}</small></td>
                        <td class="mono">{{ $c->commission_rate }}%</td>
                        <td>{{ $c->paid_orders }}</td>
                        <td>{{ ugx($c->sales) }}</td>
                        <td><b style="color:{{ $c->due ? 'var(--ember)' : 'inherit' }}">{{ ugx($c->due) }}</b></td>
                        <td>{{ ugx($c->settled) }}</td>
                        <td style="text-align:right">
                            @if ($c->due)
                                <form method="POST" action="{{ route('admin.commissions.settle', $c) }}" data-confirm="Mark {{ ugx($c->due) }} as paid to {{ $c->name }}?">@csrf<button class="btn btn--sm"><x-icon name="check"/>Mark paid</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted" style="text-align:center;padding:40px">Add partner clubs and give them discount codes to start tracking commission.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
