@props(['title' => null, 'description' => null, 'ogImage' => null, 'overHero' => false, 'bodyClass' => '', 'hideWa' => false, 'inlineErrors' => false])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php($siteName = setting('site_name', 'Salama Trail'))
    <title>{{ isset($title) ? $title.' | '.$siteName : $siteName.' | '.setting('tagline', 'First hike. Right gear. Fair price.') }}</title>
    <meta name="description" content="{{ $description ?? 'Outdoor gear, gear hire, guided hikes and campsites in Uganda. Beginner-friendly, fairly priced, delivered to Kampala.' }}">
    <meta property="og:title" content="{{ $title ?? $siteName }}">
    <meta property="og:description" content="{{ $description ?? setting('tagline', 'First hike. Right gear. Fair price.') }}">
    @if ($ogImage ?? setting('share_image'))<meta property="og:image" content="{{ $ogImage ?? media(setting('share_image')) }}"><meta name="twitter:card" content="summary_large_image">@endif
    <meta name="theme-color" content="#0a4a27">
    <link rel="icon" href="{{ setting('favicon') ? media(setting('favicon')) : "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230e1f17'/%3E%3Cpath d='M5 24l8-13 4 6 3-4 7 11z' fill='%23e07a2f'/%3E%3C/svg%3E" }}">
    @if (setting('app_icon') || setting('favicon'))<link rel="apple-touch-icon" href="{{ media(setting('app_icon') ?: setting('favicon')) }}">@endif
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="{{ \App\Support\Theme::fontUrl() }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/theme-tefxia.css', 'resources/css/mobile.css', 'resources/css/vivid.css', 'resources/js/app.js'])
    <style id="theme-settings">{!! \App\Support\Theme::css() !!}</style>
    @stack('head')
</head>
<body class="{{ setting('announcement') ? 'has-announce' : '' }} {{ setting('effects_3d', '0') === '1' ? 'fx-3d' : 'no-3d' }} {{ $bodyClass ?? '' }}">
    @if (setting('announcement'))
        <div class="announce">{{ setting('announcement') }}</div>
    @endif

    <header class="header {{ ($overHero ?? false) ? 'header--over' : '' }}" data-header>
        <div class="wrap header__in">
            <a href="{{ route('home') }}" class="brand" aria-label="{{ $siteName }} home">
                <x-brand context="auto"/>
            </a>
            <nav class="nav" aria-label="Main">
                <a href="{{ route('shop') }}" @class(['is-active' => request()->routeIs('shop', 'product')]) data-fx="pack"><x-icon name="backpack"/><span>Shop gear</span></a>
                <a href="{{ route('trips') }}" @class(['is-active' => request()->routeIs('trips', 'trip', 'calendar')]) data-fx="peak"><x-icon name="mountain"/><span>Adventures</span></a>
                <a href="{{ route('safaris') }}" @class(['is-active' => request()->routeIs('safaris')]) data-fx="binoc"><x-icon name="binoculars"/><span>Safaris</span></a>
                <a href="{{ route('hikes') }}" @class(['is-active' => request()->routeIs('hikes')]) data-fx="boot"><x-icon name="boot"/><span>Hikes</span></a>
                <a href="{{ route('rentals') }}" @class(['is-active' => request()->routeIs('rentals')]) data-fx="tent"><x-icon name="tent"/><span>Hire</span></a>
                <a href="{{ route('about') }}" @class(['is-active' => request()->routeIs('about')]) data-fx="compass"><x-icon name="compass"/><span>About</span></a>
                <a href="{{ route('contact') }}" @class(['is-active' => request()->routeIs('contact', 'inquire')]) data-fx="chat"><x-icon name="chat"/><span>Contact</span></a>
            </nav>
            <div class="header__actions">
                <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('account')) : route('login') }}" class="icon-btn" data-fx="user" aria-label="Account"><x-icon name="user"/></a>
                <a href="{{ route('cart') }}" class="icon-btn" data-fx="bag" aria-label="Bag">
                    <x-icon name="bag"/>
                    @if ($cartCount)<span class="badge">{{ $cartCount }}</span>@endif
                </a>
                <a href="{{ route('trips') }}" class="btn btn--ember btn--sm btn--shine" data-fx="book" data-magnetic>Book now</a>
                <button class="icon-btn menu-toggle" data-fx="menu" data-menu-toggle aria-label="Menu" aria-expanded="false"><span class="burger" aria-hidden="true"><i></i><i></i><i></i></span></button>
            </div>
        </div>
    </header>

    <div class="flash-stack">
        @if (session('success'))
            <div class="flash" data-flash role="status"><span>{{ session('success') }}</span><button aria-label="Dismiss">&times;</button></div>
        @endif
        @if (session('error'))
            <div class="flash flash--error" data-flash role="alert"><span>{{ session('error') }}</span><button aria-label="Dismiss">&times;</button></div>
        @endif
        @if ($errors->any() && ! ($inlineErrors ?? false))
            <div class="flash flash--error" data-flash role="alert"><span>{{ $errors->first() }}</span><button aria-label="Dismiss">&times;</button></div>
        @endif
    </div>

    <main>
        {{ $slot }}
    </main>

    <div class="footer-sky"><x-savanna/></div>
    <footer class="footer">
        <div class="wrap">
            <div class="footer__top">
                <div>
                    <a href="{{ route('home') }}" class="brand">
                        @if (setting('logo_badge'))<img src="{{ media(setting('logo_badge')) }}" alt="{{ $siteName }}" class="footer__badge" loading="lazy">@else<x-brand context="dark"/>@endif
                    </a>
                    <p class="footer__tag">{{ setting('tagline', 'Gear up. Get out. Explore.') }}</p>
                    <p style="max-width:34ch">{{ content('footer.about') }}</p>
                    <form class="footer__news" method="POST" action="{{ route('subscribe') }}">
                        @csrf
                        <input name="contact" placeholder="{{ content('footer.newsletter_placeholder') }}" aria-label="Email or phone" required>
                        <button>Join</button>
                    </form>
                    <div class="socials">
                        @foreach (['instagram', 'tiktok', 'facebook', 'x', 'youtube'] as $net)
                            @if (setting($net))
                                <a href="{{ setting($net) }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($net) }}"><x-icon :name="$net"/></a>
                            @endif
                        @endforeach
                        @if (setting('whatsapp_number'))
                            <a href="{{ wa_link() }}" target="_blank" rel="noopener" aria-label="WhatsApp"><x-icon name="whatsapp"/></a>
                        @endif
                    </div>
                </div>
                <div>
                    <h4>Explore</h4>
                    <ul>
                        <li><a href="{{ route('shop') }}">Shop gear</a></li>
                        <li><a href="{{ route('rentals') }}">Gear hire</a></li>
                        <li><a href="{{ route('safaris') }}">Uganda safaris</a></li>
                        <li><a href="{{ route('hikes') }}">Uganda hikes</a></li>
                        <li><a href="{{ route('trips') }}">Upcoming trips</a></li>
                        <li><a href="{{ route('campsites') }}">Campsites</a></li>
                        <li><a href="{{ route('calendar') }}">Expedition calendar</a></li>
                        <li><a href="{{ route('vehicles') }}">Vehicle hire</a></li>
                        <li><a href="{{ route('destinations') }}">Destinations</a></li>
                        <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Company</h4>
                    <ul>
                        <li><a href="{{ route('about') }}">Our story</a></li>
                        <li><a href="{{ route('partners') }}">Partner clubs</a></li>
                        <li><a href="{{ route('blog') }}">Journal</a></li>
                        <li><a href="{{ route('faq') }}">FAQ</a></li>
                        <li><a href="{{ route('inquire', ['type' => 'group']) }}">Group bookings</a></li>
                        <li><a href="{{ route('inquire', ['type' => 'corporate']) }}">Corporate trips</a></li>
                        <li><a href="{{ route('inquire') }}">Inquire</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                        @auth<li><a href="{{ route('account') }}">My bookings</a></li>@else<li><a href="{{ route('register') }}">Create account</a></li>@endauth
                        @foreach ($footerPages->where('slug', '!=', 'about') as $p)
                            <li><a href="{{ route('page', $p->slug) }}">{{ $p->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4>Visit / call</h4>
                    <ul>
                        @if (setting('address'))<li>{{ setting('address') }}</li>@endif
                        @if (setting('opening_hours'))<li>{{ setting('opening_hours') }}</li>@endif
                        @if (setting('contact_phone'))<li><a href="tel:{{ setting('contact_phone') }}">{{ setting('contact_phone') }}</a></li>@endif
                        @if (setting('contact_email'))<li><a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></li>@endif
                    </ul>
                </div>
            </div>
            <div class="footer__giant" aria-hidden="true">{{ $siteName }}</div>
            <div class="footer__bottom">
                <span>&copy; {{ date('Y') }} {{ $siteName }}. Kampala, Uganda.</span>
                <span class="mono">{{ content('footer.coordinates') }}</span>
            </div>
        </div>
    </footer>

    @if (setting('whatsapp_number') && ! ($hideWa ?? false))
        <a href="{{ wa_link('Hi '.$siteName.', I have a question') }}" class="wa-float" target="_blank" rel="noopener"><x-icon name="whatsapp"/><span>{{ content('footer.wa_float') }}</span></a>
    @endif
    {{-- mobile bottom tab bar --}}
    <nav class="tabbar" aria-label="Quick links">
        <a href="{{ route('home') }}" @class(['is-on' => request()->routeIs('home')]) data-fx="home"><x-icon name="mountain"/>Home</a>
        <a href="{{ route('shop') }}" @class(['is-on' => request()->routeIs('shop', 'product', 'rentals')]) data-fx="pack"><x-icon name="backpack"/>Shop</a>
        <a href="{{ route('trips') }}" @class(['is-on' => request()->routeIs('trips', 'trip', 'safaris', 'hikes', 'calendar', 'campsites', 'campsite')]) data-fx="compass"><x-icon name="compass"/>Trips</a>
        <a href="{{ wa_link('Hi '.setting('site_name', 'Salama Trail').'!') }}" target="_blank" rel="noopener" class="tab-wa" data-fx="chat"><x-icon name="whatsapp"/>Chat</a>
        <a href="{{ route('cart') }}" @class(['is-on' => request()->routeIs('cart', 'checkout')]) data-fx="bag"><x-icon name="bag"/>Bag @if ($cartCount)<span class="badge">{{ $cartCount }}</span>@endif</a>
    </nav>
    @stack('scripts')
</body>
</html>
