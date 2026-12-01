<x-layouts.site title="Gallery" :over-hero="true">
    <x-page-hero section="page_gallery" crumb="Gallery"/>
    <section class="section">
        <div class="wrap">
            @if ($items->count())
                <div class="masonry">
                    @foreach ($items as $g)
                        <figure data-reveal><img src="{{ $g->image_url }}" alt="{{ $g->title }}" loading="lazy">@if ($g->caption)<figcaption>{{ $g->caption }}</figcaption>@endif</figure>
                    @endforeach
                </div>
            @else
                <div class="empty"><h3>Photos coming soon</h3><p>Tag us on Instagram after your hike.</p></div>
            @endif
        </div>
    </section>
</x-layouts.site>
