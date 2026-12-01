<x-layouts.site title="Profile" :inline-errors="true">
    <div class="wrap wrap--narrow acct">
        <div class="acct__head">
            <div><a href="{{ route('account') }}" class="crumbs" style="color:var(--muted)">← Dashboard</a><h1 style="margin-top:10px">Profile</h1></div>
        </div>
        <form method="POST" action="{{ route('account.profile.update') }}" class="panel form-grid">
            @csrf
            <div class="field"><label>Full name</label><input class="input" name="name" value="{{ old('name', $user->name) }}" required>@error('name')<span class="error-text">{{ $message }}</span>@enderror</div>
            <div class="field"><label>Phone</label><input class="input" name="phone" value="{{ old('phone', $user->phone) }}" required>@error('phone')<span class="error-text">{{ $message }}</span>@enderror</div>
            <div class="field full"><label>Email</label><input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<span class="error-text">{{ $message }}</span>@enderror</div>
            <h3 class="full" style="margin:16px 0 0">Change password</h3>
            <div class="field full"><label>Current password</label><input class="input" type="password" name="current_password" autocomplete="current-password">@error('current_password')<span class="error-text">{{ $message }}</span>@enderror</div>
            <div class="field"><label>New password</label><input class="input" type="password" name="password" autocomplete="new-password">@error('password')<span class="error-text">{{ $message }}</span>@enderror</div>
            <div class="field"><label>Confirm</label><input class="input" type="password" name="password_confirmation" autocomplete="new-password"></div>
            <div class="full"><button class="btn btn--ember"><span>Save</span></button></div>
        </form>
    </div>
    <div style="height:100px"></div>
</x-layouts.site>
