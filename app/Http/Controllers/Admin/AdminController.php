<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SmsLog;
use App\Models\Subscriber;
use App\Models\Trip;
use App\Models\User;
use App\Services\OrderService;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $paid = Order::where('payment_status', 'paid');
        $days = collect(range(29, 0))->map(fn ($d) => today()->subDays($d));
        $byDay = Order::where('payment_status', 'paid')->where('paid_at', '>=', today()->subDays(29))
            ->get(['total', 'paid_at'])->groupBy(fn ($o) => $o->paid_at->toDateString())->map->sum('total');

        $mix = OrderItem::whereHas('order', fn ($o) => $o->where('payment_status', 'paid'))
            ->select('kind', DB::raw('sum(line_total) as total'))->groupBy('kind')->pluck('total', 'kind');

        return view('admin.dashboard', [
            'revenue' => (clone $paid)->sum('total'),
            'revenueMonth' => (clone $paid)->where('paid_at', '>=', now()->startOfMonth())->sum('total'),
            'ordersCount' => Order::count(),
            'pendingCount' => Order::where('payment_status', 'unpaid')->where('status', '!=', 'cancelled')->count(),
            'customers' => User::where('role', 'customer')->count(),
            'subscribers' => Subscriber::count(),
            'unread' => ContactMessage::where('is_read', false)->count(),
            'commissionDue' => Order::where('commission_status', 'pending')->where('payment_status', 'paid')->sum('commission_amount'),
            'chart' => $days->map(fn ($d) => ['date' => $d->format('j M'), 'value' => (int) ($byDay[$d->toDateString()] ?? 0)])->values(),
            'mix' => $mix,
            'recent' => Order::with('items')->latest()->take(8)->get(),
            'upcomingTrips' => Trip::active()->upcoming()->whereNotNull('start_date')->orderBy('start_date')->take(5)->get(),
            'preorders' => Order::where('payment_status', 'paid')->whereIn('status', ['confirmed', 'ordered', 'in_transit'])
                ->whereHas('items', fn ($i) => $i->where('kind', 'gear'))->count(),
            'smsReady' => app(SmsService::class)->enabled(),
            'lowSetup' => ! Setting::get('whatsapp_number'),
            'topProducts' => OrderItem::whereIn('kind', ['gear', 'rental'])->whereHas('order', fn ($o) => $o->where('payment_status', 'paid'))
                ->select('name', DB::raw('sum(quantity) as qty'), DB::raw('sum(line_total) as total'))->groupBy('name')->orderByDesc('total')->take(5)->get(),
        ]);
    }

    // ---------------- Orders ----------------

    public function orders(Request $request)
    {
        $q = Order::with('items', 'club')->latest();
        if ($s = $request->get('q')) {
            $q->where(fn ($w) => $w->where('number', 'like', "%$s%")->orWhere('customer_name', 'like', "%$s%")->orWhere('customer_phone', 'like', "%$s%"));
        }
        foreach (['status', 'payment_status'] as $f) {
            if ($v = $request->get($f)) {
                $q->where($f, $v);
            }
        }
        if ($k = $request->get('kind')) {
            $q->whereHas('items', fn ($i) => $i->where('kind', $k));
        }

        return view('admin.orders.index', ['orders' => $q->paginate(25)->withQueryString()]);
    }

    public function order(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('items', 'payments', 'club', 'discountCode', 'user')]);
    }

    public function updateOrder(Request $request, Order $order, OrderService $service)
    {
        $data = $request->validate([
            'status' => 'required|in:'.implode(',', array_keys(Order::STATUSES)),
            'expected_delivery' => 'nullable|date',
            'commission_status' => 'nullable|in:none,pending,paid',
            'notes' => 'nullable|string',
        ]);
        $changed = $order->status !== $data['status'];
        $order->update($data);
        if ($changed) {
            $service->notifyStatus($order);
        }

        return back()->with('success', 'Order updated.');
    }

    public function markPaid(Request $request, Order $order, OrderService $service)
    {
        $data = $request->validate(['method' => 'required|string|max:40', 'reference' => 'nullable|string|max:120']);
        $order->payments()->create(['gateway' => $data['method'], 'reference' => $data['reference'], 'amount' => $order->total, 'status' => 'successful', 'payload' => ['by' => $request->user()->email]]);
        $service->markPaid($order, $data['method'], $data['reference']);

        return back()->with('success', 'Marked as paid. The customer has been sent their confirmation'.($order->groupLinks() ? ' and WhatsApp group link' : '').'.');
    }

    public function resendSms(Order $order, OrderService $service)
    {
        $service->sendConfirmation($order->load('items'));

        return back()->with('success', 'Confirmation SMS sent again. Check the SMS log for delivery status.');
    }

    // ---------------- Commissions ----------------

    public function commissions()
    {
        $clubs = Club::withCount(['orders as paid_orders' => fn ($o) => $o->where('payment_status', 'paid')])
            ->withSum(['orders as sales' => fn ($o) => $o->where('payment_status', 'paid')], 'total')
            ->withSum(['orders as due' => fn ($o) => $o->where('payment_status', 'paid')->where('commission_status', 'pending')], 'commission_amount')
            ->withSum(['orders as settled' => fn ($o) => $o->where('commission_status', 'paid')], 'commission_amount')
            ->get();

        return view('admin.commissions', compact('clubs'));
    }

    public function settleCommission(Club $club)
    {
        $club->orders()->where('payment_status', 'paid')->where('commission_status', 'pending')->update(['commission_status' => 'paid']);

        return back()->with('success', 'Commission for '.$club->name.' marked as settled.');
    }

    // ---------------- Settings ----------------

    public const SETTING_GROUPS = [
        'Brand & contact' => [
            'site_name' => ['label' => 'Site name', 'default' => 'Salama Trail'],
            'tagline' => ['label' => 'Tagline', 'default' => 'First hike. Right gear. Fair price.'],
            'contact_phone' => ['label' => 'Phone'],
            'contact_email' => ['label' => 'Email'],
            'address' => ['label' => 'Showroom / pickup address'],
            'opening_hours' => ['label' => 'Opening hours'],
            'logo' => ['label' => 'Logo for dark backgrounds (hero, footer, admin) — light/white version', 'type' => 'image'],
            'logo_light_bg' => ['label' => 'Logo for light backgrounds (header after scrolling) — dark version', 'type' => 'image'],
            'favicon' => ['label' => 'Favicon: browser tab icon (square PNG, 192×192 or larger)', 'type' => 'image'],
            'app_icon' => ['label' => 'Phone home-screen icon (square PNG, 180×180, no transparency)', 'type' => 'image'],
            'logo_badge' => ['label' => 'Round badge logo (footer)', 'type' => 'image'],
            'share_image' => ['label' => 'Picture shown when the site link is shared on WhatsApp/Facebook (1200×630)', 'type' => 'image'],
            'logo_height' => ['label' => 'Logo height in pixels', 'default' => '36'],
            'logo_show_name' => ['label' => 'Show site name next to the logo', 'type' => 'checkbox'],
            'effects_3d' => ['label' => 'Use 3D animated effects (off = real photos everywhere)', 'type' => 'checkbox'],
            'default_photo' => ['label' => 'Default photo URL used when an item has no photo'],
        ],
        'Fonts & colours' => [
            'font_preset' => ['label' => 'Font pairing (pick a ready-made pair, or Custom)', 'type' => 'select', 'options' => 'presets', 'default' => 'salama'],
            'font_heading' => ['label' => 'Headings font (titles, prices, buttons)', 'type' => 'select', 'options' => 'fonts', 'default' => 'Montserrat'],
            'font_body' => ['label' => 'Body font (paragraphs, menus, forms, checkout)', 'type' => 'select', 'options' => 'fonts', 'default' => 'Open Sans'],
            'font_accent' => ['label' => '[Bracket] accent words font', 'type' => 'select', 'options' => 'fonts_accent', 'default' => ''],
            'heading_weight' => ['label' => 'Headline thickness', 'type' => 'select', 'options' => ['' => 'Theme default', '400' => 'Regular', '500' => 'Medium', '600' => 'Semi-bold', '700' => 'Bold', '800' => 'Extra bold', '900' => 'Black (heaviest)'], 'default' => ''],
            'heading_uppercase' => ['label' => 'Show headlines in CAPITAL LETTERS', 'type' => 'checkbox', 'default' => '1'],
            'font_base_size' => ['label' => 'Body text size in pixels (13 to 22, empty = 16)', 'type' => 'number'],
            'button_style' => ['label' => 'Button corners', 'type' => 'select', 'options' => ['' => 'Theme default', 'rounded' => 'Rounded', 'pill' => 'Pill (fully round)', 'square' => 'Square'], 'default' => ''],
            'color_primary' => ['label' => 'Main colour (header, dark sections, primary buttons)', 'type' => 'color', 'placeholder' => '#0A4A27'],
            'color_accent' => ['label' => 'Accent colour (Book buttons, prices, [bracket] words)', 'type' => 'color', 'placeholder' => '#F47B0C'],
            'color_sand' => ['label' => 'Sand colour (soft panels)', 'type' => 'color', 'placeholder' => '#F6C46A'],
            'color_background' => ['label' => 'Page background', 'type' => 'color', 'placeholder' => '#FBFBF7'],
            'color_text' => ['label' => 'Text colour', 'type' => 'color', 'placeholder' => '#1B2A20'],
        ],
        'Shop & delivery' => [
            'delivery_fee' => ['label' => 'Kampala delivery fee (UGX)', 'default' => '10000'],
            'free_delivery_over' => ['label' => 'Free delivery on gear orders over (UGX, 0 = never free)', 'default' => '200000'],
            'returns_days' => ['label' => 'Returns window in days (0 = hide)', 'default' => '30'],
        ],
        'Google login' => [
            'google_login_enabled' => ['label' => 'Show "Continue with Google" on login and register', 'type' => 'checkbox'],
            'google_client_id' => ['label' => 'Google Client ID (ends in .apps.googleusercontent.com)'],
            'google_client_secret' => ['label' => 'Google Client secret', 'type' => 'secret'],
        ],
        'Announcement' => [
            'announcement' => ['label' => 'Top announcement bar (empty = hidden)'],
        ],
        'WhatsApp & social' => [
            'whatsapp_number' => ['label' => 'WhatsApp order number (e.g. 256700000000)'],
            'community_whatsapp_link' => ['label' => 'Default community WhatsApp group link (used when a trip has none)'],
            'instagram' => ['label' => 'Instagram URL'],
            'tiktok' => ['label' => 'TikTok URL'],
            'facebook' => ['label' => 'Facebook URL'],
            'x' => ['label' => 'X / Twitter URL'],
            'youtube' => ['label' => 'YouTube URL'],
        ],
        'SMS (EgoSMS)' => [
            'sms_enabled' => ['label' => 'Send SMS', 'type' => 'checkbox'],
            'egosms_username' => ['label' => 'EgoSMS username'],
            'egosms_password' => ['label' => 'EgoSMS password', 'type' => 'secret'],
            'egosms_sender_id' => ['label' => 'Sender ID', 'default' => 'SalamaTrail'],
            'egosms_sandbox' => ['label' => 'Use EgoSMS sandbox', 'type' => 'checkbox'],
            'egosms_api_url' => ['label' => 'API URL (advanced)', 'default' => 'https://www.egosms.co/api/v1/plain/'],
            'admin_sms_phone' => ['label' => 'Admin phone for new-order alerts'],
            'sms_on_status_change' => ['label' => 'SMS customers when order status changes', 'type' => 'checkbox'],
        ],
        'Payments' => [
            'manual_payment_enabled' => ['label' => 'Allow direct Mobile Money (confirmed by admin)', 'type' => 'checkbox', 'default' => '1'],
            'momo_mtn_number' => ['label' => 'MTN MoMo number / merchant code'],
            'momo_airtel_number' => ['label' => 'Airtel Money number / merchant code'],
            'momo_account_name' => ['label' => 'Registered account name'],
            'flutterwave_enabled' => ['label' => 'Enable Flutterwave', 'type' => 'checkbox'],
            'flutterwave_public_key' => ['label' => 'Flutterwave public key'],
            'flutterwave_secret_key' => ['label' => 'Flutterwave secret key', 'type' => 'secret'],
            'flutterwave_secret_hash' => ['label' => 'Flutterwave webhook secret hash', 'type' => 'secret'],
            'pesapal_enabled' => ['label' => 'Enable Pesapal', 'type' => 'checkbox'],
            'pesapal_sandbox' => ['label' => 'Pesapal sandbox mode', 'type' => 'checkbox'],
            'pesapal_consumer_key' => ['label' => 'Pesapal consumer key'],
            'pesapal_consumer_secret' => ['label' => 'Pesapal consumer secret', 'type' => 'secret'],
        ],
    ];

    public function settings()
    {
        return view('admin.settings', ['groups' => self::SETTING_GROUPS]);
    }

    public function saveSettings(Request $request)
    {
        foreach (self::SETTING_GROUPS as $fields) {
            foreach ($fields as $key => $f) {
                $type = $f['type'] ?? 'text';
                if ($type === 'checkbox') {
                    Setting::put($key, $request->boolean($key) ? '1' : '0');
                } elseif ($type === 'secret') {
                    if ($request->filled($key)) {
                        Setting::put($key, $request->input($key));
                    } elseif ($request->boolean($key.'_clear')) {
                        Setting::put($key, null);
                    }
                } elseif ($type === 'image') {
                    if ($request->hasFile($key)) {
                        $request->validate([$key => 'file|mimes:png,jpg,jpeg,webp,svg,ico|max:20480']);
                        Setting::put($key, $request->file($key)->store('uploads/brand', 'public'));
                    } elseif ($request->boolean($key.'_remove')) {
                        Setting::put($key, null);
                    }
                } elseif ($type === 'color') {
                    $v = trim((string) $request->input($key));
                    $v = preg_match('/^[0-9a-fA-F]{6}$/', $v) ? '#'.$v : $v; // typed without the #
                    Setting::put($key, preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? $v : null);
                } elseif ($type === 'select' && is_array($f['options'] ?? null)) {
                    Setting::put($key, array_key_exists((string) $request->input($key), $f['options']) ? (string) $request->input($key) : ($f['default'] ?? null));
                } elseif ($request->has($key)) {
                    Setting::put($key, $request->input($key));
                }
            }
        }

        return back()->with('success', 'Settings saved.');
    }

    // ---------------- Page content ----------------

    public function content(Request $request)
    {
        $sections = \App\Content\PageContent::sections();
        $current = $request->get('s', array_key_first($sections));
        abort_unless(isset($sections[$current]), 404);

        return view('admin.content', [
            'sections' => collect($sections)->map(fn ($s) => ['page' => $s['page'], 'label' => $s['label']])->groupBy('page', true),
            'current' => $current,
            'section' => $sections[$current],
        ]);
    }

    public function saveContent(Request $request)
    {
        $sections = \App\Content\PageContent::sections();
        $current = $request->input('s');
        abort_unless(isset($sections[$current]), 404);

        foreach ($sections[$current]['fields'] as $field => $def) {
            $key = \App\Content\PageContent::key($current, $field);
            $type = $def[0];
            switch ($type) {
                case 'checkbox':
                    Setting::put($key, $request->boolean($field) ? '1' : '0');
                    break;
                case 'image':
                case 'video':
                    if ($request->hasFile($field)) {
                        $request->validate([$field => $type === 'image' ? 'image|max:20480' : 'file|mimetypes:video/mp4,video/webm|max:51200']);
                        Setting::put($key, $request->file($field)->store('uploads/content', 'public'));
                    } elseif ($request->filled($field.'_url')) {
                        Setting::put($key, $request->input($field.'_url'));
                    } elseif ($request->boolean($field.'_remove')) {
                        Setting::put($key, null);
                    }
                    break;
                case 'items':
                    $rows = collect($request->input($field, []))
                        ->map(fn ($r) => collect($def['sub'])->keys()->mapWithKeys(fn ($k) => [$k => trim((string) ($r[$k] ?? ''))])->all())
                        ->filter(fn ($r) => implode('', $r) !== '')->values()->all();
                    Setting::put($key, json_encode($rows));
                    break;
                default:
                    Setting::put($key, (string) $request->input($field, ''));
            }
        }

        return redirect()->route('admin.content', ['s' => $current])->with('success', $sections[$current]['label'].' saved. Changes are live.');
    }

    public function resetContent(Request $request)
    {
        $current = $request->input('s');
        Setting::where('key', 'like', 'c.'.$current.'.%')->delete();
        \Illuminate\Support\Facades\Cache::forget('settings.all');

        return redirect()->route('admin.content', ['s' => $current])->with('success', 'Restored the original text for this section.');
    }

    // ---------------- SMS ----------------

    public function sms()
    {
        return view('admin.sms', ['logs' => SmsLog::latest()->paginate(30), 'enabled' => app(SmsService::class)->enabled()]);
    }

    public function sendSms(Request $request, SmsService $sms)
    {
        $data = $request->validate([
            'audience' => 'required|in:single,customers,trip',
            'to' => 'nullable|required_if:audience,single|string',
            'trip_id' => 'nullable|required_if:audience,trip|integer',
            'message' => 'required|string|max:459',
        ]);

        $numbers = match ($data['audience']) {
            'single' => [$data['to']],
            'customers' => User::where('role', 'customer')->whereNotNull('phone')->pluck('phone')->all(),
            'trip' => Order::where('payment_status', 'paid')->whereHas('items', fn ($i) => $i->where('kind', 'trip')->where('item_id', $data['trip_id']))->pluck('customer_phone')->all(),
        };
        $numbers = array_unique(array_filter($numbers));
        $ok = 0;
        foreach ($numbers as $n) {
            $ok += $sms->send($n, $data['message']) ? 1 : 0;
        }

        return back()->with($ok ? 'success' : 'error', "Sent {$ok} of ".count($numbers).' messages.'.($ok < count($numbers) ? ' See the log below for details.' : ''));
    }
}
