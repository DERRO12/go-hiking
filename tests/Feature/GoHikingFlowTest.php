<?php

namespace Tests\Feature;

use App\Admin\Resources;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SmsLog;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoHikingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_public_pages_render(): void
    {
        foreach (['/', '/shop', '/hire', '/trips', '/campsites', '/destinations', '/journal', '/about', '/contact', '/faq', '/gallery', '/clubs', '/bag', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get(route('product', Product::first()))->assertOk();
        $this->get(route('trip', Trip::first()))->assertOk();
    }

    public function test_trip_booking_with_club_code_unlocks_whatsapp_link_and_sends_sms_after_payment(): void
    {
        Http::fake(['*' => Http::response('OK', 200)]);
        Setting::put('sms_enabled', '1');
        Setting::put('egosms_username', 'test-user');
        Setting::put('egosms_password', 'test-pass');

        $trip = Trip::first();
        $this->post('/bag/add', ['kind' => 'trip', 'id' => $trip->id, 'qty' => 2])->assertRedirect('/bag');
        $this->post('/bag/add', ['kind' => 'rental', 'id' => Product::where('is_rentable', true)->first()->id, 'qty' => 1, 'start' => today()->addDay()->toDateString(), 'end' => today()->addDays(3)->toDateString()]);
        $this->post('/bag/code', ['code' => 'kampala10'])->assertSessionHasNoErrors();

        $this->post('/checkout', ['name' => 'Test Hiker', 'phone' => '0772123456', 'payment_method' => 'manual'])->assertRedirect();
        $order = Order::latest('id')->first();

        $this->assertSame(2, $order->items->firstWhere('kind', 'trip')->quantity);
        $this->assertGreaterThan(0, $order->discount);
        $this->assertNotNull($order->club_id);
        $this->assertGreaterThan(0, $order->commission_amount);
        $this->assertSame([], $order->groupLinks(), 'Link must stay hidden until paid');

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin)->post(route('admin.orders.paid', $order), ['method' => 'mtn_momo', 'reference' => 'TX1'])->assertRedirect();

        $order->refresh()->load('items');
        $this->assertTrue($order->isPaid());
        $this->assertNotEmpty($order->groupLinks());
        $this->assertSame(1, $order->discountCode->fresh()->used_count);

        $sms = SmsLog::where('to', '256772123456')->latest('id')->first();
        $this->assertNotNull($sms);
        $this->assertSame('sent', $sms->status);
        $this->assertStringContainsString($trip->whatsapp_group_link, $sms->message);
        Http::assertSent(fn ($r) => str_contains($r->url(), 'egosms.co') && $r['username'] === 'test-user');
    }

    public function test_admin_pages_render_and_crud_works(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin);

        foreach (['admin.dashboard', 'admin.orders', 'admin.commissions', 'admin.settings', 'admin.sms'] as $r) {
            $this->get(route($r))->assertOk();
        }
        foreach (array_keys(Resources::all()) as $key) {
            $this->get(route('admin.resource.index', $key))->assertOk();
            if (! (Resources::all()[$key]['readonly'] ?? false)) {
                $this->get(route('admin.resource.create', $key))->assertOk();
            }
            $model = Resources::all()[$key]['model'];
            if ($first = $model::first()) {
                $this->get(route('admin.resource.edit', [$key, $first->id]))->assertOk();
            }
        }

        $this->post(route('admin.resource.store', 'trips'), [
            'title' => 'Test Ridge Walk', 'type' => 'hike', 'difficulty' => 'easy', 'price' => 50000, 'capacity' => 10, 'duration_days' => 1,
            'whatsapp_group_link' => 'https://chat.whatsapp.com/test', 'is_active' => 1,
            'itinerary' => [['title' => 'Walk', 'details' => 'All day']],
        ])->assertRedirect();
        $this->assertDatabaseHas('trips', ['slug' => 'test-ridge-walk', 'whatsapp_group_link' => 'https://chat.whatsapp.com/test']);

        $this->post(route('admin.settings.save'), ['egosms_username' => 'abc', 'egosms_password' => 'secret-pw', 'sms_enabled' => '1'])->assertRedirect();
        $raw = \DB::table('settings')->where('key', 'egosms_password')->value('value');
        $this->assertNotSame('secret-pw', $raw, 'Secret must be stored encrypted');
        $this->assertSame('secret-pw', Setting::get('egosms_password'));
    }

    public function test_active_trip_requires_whatsapp_link_and_saves_videos_and_faqs(): void
    {
        $this->actingAs(User::where('role', 'admin')->first());

        $base = ['title' => 'No Link Trip', 'type' => 'hike', 'difficulty' => 'easy', 'price' => 1000, 'capacity' => 5, 'duration_days' => 1, 'is_active' => 1];
        $this->post(route('admin.resource.store', 'trips'), $base)->assertSessionHasErrors('whatsapp_group_link');

        $this->post(route('admin.resource.store', 'trips'), $base + [
            'whatsapp_group_link' => 'https://chat.whatsapp.com/abc',
            'videos' => "https://youtu.be/dQw4w9WgXcQ\nhttps://www.tiktok.com/@club/video/7234567890123456789",
            'faqs' => [['question' => 'Parking?', 'answer' => 'Yes']],
            'joining_info' => 'Meet at the blue gate',
        ])->assertSessionHasNoErrors();

        $trip = Trip::where('slug', 'no-link-trip')->first();
        $this->assertCount(2, $trip->video_embeds);
        $this->assertSame('iframe', $trip->video_embeds[0]['type']);
        $this->assertSame('Parking?', $trip->faqs[0]['question']);

        $page = $this->get(route('trip', $trip))->assertOk();
        $page->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false);
        $page->assertDontSee('Meet at the blue gate'); // private until paid
    }

    public function test_joining_info_shown_on_order_only_after_payment(): void
    {
        Http::fake();
        $trip = Trip::first();
        $trip->update(['joining_info' => 'Secret pick-up spot by the fountain']);
        $this->post('/bag/add', ['kind' => 'trip', 'id' => $trip->id]);
        $this->post('/checkout', ['name' => 'A B', 'phone' => '0772000001', 'payment_method' => 'manual']);
        $order = Order::latest('id')->first();

        $this->get(route('orders.show', [$order, 'token' => $order->access_token]))->assertDontSee('Secret pick-up spot');
        app(\App\Services\OrderService::class)->markPaid($order, 'cash');
        $this->get(route('orders.show', [$order, 'token' => $order->access_token]))
            ->assertSee('Secret pick-up spot')->assertSee($trip->whatsapp_group_link);
    }

    public function test_logo_and_favicon_uploaded_in_settings_show_everywhere(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->actingAs(User::where('role', 'admin')->first());

        $this->post(route('admin.settings.save'), [
            'logo' => \Illuminate\Http\UploadedFile::fake()->image('logo-white.png', 300, 80),
            'logo_light_bg' => \Illuminate\Http\UploadedFile::fake()->image('logo-dark.png', 300, 80),
            'favicon' => \Illuminate\Http\UploadedFile::fake()->image('icon.png', 512, 512),
        ])->assertRedirect();

        $home = $this->get('/')->assertOk();
        $home->assertSee(Setting::get('logo'))->assertSee(Setting::get('logo_light_bg'))->assertSee(Setting::get('favicon'));
        $this->get(route('admin.dashboard'))->assertSee(Setting::get('logo'));

        $this->post(route('admin.settings.save'), ['logo_light_bg_remove' => 1])->assertRedirect();
        $this->assertNull(Setting::get('logo_light_bg'));
    }

    public function test_page_content_editor_controls_hero_and_sections(): void
    {
        $this->actingAs(User::where('role', 'admin')->first());

        foreach (array_keys(\App\Content\PageContent::sections()) as $s) {
            $this->get(route('admin.content', ['s' => $s]))->assertOk();
        }

        $this->post(route('admin.content.save'), [
            's' => 'home_hero', 'title' => 'Climb [higher] with us', 'text' => 'Custom hero text', 'bg_mode' => 'scene', 'overlay' => 'strong',
            'cta1_label' => 'Gear up', 'cta1_link' => '/shop', 'cta2_label' => '', 'cta2_link' => '',
            'meta' => [['label' => 'HQ', 'value' => 'Ntinda']], 'scroll_label' => 'Down we go',
        ])->assertRedirect();
        $this->post(route('admin.content.save'), ['s' => 'home_strip', 'items' => "Alpha line\nBeta line"])->assertRedirect(); // show unticked => hidden
        $this->post(route('admin.content.save'), ['s' => 'page_shop', 'title' => 'Our gear wall', 'text' => 'Shop intro', 'eyebrow' => ''])->assertRedirect();

        $home = $this->get('/')->assertOk();
        $home->assertSee('Climb <span class="serif">higher</span> with us', false)->assertSee('Custom hero text')->assertSee('Gear up')
            ->assertSee('Ntinda')->assertSee('hero--overlay-strong')->assertDontSee('Alpha line')->assertDontSee('Find a hike');
        $this->get('/shop')->assertSee('Our gear wall')->assertSee('Shop intro');

        $this->post(route('admin.content.reset'), ['s' => 'page_shop']);
        $this->get('/shop')->assertSee('Gear that earns its place');
    }

    public function test_google_login_uses_admin_keys_and_creates_customer(): void
    {
        $this->get('/auth/google')->assertNotFound(); // off until configured
        $this->get('/login')->assertDontSee('Continue with Google');

        Setting::put('google_login_enabled', '1');
        Setting::put('google_client_id', 'test-id.apps.googleusercontent.com');
        Setting::put('google_client_secret', 'test-secret');
        $this->get('/login')->assertSee('Continue with Google');

        $redirect = $this->get('/auth/google');
        $redirect->assertRedirect();
        $this->assertStringContainsString('accounts.google.com', $redirect->headers->get('Location'));
        $this->assertStringContainsString('client_id=test-id.apps.googleusercontent.com', $redirect->headers->get('Location'));

        $gUser = \Mockery::mock(\Laravel\Socialite\Two\User::class);
        $gUser->shouldReceive('getId')->andReturn('g-123');
        $gUser->shouldReceive('getEmail')->andReturn('newhiker@example.test');
        $gUser->shouldReceive('getName')->andReturn('New Hiker');
        $gUser->shouldReceive('getNickname')->andReturn(null);
        $gUser->shouldReceive('getAvatar')->andReturn('https://example.test/a.png');
        \Laravel\Socialite\Facades\Socialite::shouldReceive('driver->user')->andReturn($gUser);

        $this->get('/auth/google/callback')->assertRedirect(route('account.profile'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'newhiker@example.test', 'google_id' => 'g-123', 'role' => 'customer']);
    }

    public function test_outdoorsy_parity_pages_render(): void
    {
        foreach (['/calendar', '/inquire', '/vehicles', '/shop?deals=1', '/shop?condition=used', '/trips?type=gorilla', '/p/cancellation-policy'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/calendar')->assertSee('slots left')->assertSee('Bwindi Gorilla Trek');
        $ics = $this->get('/calendar.ics')->assertOk();
        $this->assertStringContainsString('BEGIN:VCALENDAR', $ics->getContent());
        $this->assertStringContainsString('SUMMARY:Bwindi Gorilla Trek', $ics->getContent());
        // long-form home sections are off by default (brief home page) and can be switched on in Page content
        $this->get('/')->assertDontSee('Expedition vehicles');
        Setting::put('c.home_peaks.show', '1'); Setting::put('c.home_vehicles.show', '1');
        $this->get('/')->assertSee('Mountains &amp; trails', false)->assertSee('Expedition vehicles');
    }

    public function test_booking_a_specific_departure_with_foreign_tier_price(): void
    {
        Http::fake();
        $trip = Trip::where('slug', 'bwindi-gorilla-trek')->first();
        $dep = $trip->departures()->orderBy('start_date')->skip(1)->first();

        $this->get(route('trip', ['trip' => $trip, 'dep' => $dep->id]))->assertOk()->assertSee('Foreign non-resident');
        $this->post('/bag/add', ['kind' => 'trip', 'id' => $trip->id, 'qty' => 2, 'departure' => $dep->id, 'tier' => 'fnr', 'package' => $trip->packages()->where('name', 'Budget lodge')->value('id')])->assertRedirect('/bag');
        $this->post('/checkout', ['name' => 'Visitor', 'phone' => '0772000002', 'payment_method' => 'manual']);
        $order = Order::latest('id')->first();
        $item = $order->items->first();

        $this->assertSame($dep->id, $item->departure_id);
        $this->assertSame('fnr', $item->tier);
        $this->assertSame(4600000 * 2, $order->total);
        $this->assertSame($dep->start_date->toDateString(), $item->start_date->toDateString());

        app(\App\Services\OrderService::class)->markPaid($order, 'cash');
        $this->assertSame($dep->capacityValue() - 2, $dep->fresh()->seatsLeft());
        $this->assertSame($trip->capacity, $trip->departures()->orderBy('start_date')->first()->seatsLeft(), 'other dates unaffected');
    }

    public function test_full_departure_cannot_be_booked(): void
    {
        $trip = Trip::where('slug', 'bwindi-gorilla-trek')->first();
        $dep = $trip->departures()->orderBy('start_date')->first();
        $dep->update(['capacity' => 1]);
        $this->post('/bag/add', ['kind' => 'trip', 'id' => $trip->id, 'qty' => 2, 'departure' => $dep->id])->assertSessionHasErrors('qty');
    }

    public function test_inquiry_gets_reference_and_delivery_fee_applies(): void
    {
        Http::fake();
        $this->post('/inquire', ['activity_type' => 'corporate', 'name' => 'Corp Lead', 'email' => 'corp@example.test', 'group_size' => 25, 'message' => 'Team hike in March'])
            ->assertSessionHas('success');
        $msg = \App\Models\ContactMessage::latest('id')->first();
        $this->assertStringStartsWith('GH-Q', $msg->reference);
        $this->assertSame(25, $msg->group_size);

        Setting::put('delivery_fee', '15000');
        Setting::put('free_delivery_over', '1000000');
        $p = Product::where('price', '<', 200000)->first();
        $this->post('/bag/add', ['kind' => 'gear', 'id' => $p->id]);
        $this->post('/checkout', ['name' => 'Buyer', 'phone' => '0772000003', 'payment_method' => 'manual', 'fulfilment' => 'delivery', 'address' => 'Ntinda'])->assertRedirect();
        $order = Order::latest('id')->first();
        $this->assertSame(15000, $order->delivery_fee);
        $this->assertSame($p->price + 15000, $order->total);
    }

    public function test_admin_can_manage_departures(): void
    {
        $this->actingAs(User::where('role', 'admin')->first());
        $trip = Trip::first();
        $existing = $trip->departures()->first();
        $this->put(route('admin.resource.update', ['trips', $trip->id]), [
            'title' => $trip->title, 'type' => $trip->type, 'difficulty' => $trip->difficulty, 'price' => $trip->price, 'capacity' => 12, 'duration_days' => 1,
            'whatsapp_group_link' => 'https://chat.whatsapp.com/x', 'is_active' => 1, 'departures_present' => 1, 'close_days_before' => 0,
            'departures' => [
                ['id' => $existing->id, 'start_date' => today()->addDays(40)->toDateString(), 'capacity' => 5, 'status' => 'open'],
                ['start_date' => today()->addDays(70)->toDateString(), 'price' => 99000, 'status' => 'open'],
            ],
        ])->assertSessionHasNoErrors();
        $this->assertSame(2, $trip->departures()->count());
        $this->assertSame(today()->addDays(40)->toDateString(), $trip->fresh()->start_date->toDateString());
        $this->get(route('admin.resource.edit', ['trips', $trip->id]))->assertOk()->assertSee('Add departure date');
        $this->get(route('admin.resource.index', 'vehicles'))->assertOk();
    }

    public function test_variants_require_choice_price_per_variant_and_reach_the_order(): void
    {
        Http::fake();
        $jacket = Product::where('slug', 'packable-rain-jacket')->first();
        $this->assertTrue($jacket->hasVariants());
        $this->get(route('product', $jacket))->assertOk()->assertSee('variant-picker', false)->assertSee('Forest');
        $this->get('/shop')->assertSee('Choose options');

        // no variant chosen -> error
        $this->post('/bag/add', ['kind' => 'gear', 'id' => $jacket->id])->assertSessionHasErrors('variant');

        $xxl = $jacket->variants->first(fn ($v) => $v->values['Size'] === 'XXL' && $v->values['Colour'] === 'Ember');
        $this->post('/bag/add', ['kind' => 'gear', 'id' => $jacket->id, 'variant' => $xxl->id, 'qty' => 2])->assertRedirect('/bag');
        $this->get('/bag')->assertSee('Ember / XXL');
        $this->post('/checkout', ['name' => 'Size Tester', 'phone' => '0772000004', 'payment_method' => 'manual']);
        $item = Order::latest('id')->first()->items->first();
        $this->assertSame($xxl->id, $item->variant_id);
        $this->assertSame('Ember / XXL', $item->variant_label);
        $this->assertSame(($jacket->price + 15000) * 2, $item->line_total);

        // sold-out variant can't be bought
        $boots = Product::where('slug', 'mid-hiking-boots-waterproof')->first();
        $sold = $boots->variants->firstWhere('availability', 'out_of_stock');
        $this->post('/bag/add', ['kind' => 'gear', 'id' => $boots->id, 'variant' => $sold->id])->assertSessionHasErrors('variant');
    }

    public function test_admin_options_generate_variants_and_keep_edits(): void
    {
        $this->actingAs(User::where('role', 'admin')->first());
        $p = Product::where('slug', 'insulated-bottle-750ml')->first();
        $base = ['name' => $p->name, 'price' => $p->price, 'availability' => 'preorder', 'is_for_sale' => 1, 'is_active' => 1];

        $this->put(route('admin.resource.update', ['products', $p->id]), $base + [
            'options' => [['name' => 'Colour', 'type' => 'color', 'values' => 'Forest #2f5a3a, Sand #d8c7a3'], ['name' => 'Size', 'type' => 'button', 'values' => '500ml, 750ml, 1L']],
        ])->assertSessionHasNoErrors();
        $p->refresh()->load('variants');
        $this->assertCount(6, $p->variants);
        $this->assertSame('#2f5a3a', $p->options[0]['values'][0]['hex']);

        $v = $p->variants->first();
        $this->put(route('admin.resource.update', ['products', $p->id]), $base + [
            'options' => [['name' => 'Colour', 'type' => 'color', 'values' => 'Forest #2f5a3a, Sand #d8c7a3'], ['name' => 'Size', 'type' => 'button', 'values' => '500ml, 750ml']],
            'variants' => [$v->id => ['price' => 77000, 'stock' => 3, 'is_active' => 1, 'sku' => 'BTL-1']],
        ])->assertSessionHasNoErrors();
        $p->refresh()->load('variants');
        $this->assertCount(4, $p->variants);
        $this->assertSame(77000, $p->variants->firstWhere('id', $v->id)->price);
        $this->get(route('admin.resource.edit', ['products', $p->id]))->assertOk()->assertSee('BTL-1');
    }

    public function test_trip_packages_priced_separately_and_limited_per_date(): void
    {
        Http::fake();
        $trip = Trip::where('slug', 'sipi-falls-three-waterfall-trek')->first();
        $this->get(route('trip', $trip))->assertOk()->assertSee('Choose your package')->assertSee('Lodge comfort')->assertSee('Most popular');
        $this->get('/trips')->assertSee(ugx(380000));

        // package is required
        $this->post('/bag/add', ['kind' => 'trip', 'id' => $trip->id])->assertSessionHasErrors('package');

        $lodge = $trip->packages()->where('name', 'Lodge comfort')->first();
        $dep = $trip->departures()->orderBy('start_date')->first();
        $this->post('/bag/add', ['kind' => 'trip', 'id' => $trip->id, 'qty' => 2, 'departure' => $dep->id, 'package' => $lodge->id])->assertRedirect('/bag');
        $this->get('/bag')->assertSee('Lodge comfort');
        $this->post('/checkout', ['name' => 'Pkg Tester', 'phone' => '0772000005', 'payment_method' => 'manual']);
        $order = Order::latest('id')->first();
        $item = $order->items->first();
        $this->assertSame($lodge->id, $item->package_id);
        $this->assertSame(750000 * 2, $order->total);

        app(\App\Services\OrderService::class)->markPaid($order, 'cash');
        $this->assertSame(4, $lodge->seatsLeftOn($dep));
        $this->post('/bag/add', ['kind' => 'trip', 'id' => $trip->id, 'qty' => 5, 'departure' => $dep->id, 'package' => $lodge->id])->assertSessionHasErrors('package');

        // admin can edit packages
        $this->actingAs(User::where('role', 'admin')->first());
        $this->get(route('admin.resource.edit', ['trips', $trip->id]))->assertOk()->assertSee('Add package');
    }

    public function test_admin_can_log_in_with_username_and_prehashed_password(): void
    {
        $hash = password_hash('trail-secret-1', PASSWORD_BCRYPT, ['cost' => 10]);
        $admin = User::where('role', 'admin')->first();
        \Illuminate\Support\Facades\DB::table('users')->where('id', $admin->id)->update(['username' => 'admin', 'password' => $hash]);

        $this->post('/login', ['login' => 'admin', 'password' => 'wrong'])->assertSessionHasErrors('login');
        $this->post('/login', ['login' => 'admin', 'password' => 'trail-secret-1'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin->fresh());
    }

    public function test_hero_slides_render_and_are_admin_managed(): void
    {
        $home = $this->get('/')->assertOk();
        $home->assertSee('data-hero-slider', false)->assertSee('Three waterfalls.')->assertSee('hs-bar', false);

        $this->actingAs(User::where('role', 'admin')->first());
        $this->get(route('admin.resource.index', 'hero_slides'))->assertOk()->assertSee('Your first hike');
        $this->post(route('admin.resource.store', 'hero_slides'), ['title' => 'Rwenzori [in the clouds]', 'image_url' => '/images/photos/hero.jpg', 'seconds' => 6, 'sort' => 99, 'is_active' => 1, 'align' => 'center'])->assertRedirect();
        $this->get('/')->assertSee('Rwenzori <span class="serif">in the clouds</span>', false);

        \App\Models\HeroSlide::query()->update(['is_active' => false]);
        $this->get('/')->assertOk()->assertDontSee('data-hero-slider', false); // falls back to single hero
    }

    public function test_non_admin_cannot_open_admin(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->get('/account')->assertOk();
    }

    public function test_admin_sets_hero_slide_text_size_and_colours(): void
    {
        $this->actingAs(User::where('role', 'admin')->first());
        $slide = \App\Models\HeroSlide::orderBy('sort')->first() ?? \App\Models\HeroSlide::create(['title' => 'Test [slide]', 'sort' => 0, 'is_active' => true, 'seconds' => 7]);
        $this->get(route('admin.resource.edit', ['hero_slides', $slide->id]))->assertOk()->assertSee('data-color-field', false);
        $data = ['title' => $slide->title, 'align' => 'left', 'seconds' => 7, 'sort' => 0, 'is_active' => 1, 'title_size' => 88, 'title_size_mobile' => 34, 'text_size' => 19, 'title_color' => '#FFEEAA', 'accent_color' => '#7fd1ff', 'text_color' => ''];
        $this->put(route('admin.resource.update', ['hero_slides', $slide->id]), $data)->assertRedirect();
        $this->assertSame(88, (int) $slide->fresh()->title_size);
        $this->assertNull($slide->fresh()->text_color);
        $this->put(route('admin.resource.update', ['hero_slides', $slide->id]), ['title_color' => 'red'] + $data)->assertSessionHasErrors('title_color');
        \App\Models\Setting::put('c.home_hero.bg_mode', 'slider');
        $this->get('/')->assertOk()->assertSee('--hs-title:88px', false)->assertSee('--hs-accent-c:#7fd1ff', false);
    }

    public function test_admin_chooses_fonts_and_colours(): void
    {
        $this->actingAs(User::where('role', 'admin')->first());
        $this->get(route('admin.settings'))->assertOk()->assertSee('Fonts &amp; colours', false)->assertSee('Playfair Display');
        $this->post(route('admin.settings.save'), ['font_preset' => 'custom', 'font_heading' => 'Montserrat', 'font_body' => 'Open Sans', 'font_accent' => '', 'color_accent' => '#2A7F9E', 'color_primary' => 'not-a-colour', 'button_style' => 'pill', 'heading_weight' => '700'])->assertRedirect();
        $this->assertNull(setting('color_primary'));
        $this->get('/')->assertOk()
            ->assertSee('montserrat:400', false)->assertSee('open-sans:400', false)
            ->assertSee("--display:'Montserrat'", false)->assertSee('--ember:#2a7f9e', false)->assertSee('border-radius:999px', false);
        $this->post(route('admin.settings.save'), ['font_preset' => 'luxury', 'font_heading' => 'Montserrat', 'font_body' => 'Open Sans']);
        $this->get('/')->assertSee("--display:'Playfair Display'", false)->assertSee("--sans:'Lato'", false);
    }

    public function test_home_shows_salama_trail_brand_category_tiles_and_trust_bar(): void
    {
        \App\Models\Category::where("slug", "backpacks")->update(["image" => "/images/salama/p-backpack.jpg", "description" => "Carry more. Explore further."]);
        $this->get("/")->assertOk()
            ->assertSee("Salama Trail")
            ->assertSee("cat-tile", false)->assertSee("/images/salama/p-backpack.jpg", false)->assertSee("Carry more. Explore further.")
            ->assertSee("trust-band", false)->assertSee("Adventure tested")
            ->assertSee("--display:\x27Montserrat\x27", false);
    }

    public function test_uploaded_images_are_served_without_the_storage_symlink(): void
    {
        $dir = storage_path("app/public/uploads/test-media");
        @mkdir($dir, 0775, true);
        file_put_contents("$dir/banner.jpg", "fake-jpeg");
        $this->assertStringEndsWith("/media/uploads/test-media/banner.jpg", media("uploads/test-media/banner.jpg"));
        $this->get("/media/uploads/test-media/banner.jpg")->assertOk();
        $this->get("/media/uploads/test-media/missing.jpg")->assertNotFound();
        $this->get("/media/../.env")->assertNotFound();
        @unlink("$dir/banner.jpg"); @rmdir($dir);
    }
}
