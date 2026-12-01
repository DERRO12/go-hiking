<x-layouts.site title="Expedition calendar" :over-hero="true">
    <x-page-hero section="page_calendar" crumb="Calendar">
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:26px">
            <a href="{{ route('calendar.ics', request()->only('type', 'difficulty', 'destination')) }}" class="btn btn--light btn--sm"><x-icon name="calendar"/><span>Add all trips to my calendar</span></a>
            <a href="{{ route('inquire', ['type' => 'private_trip']) }}" class="btn btn--ghost btn--sm" style="color:var(--bone)"><span>Request a private expedition</span></a>
        </div>
    </x-page-hero>

    <section class="section--tight" style="padding-bottom:100px">
        <div class="wrap">
            <form class="toolbar" method="GET">
                <div class="chips">
                    <a class="chip @if (! request('type')) is-active @endif" href="{{ route('calendar', request()->except('type')) }}">All</a>
                    @foreach (\App\Models\Trip::TYPES as $k => $v)
                        <a class="chip @if (request('type') === $k) is-active @endif" href="{{ route('calendar', array_merge(request()->query(), ['type' => $k])) }}">{{ $v }}</a>
                    @endforeach
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    @if (request('type'))<input type="hidden" name="type" value="{{ request('type') }}">@endif
                    <select name="destination" class="select" style="width:auto;height:42px" onchange="this.form.submit()">
                        <option value="">All mountains &amp; places</option>
                        @foreach ($destinations as $d)<option value="{{ $d->slug }}" @selected(request('destination') === $d->slug)>{{ $d->name }}</option>@endforeach
                    </select>
                    <select name="difficulty" class="select" style="width:auto;height:42px" onchange="this.form.submit()">
                        <option value="">Any level</option>
                        @foreach (\App\Models\Trip::DIFFICULTIES as $k => $v)<option value="{{ $k }}" @selected(request('difficulty') === $k)>{{ $v }}</option>@endforeach
                    </select>
                </div>
            </form>

            @if ($rules = content('page_calendar.rules'))
                <div class="cal-rules">@foreach ($rules as $r)<span><x-icon name="clock"/>{{ $r }}</span>@endforeach</div>
            @endif

            @forelse ($groups as $month => $entries)
                <div class="cal-month" data-reveal>
                    <h2 class="cal-month__title">{{ $month }} <small>{{ $entries->count() }} {{ Str::plural('departure', $entries->count()) }}</small></h2>
                    @foreach ($entries as $e)
                        @php($t = $e['trip'])
                        <a href="{{ $e['url'] }}" @class(['cal-row', 'is-off' => ! $e['bookable']])>
                            <div class="cal-date"><b>{{ $e['date']->format('d') }}</b><span>{{ $e['date']->format('D') }}</span></div>
                            <div class="cal-main">
                                <h3>{{ $t->title }}</h3>
                                <div class="cal-meta">
                                    <span>{{ $t->type_label }}</span>
                                    <span class="diff">@for ($i = 1; $i <= 4; $i++)<i class="{{ $i <= $t->difficulty_level ? 'on' : '' }}"></i>@endfor</span><span>{{ ucfirst($t->difficulty) }}</span>
                                    <span>{{ $t->duration_days }} {{ Str::plural('day', $t->duration_days) }}</span>
                                    @if ($t->altitude)<span>{{ $t->altitude }}</span>@endif
                                    @if ($t->distance)<span>{{ $t->distance }}</span>@endif
                                    @if ($t->destination)<span>{{ $t->destination->name }}</span>@endif
                                </div>
                            </div>
                            <div class="cal-seats">
                                @if (! $e['bookable'])<span class="tag tag--ghost">{{ $e['left'] ? 'Closed' : 'Full' }}</span>
                                @else<span @class(['tag', 'tag--ember' => $e['left'] <= 5])>{{ $e['left'] }} {{ Str::plural('slot', $e['left']) }} left</span>@endif
                            </div>
                            <div class="cal-price">
                                @if ($t->activePackages()->count())<small style="display:block">{{ $t->activePackages()->count() }} packages · from</small>@endif
                                @if ($t->hasTiers())
                                    <small>EAC</small>{{ ugx($e['price']) }}
                                    <small style="display:block">FR {{ number_format($t->priceFor('fr', $e['departure'])) }} · FNR {{ number_format($t->priceFor('fnr', $e['departure'])) }}</small>
                                @else
                                    {{ ugx($e['price']) }}
                                @endif
                                @if ($t->price_note)<small style="display:block">{{ $t->price_note }}</small>@endif
                            </div>
                            <span class="btn btn--sm {{ $e['bookable'] ? 'btn--ember' : 'btn--ghost' }}">{{ $e['bookable'] ? 'Book now' : 'Details' }}</span>
                        </a>
                    @endforeach
                </div>
            @empty
                <div class="empty"><h3>No departures match</h3><p>Try another filter, or request a private trip on your own dates.</p><a href="{{ route('inquire', ['type' => 'private_trip']) }}" class="btn"><span>Request a private expedition</span></a></div>
            @endforelse
        </div>
    </section>
</x-layouts.site>
