<x-layouts.site :title="$page->title" :over-hero="true">
    <section class="page-hero">
        <x-topo :seed="$page->slug"/>
        <div class="wrap"><div class="crumbs"><a href="{{ route('home') }}">Home</a> / <span>{{ $page->title }}</span></div><h1>{{ $page->title }}</h1></div>
    </section>
    <section class="section"><div class="wrap wrap--narrow prose">{!! $page->body !!}</div></section>
</x-layouts.site>
