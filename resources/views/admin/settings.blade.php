<x-layouts.admin title="Settings">
    <div class="page-title"><div><h1>Settings</h1><p>Everything here is stored in the database. Secrets (passwords and API keys) are encrypted and never shown again after saving.</p></div></div>
    @php($ids = ['Brand & contact' => 'brand', 'Shop & delivery' => 'shop', 'Google login' => 'google', 'Announcement' => 'home', 'WhatsApp & social' => 'social', 'SMS (EgoSMS)' => 'sms', 'Payments' => 'payments'])
    <form method="POST" action="{{ route('admin.settings.save') }}" enctype="multipart/form-data" data-tabs>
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
                            <li>Set up the <b>OAuth consent screen</b>: External, app name "{{ setting('site_name', 'Tefxia Outdoors') }}", your support email.</li>
                            <li><b>Create credentials → OAuth client ID</b> → Application type <b>Web application</b>.</li>
                            <li>Under <b>Authorized redirect URIs</b> add exactly: <code class="mono" style="background:var(--bone);padding:2px 6px;border-radius:5px">{{ route('auth.google.callback') }}</code><br><small>Add your live domain's version too when you go live, e.g. https://yourdomain.com/auth/google/callback</small></li>
                            <li>Copy the <b>Client ID</b> and <b>Client secret</b> into the boxes below, tick the box and save.</li>
                        </ol>
                    </div>
                @elseif ($g === 'Payments')
                    <p class="muted" style="margin-top:0">Turn on Flutterwave and/or Pesapal for automatic Mobile Money and card payments. Set the Flutterwave webhook URL to <code class="mono">{{ route('payment.ipn', 'flutterwave') }}</code>. Pesapal's IPN is registered automatically. Direct Mobile Money orders are confirmed by you on the order page.</p>
                @endif
                <div class="form">
                    @foreach ($fields as $key => $f)
                        @php($type = $f['type'] ?? 'text')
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
