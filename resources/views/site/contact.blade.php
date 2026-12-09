<x-layouts.site title="Contact" :over-hero="true" :inline-errors="true">
    <x-page-hero section="page_contact" crumb="Contact"/>
    <section class="section">
        <div class="wrap two-col">
            <div class="contact-cards">
                @if (setting('whatsapp_number'))
                    <a class="contact-card" href="{{ wa_link('Hi '.setting('site_name', 'Salama Trail').'!') }}" target="_blank" rel="noopener"><span class="ic"><x-icon name="whatsapp"/></span><div><b>WhatsApp</b><small>+{{ setting('whatsapp_number') }}</small></div></a>
                @endif
                @if (setting('contact_phone'))
                    <a class="contact-card" href="tel:{{ setting('contact_phone') }}"><span class="ic"><x-icon name="phone"/></span><div><b>Call us</b><small>{{ setting('contact_phone') }}</small></div></a>
                @endif
                @if (setting('contact_email'))
                    <a class="contact-card" href="mailto:{{ setting('contact_email') }}"><span class="ic"><x-icon name="mail"/></span><div><b>Email</b><small>{{ setting('contact_email') }}</small></div></a>
                @endif
                @if (setting('address'))
                    <div class="contact-card"><span class="ic"><x-icon name="pin"/></span><div><b>Showroom &amp; pick-up</b><small>{{ setting('address') }} @if (setting('opening_hours'))· {{ setting('opening_hours') }}@endif</small></div></div>
                @endif
                @if (setting('instagram'))
                    <a class="contact-card" href="{{ setting('instagram') }}" target="_blank" rel="noopener"><span class="ic"><x-icon name="instagram"/></span><div><b>Instagram</b><small>DM us to order</small></div></a>
                @endif
            </div>
            <form method="POST" action="{{ route('contact.store') }}" class="panel form-grid">
                @csrf
                <h3 class="full" style="margin:0">Send a message</h3>
                <div class="field"><label>Name</label><input class="input" name="name" value="{{ old('name', auth()->user()?->name) }}" required>@error('name')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field"><label>Phone</label><input class="input" name="phone" value="{{ old('phone', auth()->user()?->phone) }}"></div>
                <div class="field full"><label>Email</label><input class="input" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}">@error('email')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field full"><label>Subject</label><input class="input" name="subject" value="{{ old('subject') }}"></div>
                <div class="field full"><label>Message</label><textarea class="textarea" name="message" required>{{ old('message') }}</textarea>@error('message')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="full"><button class="btn btn--ember"><span>Send message</span><x-icon name="arrow"/></button></div>
            </form>
        </div>
    </section>
</x-layouts.site>
