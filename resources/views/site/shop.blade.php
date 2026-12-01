<x-layouts.site :title="$category?->name ?? 'Shop gear'" :over-hero="true">
    <x-page-hero section="page_shop" crumb="{{ $category?->name ?? 'Shop' }}" :title="$category ? e($category->name) : null" :text="$category?->description"/>

    <section class="section--tight">
        <div class="wrap listing">
            <aside class="filters">
                <form method="GET" action="{{ route('shop') }}">
                    @if ($category)<input type="hidden" name="category" value="{{ $category->slug }}">@endif
                    <div class="field"><label for="q">Search</label><input id="q" class="input" name="q" value="{{ request('q') }}" placeholder="Tent, boots, jacket…"></div>
                </form>
                <div>
                    <h4>Categories</h4>
                    <div class="filter-list">
                        <a href="{{ route('shop', request()->except('category', 'page')) }}" @class(['is-active' => ! $category])>All gear</a>
                        @foreach ($categories as $c)
                            <a href="{{ route('shop', array_merge(request()->except('page'), ['category' => $c->slug])) }}" @class(['is-active' => $category?->id === $c->id])>{{ $c->name }} <small>{{ $c->products_count }}</small></a>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h4>Experience</h4>
                    <div class="filter-list">
                        @foreach (['' => 'Any level', 'beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'pro' => 'Pro'] as $k => $v)
                            <a href="{{ route('shop', array_merge(request()->except('page'), ['level' => $k ?: null])) }}" @class(['is-active' => request('level', '') === $k])>{{ $v }}</a>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h4>Specials</h4>
                    <div class="filter-list">
                        <a href="{{ route('shop', array_merge(request()->except('page', 'deals'), request('deals') ? [] : ['deals' => 1])) }}" @class(['is-active' => request('deals')])>Deals &amp; clearance</a>
                        <a href="{{ route('shop', array_merge(request()->except('page', 'condition'), request('condition') === 'used' ? [] : ['condition' => 'used'])) }}" @class(['is-active' => request('condition') === 'used'])>Second Life (pre-loved)</a>
                    </div>
                </div>
                <div>
                    <h4>Availability</h4>
                    <div class="filter-list">
                        @foreach (['' => 'Everything', 'in_stock' => 'In stock now', 'preorder' => 'Pre-order'] as $k => $v)
                            <a href="{{ route('shop', array_merge(request()->except('page'), ['availability' => $k ?: null])) }}" @class(['is-active' => request('availability', '') === $k])>{{ $v }}</a>
                        @endforeach
                    </div>
                </div>
            </aside>
            <div>
                <div class="toolbar">
                    <span class="toolbar__count">{{ $products->total() }} {{ Str::plural('item', $products->total()) }}</span>
                    <div class="chips">
                        @foreach (['' => 'Featured', 'new' => 'Newest', 'price_asc' => 'Price: low', 'price_desc' => 'Price: high'] as $k => $v)
                            <a class="chip @if (request('sort', '') === $k) is-active @endif" href="{{ route('shop', array_merge(request()->except('page'), ['sort' => $k ?: null])) }}">{{ $v }}</a>
                        @endforeach
                    </div>
                </div>
                @if ($products->count())
                    <div class="grid grid--3" data-reveal data-reveal-stagger>
                        @foreach ($products as $p)
                            <x-product-card :product="$p"/>
                        @endforeach
                    </div>
                    {{ $products->links() }}
                @else
                    <div class="empty"><h3>Nothing here yet</h3><p>Can't find it? Message us on WhatsApp and we'll source it for you.</p><a class="btn btn--wa" href="{{ wa_link('Hi, can you source: '.request('q')) }}" target="_blank" rel="noopener"><x-icon name="whatsapp"/><span>Ask us to source it</span></a></div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.site>
