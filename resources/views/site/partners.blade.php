<x-layouts.site title="Partner clubs" :over-hero="true" :inline-errors="true">
    <x-page-hero section="page_clubs" crumb="Clubs"/>
    <section class="section">
        <div class="wrap">
            <div class="grid grid--4" data-reveal data-reveal-stagger>
                @foreach (content('page_clubs.perks') as $p)<div class="club-perk"><b>{{ $p['title'] ?? '' }}</b><span>{{ $p['text'] ?? '' }}</span></div>@endforeach
            </div>
        </div>
    </section>
    @if ($clubs->count())
        <section class="section section--bone">
            <div class="wrap">
                <div class="section-head"><div><span class="eyebrow">Already on board</span><h2>Partner <span class="serif">clubs</span></h2></div></div>
                <div class="grid grid--3">
                    @foreach ($clubs as $c)
                        <div class="panel" style="display:flex;gap:16px;align-items:flex-start">
                            <span class="club-chip" style="padding:0;border:0;background:none"><i style="width:56px;height:56px;font-size:15px">@if ($c->image_url)<img src="{{ $c->image_url }}" alt="">@else{{ Str::upper(Str::substr($c->name, 0, 2)) }}@endif</i></span>
                            <div><b style="font-family:var(--display);font-size:20px">{{ $c->name }}</b><p class="muted" style="font-size:14px;margin:6px 0 0">{{ $c->description }}</p>@if ($c->instagram)<a href="{{ $c->instagram }}" target="_blank" rel="noopener" class="link-arrow" style="font-size:13px;margin-top:10px">Follow <x-icon name="arrow-ur"/></a>@endif</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
    <section class="section">
        <div class="wrap two-col">
            <div>
                <span class="eyebrow">Apply</span>
                <h2 style="font-size:clamp(32px,4vw,54px);margin:16px 0">{!! fancy(content('page_clubs.apply_title')) !!}</h2>
                <p class="muted">{{ content('page_clubs.apply_text') }}</p>
            </div>
            <form method="POST" action="{{ route('partners.apply') }}" class="panel form-grid">
                @csrf
                <div class="field full"><label>Club name</label><input class="input" name="club" value="{{ old('club') }}" required>@error('club')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field"><label>Your name</label><input class="input" name="name" value="{{ old('name') }}" required></div>
                <div class="field"><label>Phone / WhatsApp</label><input class="input" name="phone" value="{{ old('phone') }}" required>@error('phone')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field"><label>Email</label><input class="input" type="email" name="email" value="{{ old('email') }}"></div>
                <div class="field"><label>Active members</label><input class="input" name="members" value="{{ old('members') }}" placeholder="e.g. 40"></div>
                <div class="field full"><label>How often do you hike, and where?</label><textarea class="textarea" name="message">{{ old('message') }}</textarea></div>
                <div class="full"><button class="btn btn--ember"><span>Apply to partner</span><x-icon name="arrow"/></button></div>
            </form>
        </div>
    </section>
</x-layouts.site>
