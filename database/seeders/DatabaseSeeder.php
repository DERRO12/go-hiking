<?php

namespace Database\Seeders;

use App\Models\Campsite;
use App\Models\Category;
use App\Models\Club;
use App\Models\Destination;
use App\Models\DiscountCode;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Starter content so the site looks alive on first run. Everything here is editable in /admin.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- admin ----------
        $admin = User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@gohiking.test')],
            ['name' => 'Tefxia Admin', 'username' => env('ADMIN_USERNAME', 'admin'), 'phone' => '0700000000', 'role' => 'admin', 'password' => env('ADMIN_PASSWORD', Str::random(16))]
        );
        // A pre-hashed (bcrypt) admin password can be supplied as ADMIN_PASSWORD_HASH; it is stored as-is.
        if ($hash = env('ADMIN_PASSWORD_HASH')) {
            \Illuminate\Support\Facades\DB::table('users')->where('id', $admin->id)->update(['password' => $hash]);
        }

        // ---------- settings ----------
        $settings = [
            'site_name' => 'Tefxia Outdoors',
            'tagline' => 'Gear up. Get out. Explore.',
            'contact_phone' => '+256 700 000 000',
            'contact_email' => 'hello@tefxia.com',
            'address' => 'Kisementi, Kampala',
            'opening_hours' => 'Mon–Sat, 9am–6pm',
            'whatsapp_number' => '256700000000',
            'instagram' => 'https://instagram.com/',
            'tiktok' => 'https://tiktok.com/',
            'manual_payment_enabled' => '1',
            'momo_mtn_number' => '0770 000 000',
            'momo_airtel_number' => '0750 000 000',
            'momo_account_name' => 'Tefxia Outdoors Ltd',
            'egosms_sender_id' => 'Tefxia',
            'sms_enabled' => '0',
            'sms_on_status_change' => '1',
        ];
        foreach ($settings as $k => $v) {
            if (Setting::where('key', $k)->doesntExist()) {
                Setting::put($k, $v);
            }
        }

        // ---------- categories ----------
        $cats = collect([
            ['Tents & shelter', 'tent'], ['Backpacks', 'backpack'], ['Footwear', 'boot'], ['Clothing & rain', 'jacket'],
            ['Sleeping', 'sleep'], ['Camp kitchen', 'stove'], ['Lighting', 'lamp'], ['Hydration', 'bottle'], ['Navigation & safety', 'compass'],
        ])->mapWithKeys(fn ($c, $i) => [$c[1] => Category::updateOrCreate(['slug' => Str::slug($c[0])], ['name' => $c[0], 'icon' => $c[1], 'sort' => $i])]);

        // ---------- products ----------
        $products = [
            ['tent', '2-Person Trekking Tent', 'Trailhead', 'Double-wall dome that pitches in five minutes and shrugs off Elgon downpours.', 389000, 520000, true, 35000, 100000, 'beginner', ['Weight' => '2.1 kg', 'Capacity' => '2 people', 'Waterproofing' => '3000 mm', 'Packed size' => '45 × 15 cm']],
            ['tent', '4-Person Family Camping Tent', 'Trailhead', 'Stand-up height, two doors and a porch for muddy boots. Ideal for Lake Bunyonyi weekends.', 690000, 890000, true, 55000, 150000, 'beginner', ['Weight' => '6.4 kg', 'Capacity' => '4 people', 'Waterproofing' => '2000 mm']],
            ['tent', 'Ultralight Tarp 3×3', 'Ridgeline', 'A versatile rain shelter for rest stops, cooking or minimalist camping.', 145000, null, false, null, null, 'intermediate', ['Weight' => '480 g', 'Size' => '3 × 3 m']],
            ['backpack', 'Day Pack 25L', 'Ridgeline', 'Ventilated back, hip belt and a rain cover tucked in the base. The one pack every first-timer needs.', 165000, 240000, true, 15000, 50000, 'beginner', ['Volume' => '25 L', 'Weight' => '780 g', 'Rain cover' => 'Included']],
            ['backpack', 'Trekking Pack 50L', 'Ridgeline', 'Adjustable back system for multi-day treks like Sipi to Mount Elgon.', 349000, 480000, true, 30000, 120000, 'intermediate', ['Volume' => '50 + 10 L', 'Weight' => '1.6 kg', 'Back length' => 'Adjustable']],
            ['boot', 'Mid Hiking Boots, Waterproof', 'Trailhead', 'Grippy lugs for red-soil mud, a waterproof membrane and ankle support. Broken in after one walk.', 279000, 390000, false, null, null, 'beginner', ['Sizes' => '38, 39, 40, 41, 42, 43, 44, 45', 'Membrane' => 'Waterproof', 'Weight' => '540 g per boot']],
            ['boot', 'Trail Running Shoes', 'Ascent', 'Light and breathable for day hikes on dry trails and Kampala hill runs.', 189000, null, false, null, null, 'intermediate', ['Sizes' => '38, 39, 40, 41, 42, 43, 44', 'Drop' => '8 mm']],
            ['jacket', 'Packable Rain Jacket', 'Ascent', 'Fully taped seams, packs into its own pocket. The single best upgrade for Ugandan weather.', 149000, 220000, true, 10000, 50000, 'beginner', ['Sizes' => 'S, M, L, XL, XXL', 'Waterproofing' => '10,000 mm', 'Weight' => '310 g']],
            ['jacket', 'Fleece Mid-layer', 'Ascent', 'Warm, quick-drying fleece for cold mornings at altitude.', 99000, null, false, null, null, 'beginner', ['Sizes' => 'S, M, L, XL']],
            ['jacket', 'Quick-dry Hiking Trousers', 'Ascent', 'Zip-off legs, stretch fabric and pockets that hold a phone without bouncing.', 119000, 160000, false, null, null, 'beginner', ['Sizes' => '28, 30, 32, 34, 36, 38']],
            ['sleep', 'Sleeping Bag 10°C', 'Nightfall', 'Comfortable for most Ugandan campsites. Compresses to the size of a loaf of bread.', 159000, 210000, true, 15000, 50000, 'beginner', ['Comfort' => '10°C', 'Weight' => '1.1 kg']],
            ['sleep', 'Self-inflating Sleeping Mat', 'Nightfall', 'Open the valve and it fills itself. A world better than a foam roll.', 129000, null, true, 10000, 40000, 'beginner', ['Thickness' => '5 cm', 'Weight' => '900 g']],
            ['stove', 'Compact Gas Stove & Pot Set', 'Basecamp', 'Boils a litre in four minutes. Tea at the summit hits different.', 135000, 180000, true, 15000, 50000, 'beginner', ['Fuel' => 'Screw-in gas canister', 'Pot' => '1.1 L']],
            ['lamp', 'Rechargeable Headlamp 400lm', 'Lumen', 'USB-C charging, red night mode and a lock so it does not switch on in your bag.', 69000, 95000, false, null, null, 'beginner', ['Output' => '400 lumens', 'Battery' => 'USB-C rechargeable']],
            ['bottle', 'Insulated Bottle 750ml', 'Basecamp', 'Keeps water cold for 24 hours on the hottest trails.', 59000, null, false, null, null, 'beginner', ['Capacity' => '750 ml']],
            ['compass', 'Trekking Poles (pair)', 'Ridgeline', 'Save your knees on the descent from Sipi\'s third fall.', 115000, 150000, true, 10000, 40000, 'beginner', ['Material' => 'Aluminium', 'Length' => '65–135 cm']],
        ];
        foreach ($products as $i => [$cat, $name, $brand, $summary, $price, $compare, $rent, $rentPrice, $deposit, $level, $specs]) {
            Product::updateOrCreate(['slug' => Str::slug($name)], [
                'category_id' => $cats[$cat]->id,
                'name' => $name, 'brand' => $brand, 'summary' => $summary,
                'description' => '<p>'.$summary.'</p><p>Ordered direct from the factory that supplies the big outdoor brands, so you get the same build quality without the import markup. Pre-order today and it arrives in Kampala in 7–10 days.</p>',
                'price' => $price, 'compare_price' => $compare,
                'availability' => $i % 5 === 0 ? 'in_stock' : 'preorder', 'stock' => $i % 5 === 0 ? 6 : 0,
                'lead_time_days' => 10, 'is_for_sale' => true,
                'is_rentable' => $rent, 'rent_price_per_day' => $rentPrice, 'rent_deposit' => $deposit, 'rent_units' => $rent ? 6 : 0,
                'level' => $level, 'specs' => $specs, 'is_featured' => $i < 8, 'is_active' => true,
            ]);
        }

        // ---------- variants (sizes, colours, capacity) ----------
        $c = fn (array $pairs) => collect($pairs)->map(fn ($hex, $label) => ['label' => $label, 'hex' => $hex])->values()->all();
        $b = fn (array $labels) => collect($labels)->map(fn ($l) => ['label' => (string) $l])->all();
        $variantPlan = [
            'packable-rain-jacket' => [['name' => 'Colour', 'type' => 'color', 'values' => $c(['Forest' => '#2f5a3a', 'Ember' => '#e07a2f', 'Slate' => '#4a5560'])], ['name' => 'Size', 'type' => 'button', 'values' => $b(['S', 'M', 'L', 'XL', 'XXL'])]],
            'mid-hiking-boots-waterproof' => [['name' => 'Colour', 'type' => 'color', 'values' => $c(['Earth' => '#6b4f3a', 'Charcoal' => '#2b2f2e'])], ['name' => 'EU size', 'type' => 'button', 'values' => $b(range(38, 45))]],
            'fleece-mid-layer' => [['name' => 'Colour', 'type' => 'color', 'values' => $c(['Moss' => '#6b8f5e', 'Sand' => '#d8c7a3', 'Night' => '#0e1f17'])], ['name' => 'Size', 'type' => 'button', 'values' => $b(['S', 'M', 'L', 'XL'])]],
            'quick-dry-hiking-trousers' => [['name' => 'Colour', 'type' => 'color', 'values' => $c(['Olive' => '#5a6640', 'Stone' => '#9a9486'])], ['name' => 'Waist', 'type' => 'button', 'values' => $b([28, 30, 32, 34, 36, 38])]],
            'day-pack-25l' => [['name' => 'Colour', 'type' => 'color', 'values' => $c(['Forest' => '#2f5a3a', 'Ember' => '#e07a2f', 'Black' => '#151515'])]],
            'trail-running-shoes' => [['name' => 'EU size', 'type' => 'button', 'values' => $b(range(38, 44))]],
            'sleeping-bag-10c' => [['name' => 'Length', 'type' => 'button', 'values' => $b(['Regular (up to 180 cm)', 'Long (up to 195 cm)'])]],
            '2-person-trekking-tent' => [['name' => 'Capacity', 'type' => 'button', 'values' => $b(['2 person', '3 person'])], ['name' => 'Colour', 'type' => 'color', 'values' => $c(['Forest' => '#2f5a3a', 'Sand' => '#d8c7a3'])]],
        ];
        foreach ($variantPlan as $slug => $options) {
            $p = Product::where('slug', $slug)->first();
            if (! $p || $p->variants()->exists()) {
                continue;
            }
            $specs = $p->specs ?? [];
            unset($specs['Sizes']);
            $p->update(['options' => $options, 'specs' => $specs]);
            $p->syncVariantsFromOptions();
            foreach ($p->variants()->get() as $i => $v) {
                $vals = $v->values;
                $upd = ['sku' => strtoupper(Str::substr($slug, 0, 4)).'-'.strtoupper(Str::slug(implode('-', $vals)))];
                if (in_array($vals['Size'] ?? null, ['XXL']) || ($vals['Capacity'] ?? null) === '3 person' || str_starts_with($vals['Length'] ?? '', 'Long')) {
                    $upd['price'] = $p->price + (($vals['Capacity'] ?? null) === '3 person' ? 110000 : 15000);
                }
                if ($i === 2 && $slug === 'mid-hiking-boots-waterproof') {
                    $upd['availability'] = 'out_of_stock';
                }
                if (($vals['Colour'] ?? null) === 'Forest' && $slug === 'packable-rain-jacket') {
                    $upd['availability'] = 'in_stock';
                    $upd['stock'] = 4;
                }
                $v->update($upd);
            }
        }

        // ---------- destinations ----------
        $dests = collect([
            ['Sipi Falls', 'Eastern · Kapchorwa', '1,775 m', 'Three waterfalls tumbling off the slopes of Mount Elgon, coffee farms and some of the best views in East Africa.'],
            ['Mount Elgon', 'Eastern · Mbale', '4,321 m', 'An ancient volcano with one of the largest calderas on earth. Quiet trails, bamboo forest and moorland.'],
            ['Rwenzori Mountains', 'Western · Kasese', '5,109 m', 'The Mountains of the Moon: glaciers on the equator, giant lobelias and serious expedition trekking.'],
            ['Lake Bunyonyi', 'South-west · Kabale', '1,962 m', 'Terraced hills and 29 islands. Gentle ridge hikes, canoes and the calmest camping in the country.'],
            ['Mabira Forest', 'Central · Mukono', '1,200 m', 'A rainforest an hour from Kampala, perfect for a first day hike, with red-tailed monkeys for company.'],
        ])->map(fn ($d, $i) => Destination::updateOrCreate(['slug' => Str::slug($d[0])], [
            'name' => $d[0], 'region' => $d[1], 'altitude' => $d[2], 'summary' => $d[3],
            'description' => '<p>'.$d[3].'</p><p>We run trips here with local guides and partner clubs. Ask us about private group dates.</p>',
            'is_featured' => $i < 3,
        ]));

        // ---------- clubs & codes ----------
        $clubs = collect([
            ['Kampala Trail Collective', 'Trail Collective organiser', 10],
            ['Weekend Wanderers UG', 'Wanderers organiser', 8],
            ['Hike & Brunch Kampala', 'Hike & Brunch organiser', 7.5],
        ])->map(fn ($c) => Club::updateOrCreate(['slug' => Str::slug($c[0])], [
            'name' => $c[0], 'contact_name' => $c[1], 'phone' => '0700000000', 'commission_rate' => $c[2],
            'description' => 'Sample partner club. Replace with your real partners in the admin panel.', 'is_active' => true,
        ]));
        foreach ($clubs as $i => $club) {
            DiscountCode::updateOrCreate(['code' => strtoupper(Str::before(Str::slug($club->name), '-')).'10'], [
                'club_id' => $club->id, 'type' => 'percent', 'value' => 10, 'applies_to' => 'all', 'is_active' => true,
            ]);
        }
        DiscountCode::updateOrCreate(['code' => 'FIRSTHIKE'], ['type' => 'fixed', 'value' => 20000, 'applies_to' => 'gear', 'min_order' => 150000, 'is_active' => true]);

        // ---------- trips ----------
        $trips = [
            ['Mabira Forest First-Timers Hike', 4, 'day_trip', 'easy', 95000, 1, 9, '12 km', '150 m gain', 'Your first hike, made easy: shaded forest trails, a waterfall stop and lunch back at the lodge.'],
            ['Sipi Falls Three-Waterfall Trek', 0, 'hike', 'moderate', 380000, 2, 16, '18 km', '700 m gain', 'Hike to all three falls, abseil if you dare, and sleep in a camp looking across the plains.'],
            ['Lake Bunyonyi Ridge & Canoe Weekend', 3, 'camping', 'easy', 520000, 3, 23, '22 km', '600 m gain', 'Ridge walks above terraced hills, a dugout canoe crossing and two nights camping by the lake.'],
            ['Mount Elgon Wagagai Summit', 1, 'expedition', 'challenging', 1650000, 4, 37, '56 km', '2,500 m gain', 'Four days through bamboo, heather and moorland to Wagagai peak on the caldera rim.'],
            ['Rwenzori Central Circuit', 2, 'expedition', 'extreme', 4200000, 7, 58, '68 km', '3,600 m gain', 'A week on the Mountains of the Moon. Bogs, glaciers and the experience of a lifetime.'],
            ['Sunrise Hike & Breakfast, Wonder Hill', 4, 'day_trip', 'easy', 65000, 1, 5, '8 km', '250 m gain', 'Up before the city wakes, watching the sun come up over Kampala with coffee in hand.'],
        ];
        foreach ($trips as $i => [$title, $d, $type, $diff, $price, $days, $offset, $dist, $elev, $summary]) {
            $start = today()->addDays($offset)->next('Saturday');
            Trip::updateOrCreate(['slug' => Str::slug($title)], [
                'title' => $title, 'destination_id' => $dests[$d]->id, 'club_id' => $clubs[$i % 3]->id,
                'type' => $type, 'difficulty' => $diff, 'summary' => $summary,
                'description' => '<p>'.$summary.'</p><p>Every trip is led by experienced guides from our partner clubs. We keep groups small, move at a pace that works for the group, and nobody gets left behind.</p>',
                'itinerary' => collect(range(1, $days))->map(fn ($n) => ['day' => $n, 'title' => $n === 1 ? 'Depart Kampala & first trail' : ($n === $days ? 'Summit morning & return' : 'Trail day '.$n), 'details' => $n === 1 ? '6:00 am pick-up from Kisementi. Drive, briefing with the guides, then hit the trail.' : 'Early start, packed lunch on the trail, camp by late afternoon.'])->all(),
                'includes' => "Transport from Kampala\nProfessional guides\nPark and community fees\nMeals on the trail\nCamping gear for multi-day trips",
                'excludes' => "Personal gear (available to hire)\nTips for guides and porters\nTravel insurance",
                'gear_list' => "Day pack (25 L+)\nRain jacket\nHiking boots or shoes with grip\nHeadlamp\n2 L of water\nWarm layer\nSnacks",
                'price' => $price, 'compare_price' => $i === 1 ? 450000 : null,
                'duration_days' => $days, 'start_date' => $start, 'end_date' => $start->copy()->addDays($days - 1),
                'capacity' => $days > 3 ? 10 : 20, 'meeting_point' => 'Kisementi, Kampala',
                'distance' => $dist, 'elevation' => $elev, 'whatsapp_group_link' => 'https://chat.whatsapp.com/REPLACE-'.Str::upper(Str::random(6)),
                'departure_time' => '6:00 am', 'return_time' => $days > 1 ? $start->copy()->addDays($days - 1)->format('l').', about 7:00 pm' : 'About 6:00 pm',
                'meeting_map_link' => 'https://maps.google.com/?q=Kisementi+Kampala',
                'guide_name' => 'Trip leader (replace)', 'guide_phone' => '0700 000 000',
                'min_age' => $diff === 'easy' ? '8+' : ($diff === 'moderate' ? '12+' : '16+'),
                'booking_deadline' => $start->copy()->subDays(2)->setTime(18, 0),
                'requirements' => $diff === 'easy' ? "No experience needed\nAble to walk 3–4 hours with breaks" : "Regular exercise in the weeks before\nNational ID or passport\nYellow fever card for park entry",
                'cancellation_policy' => "Full refund up to 7 days before departure.\n50% refund 3–6 days before.\nNo refund within 48 hours, but you can transfer your seat to a friend.",
                'joining_info' => "Arrive 15 minutes early at the Kisementi parking lot, look for the green Tefxia Outdoors banner.\nBring your ID, water and snacks. Hire gear is collected the evening before.\nEmergency line on the day: the trip leader's phone above.",
                'faqs' => [
                    ['question' => 'Is transport included?', 'answer' => 'Yes, return transport from Kampala is included.'],
                    ['question' => 'What if it rains?', 'answer' => 'We hike in light rain (bring a rain jacket). If conditions are unsafe we reschedule and you keep your seat.'],
                ],
                'videos' => [],
                'is_featured' => $i < 3, 'is_active' => true,
            ]);
        }

        // ---------- extra trips, departures & price tiers ----------
        $dests->push(Destination::updateOrCreate(['slug' => 'mgahinga-virunga'], [
            'name' => 'Mgahinga & the Virungas', 'region' => 'South-west · Kisoro', 'altitude' => '4,127 m',
            'summary' => 'Three volcanoes on the Uganda–Rwanda–Congo border, golden monkeys and mountain gorillas.',
            'description' => '<p>Climb Muhavura or Sabinyo, trek with gorillas in Bwindi next door, and sleep under the volcanoes.</p>',
        ]));
        Trip::updateOrCreate(['slug' => 'bwindi-gorilla-trek'], [
            'title' => 'Bwindi Gorilla Trek', 'destination_id' => $dests->last()->id, 'type' => 'gorilla', 'difficulty' => 'moderate',
            'summary' => 'An hour with a mountain gorilla family in Bwindi Impenetrable Forest. Permits included.',
            'description' => '<p>Gorilla permits sell out fast, so book three months ahead. We handle permits, transport and lodging.</p>',
            'price' => 2900000, 'price_fr' => 3600000, 'price_fnr' => 4600000, 'price_note' => 'UWA gorilla permit included',
            'duration_days' => 3, 'capacity' => 8, 'meeting_point' => 'Kisementi, Kampala', 'departure_time' => '5:30 am',
            'distance' => '6–14 km', 'elevation' => '1,160–2,600 m', 'altitude' => '2,600 m', 'close_days_before' => 7, 'min_age' => '16+',
            'whatsapp_group_link' => 'https://chat.whatsapp.com/REPLACE-GORILLA', 'is_active' => true, 'is_featured' => true,
            'includes' => "Gorilla permit\nTransport from Kampala\n2 nights lodge, full board\nRanger guide",
            'requirements' => "Passport or national ID\nNo cold or flu symptoms on trek day\nModerate fitness",
            'cancellation_policy' => 'Gorilla permits are non-refundable once issued by UWA. Other costs refundable up to 30 days before.',
        ]);
        $tiers = ['mount-elgon-wagagai-summit' => [2400000, 3100000], 'rwenzori-central-circuit' => [7200000, 8100000]];
        foreach ($tiers as $slug => [$fr, $fnr]) {
            Trip::where('slug', $slug)->update(['price_fr' => $fr, 'price_fnr' => $fnr, 'price_note' => 'UWA park fees apply', 'close_days_before' => 7]);
        }
        Trip::query()->each(function (Trip $trip) {
            if ($trip->departures()->exists()) {
                return;
            }
            $first = ($trip->start_date ?? today()->addDays(10))->copy();
            foreach ([0, 28, 56, 84] as $i => $offset) {
                $s = $first->copy()->addDays($offset);
                $trip->departures()->create([
                    'start_date' => $s, 'end_date' => $s->copy()->addDays(max(0, $trip->duration_days - 1)),
                    'status' => 'open', 'note' => $i === 3 && $trip->type === 'expedition' ? 'Full moon summit' : null,
                ]);
            }
            $next = $trip->departures()->orderBy('start_date')->first();
            $trip->update(['start_date' => $next->start_date, 'end_date' => $next->end_date]);
        });

        // ---------- packages ----------
        $packagePlan = [
            'sipi-falls-three-waterfall-trek' => [
                ['Budget camping', 'Tents at the falls, campfire dinners', 'Shared tents at Sipi River Camp', 380000, null, null, null, false, "Transport from Kampala\nGuides & community fees\nTent, mat & meals"],
                ['Standard', 'Guesthouse beds, hot showers', 'Twin rooms at a local guesthouse', 520000, null, null, null, true, "Everything in Budget\nGuesthouse room with hot shower\nCoffee farm tour"],
                ['Lodge comfort', 'Views, comfy beds, private rooms', 'Private room at a lodge overlooking the falls', 750000, null, null, 6, false, "Everything in Standard\nPrivate lodge room\nAbseiling session included"],
            ],
            'lake-bunyonyi-ridge-canoe-weekend' => [
                ['Island camping', 'Pitch up on the island', 'Island campsite', 520000, null, null, null, true, "Transport\nCanoe transfers\nTents & meals"],
                ['Lakeside cottage', 'Beds with a lake view', 'Shared cottage by the water', 780000, null, null, 8, false, "Everything in Island camping\nCottage with beds\nSunset boat ride"],
            ],
            'mount-elgon-wagagai-summit' => [
                ['Self-carry', 'Carry your own pack', 'Mountain camps', 1650000, 2400000, 3100000, null, false, "Park fees\nRanger guide\nCamp meals"],
                ['With porters', 'Porters carry your gear', 'Mountain camps', 2050000, 2800000, 3500000, null, true, "Everything in Self-carry\nPersonal porter\nCamp cook"],
            ],
            'bwindi-gorilla-trek' => [
                ['Budget lodge', 'Simple, clean and close to the trailhead', 'Community lodge', 2900000, 3600000, 4600000, null, true, "Gorilla permit\nTransport\nLodge, full board"],
                ['Luxury lodge', 'Forest-view suites and spa', 'Luxury forest lodge', 4800000, 5500000, 6500000, 4, false, "Gorilla permit\nPrivate 4x4\nLuxury suite, full board\nSpa treatment"],
            ],
        ];
        foreach ($packagePlan as $slug => $packs) {
            $trip = Trip::where('slug', $slug)->first();
            if (! $trip || $trip->packages()->exists()) {
                continue;
            }
            foreach ($packs as $i => [$name, $tag, $stay, $p, $fr, $fnr, $seats, $popular, $inc]) {
                $trip->packages()->create(['name' => $name, 'tagline' => $tag, 'accommodation' => $stay, 'price' => $p, 'price_fr' => $fr, 'price_fnr' => $fnr,
                    'seats_per_departure' => $seats, 'is_popular' => $popular, 'is_active' => true, 'inclusions' => $inc, 'sort' => $i]);
            }
        }

        // ---------- vehicles ----------
        foreach ([
            ['Land Cruiser Expedition 4x4', '4x4', 6, 450000, 'Pop-up roof, Fridge, Charging ports, Long-range tank', 'Built for Karamoja and the rough road up to Sipi.'],
            ['Safari Van', 'safari_van', 8, 350000, 'Pop-up roof, Charging ports, Air conditioning', 'Comfortable for crater-lake weekends and park transfers.'],
            ['Coaster Bus', 'coaster', 28, null, 'Luggage hold, Reclining seats', 'For clubs, schools and corporate groups.'],
        ] as $i => [$name, $type, $seats, $price, $features, $summary]) {
            \App\Models\Vehicle::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'type' => $type, 'seats' => $seats, 'price_per_day' => $price, 'features' => $features,
                'summary' => $summary, 'with_driver' => true, 'is_available' => $i < 2, 'sort' => $i,
            ]);
        }

        // ---------- campsites ----------
        foreach ([
            ['Sipi River Camp', 0, 'Sipi, Kapchorwa', 45000, 'Pitches on a grassy ledge with the main falls in view. Hot showers and a firepit.', 'Hot showers, Firepit, Waterfall view, Security, Meals on request'],
            ['Bunyonyi Island Pitches', 3, 'Lake Bunyonyi', 40000, 'Quiet island camping, reached by canoe. Swim off the jetty at sunrise.', 'Canoe transfer, Swimming, Firepit, Toilets'],
            ['Mabira Forest Glade', 4, 'Mabira, Mukono', 30000, 'Under the canopy, an hour from Kampala. Ideal for your first night outdoors.', 'Toilets, Guided night walk, Firewood, Parking'],
        ] as [$name, $d, $loc, $price, $summary, $amen]) {
            Campsite::updateOrCreate(['slug' => Str::slug($name)], [
                'destination_id' => $dests[$d]->id, 'name' => $name, 'location' => $loc, 'price_per_night' => $price,
                'summary' => $summary, 'description' => '<p>'.$summary.'</p>', 'amenities' => $amen, 'whatsapp_group_link' => 'https://chat.whatsapp.com/REPLACE-CAMP', 'joining_info' => 'Check-in from 2 pm. Call the camp host on arrival.', 'max_guests' => 4, 'pitches' => 12, 'is_active' => true, 'is_featured' => true,
            ]);
        }

        // ---------- journal ----------
        foreach ([
            ['What to wear on your first hike in Uganda', 'Guides', 'Cotton is not your friend. A simple layering system that works from Mabira to Elgon.'],
            ['Rain jacket buying guide: what the numbers mean', 'Gear', 'Waterproof ratings, breathability and why taped seams matter in a Ugandan downpour.'],
            ['Trip report: three waterfalls in one day at Sipi', 'Trip reports', 'Mud, laughter and a 100 m waterfall. How 18 first-timers conquered Sipi.'],
        ] as $i => [$title, $cat, $excerpt]) {
            Post::updateOrCreate(['slug' => Str::slug($title)], [
                'title' => $title, 'category' => $cat, 'excerpt' => $excerpt, 'author' => 'Tefxia Outdoors team',
                'body' => '<p>'.$excerpt.'</p><h2>The short version</h2><p>Start with a rain jacket, shoes with real grip and a small day pack. Everything else can be hired until you know you love it.</p><blockquote>The best gear is the gear that gets you out there.</blockquote><p>Questions? Message us on WhatsApp and we will help you put a kit together for your budget.</p>',
                'published_at' => now()->subDays(($i + 1) * 9), 'is_published' => true,
            ]);
        }

        // ---------- testimonials (samples, replace with real ones) ----------
        if (Testimonial::count() === 0) {
            foreach ([
                ['Sample customer', 'First hike, Mabira', 'I showed up with the right shoes and a rain jacket for once. The hire tent was spotless.'],
                ['Sample club organiser', 'Club partner', 'Half my members used to hike in sneakers. Now they order with our code and I earn on every order.'],
                ['Sample trekker', 'Sipi Falls weekend', 'Paid by MoMo, got the WhatsApp group link by SMS in seconds. Everything just worked.'],
            ] as [$n, $r, $q]) {
                Testimonial::create(['name' => $n, 'role' => $r, 'quote' => $q, 'rating' => 5, 'is_active' => true]);
            }
        }

        // ---------- FAQ ----------
        if (Faq::count() === 0) {
            foreach ([
                ['Ordering', 'How does pre-order work?', 'You order and pay, we order from the factory right away. Most gear lands in Kampala within 7–10 days, and we SMS you at every step.'],
                ['Ordering', 'Can I order on WhatsApp or Instagram?', 'Yes. Every product has an "Order on WhatsApp" button, or DM us on Instagram. We will send you a payment link or Mobile Money details.'],
                ['Ordering', 'How do I pay?', 'MTN Mobile Money, Airtel Money or card. You can pay online at checkout or send Mobile Money directly and share the confirmation.'],
                ['Gear hire', 'How does the hire deposit work?', 'You pay a refundable deposit with your hire. It comes back the same day you return the gear in good condition.'],
                ['Trips', 'When do I get the trip WhatsApp group link?', 'Immediately after payment. It is sent by SMS and shown on your order page and dashboard.'],
                ['Trips', 'I have never hiked before. Can I join?', 'Absolutely. Look for "Easy" trips. Guides set the pace and nobody is left behind.'],
                ['Clubs', 'How do club codes and commission work?', 'Partner clubs get a code that gives members a discount. The organiser earns a commission on every order placed with that code.'],
            ] as $i => [$g, $q, $a]) {
                Faq::create(['group' => $g, 'question' => $q, 'answer' => $a, 'sort' => $i]);
            }
        }

        // ---------- pages ----------
        Page::firstOrCreate(['slug' => 'about'], ['title' => 'About', 'in_footer' => false, 'body' => '<p>Tefxia Outdoors started on a muddy trail at Sipi, watching half our group slide downhill in sneakers.</p><p>Most people in Kampala get into hiking through a friend, and nobody tells them what to bring. The gear that is available is either too expensive, re-sold at two or three times its real price, or simply not right for our weather.</p><h2>So we fixed the supply chain</h2><p>We buy direct from the factories that make gear for the big outdoor brands, pre-order only what our customers need, and pass the savings on. Your rain jacket, tent or boots arrive in 7–10 days for a fraction of the usual price.</p><h2>And we partner with the clubs</h2><p>Uganda already has brilliant hiking clubs. Instead of competing, we gear them up: discount codes for members, commission for organisers, and kit for trip leaders.</p>']);
        Page::firstOrCreate(['slug' => 'terms'], ['title' => 'Terms & conditions', 'body' => '<p>Edit your terms in the admin panel under Pages.</p>']);
        Page::firstOrCreate(['slug' => 'hire-policy'], ['title' => 'Hire policy', 'body' => '<p>Edit your gear hire policy in the admin panel under Pages.</p>']);
        Page::firstOrCreate(['slug' => 'cancellation-policy'], ['title' => 'Cancellation policy', 'body' => '<p>Full refund up to 7 days before departure. 50% refund 3–6 days before. No refund within 48 hours, but you can transfer your seat. Park and gorilla permits follow UWA rules. Edit this page in the admin panel.</p>']);
        Page::firstOrCreate(['slug' => 'privacy'], ['title' => 'Privacy policy', 'body' => '<p>Edit your privacy policy in the admin panel under Pages.</p>']);

        if (TeamMember::count() === 0) {
            TeamMember::create(['name' => 'Founder', 'role' => 'Sourcing & partnerships', 'bio' => 'Replace with your team in the admin panel.', 'sort' => 1]);
            TeamMember::create(['name' => 'Co-founder', 'role' => 'Trips & community', 'bio' => 'Replace with your team in the admin panel.', 'sort' => 2]);
        }
$this->call(PhotoSeeder::class);
    }
}
