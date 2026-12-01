<x-layouts.admin :title="$r['label']">
    <div class="page-title">
        <div><h1>{{ $r['label'] }}</h1><p>{{ $items->total() }} {{ Str::plural($r['singular'], $items->total()) }}</p></div>
        @unless ($r['readonly'] ?? false)
            <a href="{{ route('admin.resource.create', $r['key']) }}" class="btn btn--ember"><x-icon name="plus"/>New {{ $r['singular'] }}</a>
        @endunless
    </div>
    @if (! empty($r['search']) || ! empty($r['filters']))
        <form class="toolbar" method="GET">
            @if (! empty($r['search']))<input class="input" name="q" value="{{ request('q') }}" placeholder="Search…">@endif
            @foreach ($r['filters'] ?? [] as $f => $opts)
                <select name="{{ $f }}" class="select" onchange="this.form.submit()">
                    <option value="">All {{ str_replace('_', ' ', $f) }}</option>
                    @foreach ($opts as $k => $v)<option value="{{ $k }}" @selected(request($f) == $k)>{{ $v }}</option>@endforeach
                </select>
            @endforeach
            <button class="btn btn--ghost">Filter</button>
        </form>
    @endif
    <div class="table-wrap">
        <table>
            <thead><tr>@foreach ($r['columns'] as $col => $label)<th>{{ in_array($label, ['image', 'money', 'date']) ? ($label === 'image' ? '' : ucfirst(str_replace('_', ' ', $col))) : Str::after($label, ':') }}</th>@endforeach<th></th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        @foreach ($r['columns'] as $col => $label)
                            @php($v = data_get($item, $col))
                            <td>
                                @if ($label === 'image')
                                    @if ($v)<img class="thumb" src="{{ media($v) }}" alt="">@else<span class="thumb thumb--empty"><x-icon :name="$r['icon']"/></span>@endif
                                @elseif ($label === 'money')
                                    <span style="white-space:nowrap">{{ ugx($v) }}</span>
                                @elseif ($label === 'date')
                                    <span class="mono">{{ $v ? \Illuminate\Support\Carbon::parse($v)->format('j M Y') : '–' }}</span>
                                @elseif (Str::startsWith($label, 'bool:'))
                                    <span class="pill {{ $v ? 'pill--ok' : 'pill--off' }}">{{ $v ? 'Yes' : 'No' }}</span>
                                @elseif ($loop->first || ($loop->index === 1 && array_values($r['columns'])[0] === 'image'))
                                    <a href="{{ route('admin.resource.edit', [$r['key'], $item->id]) }}" style="font-weight:700">{{ Str::limit($v, 60) }}</a>
                                @else
                                    {{ is_scalar($v) ? Str::limit((string) $v, 50) : '' }}
                                @endif
                            </td>
                        @endforeach
                        <td style="text-align:right;white-space:nowrap">
                            <a href="{{ route('admin.resource.edit', [$r['key'], $item->id]) }}" class="btn btn--ghost btn--sm"><x-icon name="edit"/>{{ ($r['readonly'] ?? false) ? 'View' : 'Edit' }}</a>
                            <form method="POST" action="{{ route('admin.resource.destroy', [$r['key'], $item->id]) }}" style="display:inline" data-confirm="Delete this {{ $r['singular'] }}? This cannot be undone.">@csrf @method('DELETE')<button class="btn btn--danger btn--sm" aria-label="Delete"><x-icon name="trash"/></button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($r['columns']) + 1 }}" style="text-align:center;padding:40px" class="muted">Nothing here yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links('partials.pagination') }}
</x-layouts.admin>
