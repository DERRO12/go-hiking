<x-layouts.site :title="$post->title" :description="$post->excerpt" :og-image="$post->image_url" :over-hero="true">
    <section class="page-hero" style="padding-bottom:0">
        <x-topo :seed="$post->slug"/>
        <div class="wrap wrap--narrow">
            <div class="crumbs"><a href="{{ route('blog') }}">Journal</a> / <span>{{ $post->category }}</span></div>
            <h1 data-split style="max-width:none">{{ $post->title }}</h1>
            <p class="meta-line" style="color:var(--sage);margin-top:18px"><span>{{ $post->author ?? setting('site_name', 'Tefxia Outdoors') }}</span><span>{{ $post->published_at?->format('j F Y') }}</span></p>
            <div class="media" style="aspect-ratio:16/9;border-radius:var(--r-l);margin-top:40px;transform:translateY(60px)">
                @if ($post->image_url)<img src="{{ $post->image_url }}" alt="{{ $post->title }}">@else<x-scene-art :seed="$post->slug"/>@endif
            </div>
        </div>
    </section>
    <section class="section" style="padding-top:120px">
        <div class="wrap wrap--narrow">
            @if ($post->excerpt)<p style="font-family:var(--serif);font-size:28px;line-height:1.3;margin-bottom:32px">{{ $post->excerpt }}</p>@endif
            <div class="prose">{!! $post->body !!}</div>
            <div class="cta-band" style="margin-top:60px;grid-template-columns:1fr">
                <x-topo seed="postcta"/>
                <h2 style="font-size:32px">Need gear for this? <span class="serif">We'll sort you out.</span></h2>
                <div style="display:flex;gap:10px;flex-wrap:wrap"><a href="{{ route('shop') }}" class="btn btn--light"><span>Shop gear</span></a><a href="{{ wa_link('Hi, I just read "'.$post->title.'" and need gear advice.') }}" class="btn btn--wa" target="_blank" rel="noopener"><x-icon name="whatsapp"/><span>Ask on WhatsApp</span></a></div>
            </div>
        </div>
    </section>
    @if ($more->count())
        <section class="section section--bone">
            <div class="wrap">
                <div class="section-head"><div><span class="eyebrow">Keep reading</span></div></div>
                <div class="grid grid--3">
                    @foreach ($more as $m)
                        <a href="{{ route('blog.show', $m) }}" class="post-card"><x-media :src="$m->image_url" :seed="$m->slug"/><div class="meta-line"><span>{{ $m->category }}</span></div><h3>{{ $m->title }}</h3></a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>
