<x-layouts.site title="FAQ" :over-hero="true">
    <x-page-hero section="page_faq" crumb="FAQ"/>
    <section class="section">
        <div class="wrap wrap--narrow">
            @forelse ($groups as $group => $faqs)
                <h2 class="block-title" style="margin-top:{{ $loop->first ? 0 : 56 }}px">{{ $group }}</h2>
                @foreach ($faqs as $f)
                    <details class="faq-item" @if ($loop->parent->first && $loop->first) open @endif><summary>{{ $f->question }}<i>+</i></summary><p>{!! nl2br(e($f->answer)) !!}</p></details>
                @endforeach
            @empty
                <div class="empty"><h3>No questions yet</h3></div>
            @endforelse
            <div class="panel" style="margin-top:56px;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap;background:var(--bone);border:0">
                <div><h3 style="margin:0 0 4px">Still wondering?</h3><span class="muted">Message us and a real person will answer.</span></div>
                <a href="{{ wa_link('Hi, I have a question') }}" target="_blank" rel="noopener" class="btn btn--wa"><x-icon name="whatsapp"/><span>Ask on WhatsApp</span></a>
            </div>
        </div>
    </section>
</x-layouts.site>
