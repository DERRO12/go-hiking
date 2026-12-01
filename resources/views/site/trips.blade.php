<x-layouts.site title="Trips & hikes" :over-hero="true">
    <x-page-hero section="page_trips" crumb="Trips"/>

    <section class="section--tight">
        <div class="wrap">
            <form class="toolbar" method="GET" style="align-items:flex-end">
                <div class="chips">
                    <a class="chip @if (! request('type')) is-active @endif" href="{{ route('trips', request()->except('type', 'page')) }}">All trips</a>
                    @foreach (\App\Models\Trip::TYPES as $k => $v)
                        <a class="chip @if (request('type') === $k) is-active @endif" href="{{ route('trips', array_merge(request()->except('page'), ['type' => $k])) }}">{{ $v }}</a>
                    @endforeach
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    @if (request('type'))<input type="hidden" name="type" value="{{ request('type') }}">@endif
                    <select name="destination" class="select" style="width:auto;height:42px" onchange="this.form.submit()">
                        <option value="">Anywhere</option>
                        @foreach ($destinations as $d)<option value="{{ $d->slug }}" @selected(request('destination') === $d->slug)>{{ $d->name }}</option>@endforeach
                    </select>
                    <select name="difficulty" class="select" style="width:auto;height:42px" onchange="this.form.submit()">
                        <option value="">Any level</option>
                        @foreach (\App\Models\Trip::DIFFICULTIES as $k => $v)<option value="{{ $k }}" @selected(request('difficulty') === $k)>{{ $v }}</option>@endforeach
                    </select>
                </div>
            </form>
            @if ($trips->count())
                <div class="grid grid--3" data-reveal data-reveal-stagger>
                    @foreach ($trips as $t)<x-trip-card :trip="$t"/>@endforeach
                </div>
                {{ $trips->links() }}
            @else
                <div class="empty"><h3>No trips match that yet</h3><p>Try another filter, or ask us to plan a private trip for your group.</p><a href="{{ wa_link('Hi, I would like to plan a private group hike.') }}" class="btn btn--wa" target="_blank" rel="noopener"><x-icon name="whatsapp"/><span>Plan a private trip</span></a></div>
            @endif
        </div>
    </section>
    <div style="height:80px"></div>
</x-layouts.site>
