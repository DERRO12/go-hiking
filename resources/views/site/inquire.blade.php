<x-layouts.site title="Inquire" :over-hero="true" :inline-errors="true">
    <x-page-hero section="page_inquire" crumb="Inquire"/>
    <section class="section">
        <div class="wrap two-col">
            <div>
                <span class="eyebrow">What we can arrange</span>
                <div class="grid" style="gap:12px;margin-top:20px">
                    <div class="info-card"><h4><x-icon name="mountain"/>Private expeditions</h4><p style="margin:0">Your dates, your pace. Rwenzori, Elgon, Virunga, Karamoja and more.</p></div>
                    <div class="info-card"><h4><x-icon name="users"/>Group &amp; corporate trips</h4><p style="margin:0">Team-building hikes, school trips and club outings with gear for everyone.</p></div>
                    <div class="info-card"><h4><x-icon name="truck"/>Vehicle hire</h4><p style="margin:0">4x4s and vans with drivers. <a href="{{ route('vehicles') }}" style="text-decoration:underline">See the fleet</a>.</p></div>
                    <div class="info-card"><h4><x-icon name="backpack"/>Gear sourcing</h4><p style="margin:0">Can't find it in the shop? We'll order it in at a fair price.</p></div>
                </div>
                <p class="muted" style="margin-top:24px">Prefer to chat? <a href="{{ wa_link('Hi, I would like to plan a trip.') }}" target="_blank" rel="noopener" style="text-decoration:underline">Message us on WhatsApp</a>.</p>
            </div>
            <form method="POST" action="{{ route('inquire.store') }}" class="panel form-grid">
                @csrf
                <h3 class="full" style="margin:0">Send an enquiry</h3>
                <div class="field full"><label>What are you planning?</label>
                    <select name="activity_type" class="select">@foreach (\App\Http\Controllers\SiteController::ACTIVITY_TYPES as $k => $v)<option value="{{ $k }}" @selected(old('activity_type', request('type', 'general')) === $k)>{{ $v }}</option>@endforeach</select>
                </div>
                <div class="field"><label>Full name *</label><input class="input" name="name" value="{{ old('name', auth()->user()?->name) }}" required>@error('name')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field"><label>Email *</label><input class="input" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required>@error('email')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field"><label>Phone / WhatsApp</label><input class="input" name="phone" value="{{ old('phone', auth()->user()?->phone) }}"></div>
                <div class="field"><label>Group size</label><input class="input" type="number" min="1" name="group_size" value="{{ old('group_size') }}">@error('group_size')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field"><label>Preferred date</label><input class="input" type="date" name="preferred_date" min="{{ today()->toDateString() }}" value="{{ old('preferred_date') }}">@error('preferred_date')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field"><label>Trip or vehicle (optional)</label>
                    <input class="input" name="related" list="related-list" value="{{ old('related', request('item')) }}">
                    <datalist id="related-list">@foreach ($trips->merge($vehicles) as $r)<option value="{{ $r }}">@endforeach</datalist>
                </div>
                <div class="field full"><label>Message *</label><textarea class="textarea" name="message" required placeholder="Where, how long, budget, anything we should know">{{ old('message') }}</textarea>@error('message')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="full"><button class="btn btn--ember"><span>Submit enquiry, no sign-in required</span><x-icon name="arrow"/></button></div>
                <p class="full muted" style="margin:0;font-size:13px">You'll get a reference number straight away and a reply within 24 hours.</p>
            </form>
        </div>
    </section>
</x-layouts.site>
