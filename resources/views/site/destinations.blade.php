<x-layouts.site title="Destinations" :over-hero="true">
    <x-page-hero section="page_destinations" crumb="Destinations"/>
    <section class="section--tight" style="padding-bottom:100px">
        <div class="wrap">
            <div class="dest-grid" data-reveal data-reveal-stagger>
                @forelse ($destinations as $d)
                    <a href="{{ route('destinations.show', $d) }}" class="dest">
                        <x-media :src="$d->image_url" :seed="$d->slug" :alt="$d->name"/>
                        <div><small>{{ $d->region }} · {{ $d->trips_count }} trips · {{ $d->campsites_count }} camps</small><h3>{{ $d->name }}</h3></div>
                    </a>
                @empty
                    <div class="empty" style="grid-column:1/-1"><h3>Destinations coming soon</h3></div>
                @endforelse
            </div>
        </div>
    </section>
</x-layouts.site>
