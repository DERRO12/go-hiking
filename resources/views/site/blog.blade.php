<x-layouts.site title="Journal" :over-hero="true">
    <x-page-hero section="page_journal" crumb="Journal"/>
    <section class="section--tight" style="padding-bottom:100px">
        <div class="wrap">
            @if ($categories->count())
                <div class="chips" style="margin-bottom:32px">
                    <a class="chip @if (! request('category')) is-active @endif" href="{{ route('blog') }}">Everything</a>
                    @foreach ($categories as $c)<a class="chip @if (request('category') === $c) is-active @endif" href="{{ route('blog', ['category' => $c]) }}">{{ $c }}</a>@endforeach
                </div>
            @endif
            <div class="grid grid--3" data-reveal data-reveal-stagger>
                @forelse ($posts as $post)
                    <a href="{{ route('blog.show', $post) }}" class="post-card">
                        <x-media :src="$post->image_url" :seed="$post->slug" :alt="$post->title"/>
                        <div class="meta-line"><span>{{ $post->category }}</span><span>{{ $post->published_at?->format('j M Y') }}</span></div>
                        <h3>{{ $post->title }}</h3>
                        <p>{{ Str::limit($post->excerpt, 130) }}</p>
                    </a>
                @empty
                    <div class="empty" style="grid-column:1/-1"><h3>First stories coming soon</h3></div>
                @endforelse
            </div>
            {{ $posts->links() }}
        </div>
    </section>
</x-layouts.site>
