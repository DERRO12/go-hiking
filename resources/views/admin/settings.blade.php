<x-layouts.admin title="Settings">
    <div class="page-title"><div><h1>Settings</h1><p>Everything here is stored in the database. Secrets (passwords and API keys) are encrypted and never shown again after saving.</p></div></div>
    @php
        $ids = ['Brand & contact' => 'brand', 'Fonts & colours' => 'design', 'Shop & delivery' => 'shop', 'Google login' => 'google', 'Announcement' => 'home', 'WhatsApp & social' => 'social', 'SMS (EgoSMS)' => 'sms', 'Payments' => 'payments'];
    @endphp
    <form method="POST" action="{{ route('admin.settings.save') }}" enctype="multipart/form-data" data-tabs novalidate>
        @csrf
        <div class="tabs">@foreach ($groups as $g => $fields)<button data-tab="{{ $ids[$g] }}">{{ $g }}</button>@endforeach</div>
        @foreach ($groups as $g => $fields)
            <div class="card" data-panel="{{ $ids[$g] }}">
                @if ($g === 'SMS (EgoSMS)')
                    <p class="muted" style="margin-top:0">Get your username, password and sender ID from your <b>egosms.co</b> account. Customers receive an SMS when they pay (with their trip's WhatsApp group link), and you can send broadcasts from the SMS page.</p>
                @elseif ($g === 'Google login')
                    <div class="muted" style="margin-top:0;line-height:1.7">
                        <b style="color:var(--ink)">How to get the keys (5 minutes):</b>
                        <ol style="margin:6px 0 14px;padding-left:20px">
                            <li>Open <a href="https://console.cloud.google.com/apis/credentials" target="_blank" rel="noopener" style="text-decoration:underline">Google Cloud Console → Credentials</a> and create a project (e.g. "Tefxia Outdoors").</li>
                            <li>Set up the <b>OAuth consent screen</b>: External, app name "{{ setting('site_name', 'Salama Trail') }}", your support email.</li>
                            <li><b>Create credentials → OAuth client ID</b> → Application type <b>Web application</b>.</li>
                            <li>Under <b>Authorized redirect URIs</b> add exactly: <code class="mono" style="background:var(--bone);padding:2px 6px;border-radius:5px">{{ route('auth.google.callback') }}</code><br><small>Add your live domain's version too when you go live, e.g. https://yourdomain.com/auth/google/callback</small></li>
                            <li>Copy the <b>Client ID</b> and <b>Client secret</b> into the boxes below, tick the box and save.</li>
                        </ol>
                    </div>
                @elseif ($g === 'Fonts & colours')
                    <p class="muted" style="margin-top:0">Pick a ready-made font pairing or choose your own, then set your brand colours. Empty colours use the Salama Trail defaults. Changes show on the website as soon as you save.</p>
                    <link rel="stylesheet" href="https://fonts.bunny.net/css?family={{ collect(\App\Support\Theme::FONTS)->map(fn ($x) => $x[0].':'.(str_contains($x[1], '700') ? '400,700' : '400'))->implode('|') }}&display=swap">
                    <div class="font-preview" data-font-preview>
                        <small>Preview</small>
                        <div class="fp-h">Your next adventure <span class="fp-a">starts here.</span></div>
                        <p class="fp-b">Guided hikes, safaris and quality outdoor gear. Sat 12 Dec · 2 days · UGX 380,000</p>
                        <span class="fp-btn">Book now</span>
                    </div>
                    <script type="application/json" id="font-presets">@json(collect(\App\Support\Theme::PRESETS)->map(fn ($p) => ['h' => $p[1], 'b' => $p[2], 'a' => $p[3]]))</script>
                @elseif ($g === 'Payments')
                    <p class="muted" style="margin-top:0">Turn on Flutterwave and/or Pesapal for automatic Mobile Money and card payments. Set the Flutterwave webhook URL to <code class="mono">{{ route('payment.ipn', 'flutterwave') }}</code>. Pesapal's IPN is registered automatically. Direct Mobile Money orders are confirmed by you on the order page.</p>
                @endif
                <div class="form">
                    @foreach ($fields as $key => $f)
                        @php
                            $type = $f['type'] ?? 'text';
                        @endphp
                        <div class="f {{ in_array($type, ['textarea']) ? '' : 'c6' }}">
                            @if ($type === 'checkbox')
                                <label class="check"><input type="checkbox" name="{{ $key }}" value="1" @checked(setting($key, $f['default'] ?? '0') === '1')> {{ $f['label'] }}</label>
                            @else
                                <label for="s_{{ $key }}">{{ $f['label'] }}</label>
                                @if ($type === 'textarea')
                                    <textarea id="s_{{ $key }}" name="{{ $key }}" class="textarea" rows="3">{{ setting($key, $f['default'] ?? '') }}</textarea>
                                @elseif ($type === 'secret')
                                    <input id="s_{{ $key }}" type="password" name="{{ $key }}" class="input" autocomplete="new-password" placeholder="{{ setting($key) ? '•••••••• saved, type to replace' : 'Not set' }}">
                                    @if (setting($key))<span class="secret-state">✓ Saved (encrypted)</span><label class="check" style="height:auto;font-weight:500;font-size:13px"><input type="checkbox" name="{{ $key }}_clear" value="1"> Clear</label>@endif
                                @elseif ($type === 'image')
                                    <div class="img-field">
                                        @if (setting($key))<img src="{{ media(setting($key)) }}" alt="" style="width:auto;max-width:160px;height:56px;object-fit:contain;padding:8px;border-radius:10px;background:{{ $key === 'logo_light_bg' ? '#faf8f2' : 'var(--ink)' }};border:1px solid var(--line)">@endif
                                        <div style="display:grid;gap:6px;flex:1">
                                            <input type="file" name="{{ $key }}" accept="image/*,.svg,.ico" class="input" style="padding-top:8px">
                                            @if (setting($key))<label class="check" style="height:auto;font-weight:500;font-size:13px"><input type="checkbox" name="{{ $key }}_remove" value="1"> Remove</label>@endif
                                        </div>
                                    </div>
                                @elseif ($type === 'select')
                                    @php
                                        $opts = match ($f['options']) {
                                            'fonts' => \App\Support\Theme::fontOptions(),
                                            'fonts_accent' => \App\Support\Theme::fontOptions(true),
                                            'presets' => \App\Support\Theme::presetOptions(),
                                            default => $f['options'],
                                        };
                                        $cur = (string) setting($key, $f['default'] ?? '');
                                    @endphp
                                    <select id="s_{{ $key }}" name="{{ $key }}" class="select" data-setting="{{ $key }}">
                                        @foreach ($opts as $k => $v)<option value="{{ $k }}" @selected($cur === (string) $k) @if (in_array($f['options'], ['fonts', 'fonts_accent'], true) && $k !== '') style="font-family:'{{ $k }}'" @endif>{{ $v }}</option>@endforeach
                                    </select>
                                @elseif ($type === 'color')
                                    <div class="color-field" data-color-field>
                                        <input type="color" value="{{ setting($key) ?: ($f['placeholder'] ?? '#ffffff') }}" aria-label="Pick {{ strtolower($f['label']) }}">
                                        <input id="s_{{ $key }}" type="text" name="{{ $key }}" value="{{ setting($key) }}" class="input" placeholder="Default {{ $f['placeholder'] ?? '' }}" pattern="#[0-9a-fA-F]{6}" maxlength="7">
                                        <button type="button" class="btn btn--ghost btn--sm" data-color-clear>Default</button>
                                    </div>
                                @elseif ($type === 'number')
                                    <input id="s_{{ $key }}" type="number" name="{{ $key }}" class="input" value="{{ setting($key, $f['default'] ?? '') }}">
                                @else
                                    <input id="s_{{ $key }}" name="{{ $key }}" class="input" value="{{ setting($key, $f['default'] ?? '') }}">
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
        <div class="sticky-actions"><button class="btn btn--ember">Save settings</button></div>
    </form>
    <p class="muted" style="font-size:13px">Tip: wrap words in [square brackets] in the hero and promise titles to set them in the italic serif accent.</p>
</x-layouts.admin>
