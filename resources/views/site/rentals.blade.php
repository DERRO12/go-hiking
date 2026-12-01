<x-layouts.site title="Gear hire" :over-hero="true">
    <x-page-hero section="page_hire" crumb="Gear hire"/>

    <section class="section--tight">
        <div class="wrap">
            <div class="steps" style="margin-bottom:56px;--line-l:var(--line)">
                @foreach (content('page_hire.steps') as $s)
                    <div class="step"><div class="step__dot" style="background:var(--paper);border-color:var(--line)">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div><h3>{{ $s['title'] ?? '' }}</h3><p class="muted">{{ $s['text'] ?? '' }}</p></div>
                @endforeach
            </div>

            <div class="toolbar">
                <span class="toolbar__count">{{ $products->total() }} items available</span>
                <div class="chips">
                    <a class="chip @if (! request('category')) is-active @endif" href="{{ route('rentals') }}">All</a>
                    @foreach ($categories as $c)
                        <a class="chip @if (request('category') === $c->slug) is-active @endif" href="{{ route('rentals', ['category' => $c->slug]) }}">{{ $c->name }}</a>
                    @endforeach
                </div>
            </div>
            @if ($products->count())
                <div class="grid grid--4" data-reveal data-reveal-stagger>
                    @foreach ($products as $p)<x-product-card :product="$p" mode="hire"/>@endforeach
                </div>
                {{ $products->links() }}
            @else
                <div class="empty"><h3>Hire stock is being restocked</h3><p>Message us and we'll check what's free for your dates.</p></div>
            @endif
        </div>
    </section>
    <div style="height:80px"></div>
</x-layouts.site>
