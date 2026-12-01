<x-layouts.admin title="SMS">
    <div class="page-title"><div><h1>SMS</h1><p>Sent through EgoSMS with the credentials in Settings.</p></div><span class="pill {{ $enabled ? 'pill--ok' : 'pill--warn' }}">{{ $enabled ? 'EgoSMS connected' : 'SMS not configured' }}</span></div>
    <div class="grid g11" style="align-items:start">
        <div class="card">
            <h3>Send a message</h3>
            <form method="POST" action="{{ route('admin.sms.send') }}" class="form">
                @csrf
                <div class="f c6"><label>Send to</label>
                    <select name="audience" class="select" data-audience>
                        <option value="single">One number</option>
                        <option value="trip">Everyone booked on a trip</option>
                        <option value="customers">All registered customers</option>
                    </select>
                </div>
                <div class="f c6" data-for-audience="single"><label>Phone</label><input name="to" class="input" placeholder="0772 000000"></div>
                <div class="f c6" data-for-audience="trip"><label>Trip</label>
                    <select name="trip_id" class="select">@foreach (\App\Models\Trip::orderByDesc('start_date')->get() as $t)<option value="{{ $t->id }}">{{ $t->title }} {{ $t->start_date ? '· '.$t->start_date->format('j M') : '' }}</option>@endforeach</select>
                </div>
                <div class="f"><label>Message</label><textarea name="message" class="textarea" maxlength="459" data-sms-count="#smscount" required></textarea><small id="smscount"></small></div>
                <div class="f"><button class="btn btn--ember" @disabled(! $enabled)><x-icon name="sms"/>Send</button>@unless ($enabled)<small>Add EgoSMS details in <a href="{{ route('admin.settings') }}#sms" style="text-decoration:underline">Settings</a> first.</small>@endunless</div>
            </form>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>To</th><th>Message</th><th>Status</th><th>When</th></tr></thead>
                <tbody>
                    @forelse ($logs as $l)
                        <tr><td class="mono">{{ $l->to }}</td><td>{{ Str::limit($l->message, 70) }}@if ($l->status !== 'sent' && $l->response)<br><small class="muted">{{ Str::limit($l->response, 80) }}</small>@endif</td><td><span class="pill {{ $l->status === 'sent' ? 'pill--ok' : ($l->status === 'skipped' ? 'pill--off' : 'pill--warn') }}">{{ $l->status }}</span></td><td class="mono">{{ $l->created_at->format('j M H:i') }}</td></tr>
                    @empty
                        <tr><td colspan="4" class="muted" style="text-align:center;padding:30px">No messages yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $logs->links('partials.pagination') }}
</x-layouts.admin>
