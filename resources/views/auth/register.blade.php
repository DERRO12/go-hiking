<x-layouts.site title="Create account" :inline-errors="true" :hide-wa="true">
    <div class="auth">
        <div class="auth__art on-dark">
            <x-topo seed="register"/>
            <span class="eyebrow eyebrow--light" style="position:relative;margin-top:60px">Join the community</span>
            <h2>Track gear, book faster, <span class="serif">never lose a group link.</span></h2>
            <div class="trailmap" style="position:absolute;inset:0;height:100%;--photo:url('{{ media(content('home_hero.bg_image')) ?: setting('default_photo') }}')" data-trailmap data-seed="register-map" data-photo data-photo-src="{{ media(content('home_hero.bg_image')) ?: setting('default_photo') }}"></div>
        </div>
        <div class="auth__form">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <h1>Create account</h1>
                <p class="muted" style="margin:0">Already have one? <a href="{{ route('login') }}" style="text-decoration:underline">Log in</a></p>
                @if (\App\Http\Controllers\GoogleAuthController::enabled())
                    <a href="{{ route('auth.google') }}" class="btn btn--ghost btn--block google-btn"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5a5.5 5.5 0 01-2.4 3.6v3h3.9c2.3-2.1 3.5-5.2 3.5-8.8z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.1 0-5.8-2.1-6.7-5H1.3v3.1A12 12 0 0012 24z"/><path fill="#FBBC05" d="M5.3 14.3a7.2 7.2 0 010-4.6V6.6H1.3a12 12 0 000 10.8l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.4.6 4.6 1.8l3.4-3.4A12 12 0 001.3 6.6l4 3.1c.9-2.9 3.6-4.9 6.7-4.9z"/></svg><span>Continue with Google</span></a>
                    <div class="or-line"><span>or</span></div>
                @endif
                <div class="field"><label>Full name</label><input class="input" name="name" value="{{ old('name') }}" required autocomplete="name">@error('name')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field"><label>Phone</label><input class="input" name="phone" value="{{ old('phone') }}" required placeholder="07XX XXX XXX" autocomplete="tel">@error('phone')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="field"><label>Email</label><input class="input" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">@error('email')<span class="error-text">{{ $message }}</span>@enderror</div>
                <div class="form-grid">
                    <div class="field"><label>Password</label><input class="input" type="password" name="password" required autocomplete="new-password">@error('password')<span class="error-text">{{ $message }}</span>@enderror</div>
                    <div class="field"><label>Confirm</label><input class="input" type="password" name="password_confirmation" required autocomplete="new-password"></div>
                </div>
                <button class="btn btn--ember btn--block"><span>Create account</span><x-icon name="arrow"/></button>
            </form>
        </div>
    </div>
</x-layouts.site>
