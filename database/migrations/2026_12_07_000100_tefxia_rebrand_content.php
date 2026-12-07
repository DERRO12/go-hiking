<?php

use App\Models\Destination;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Trip;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Data migration: rebrand Go Hiking -> Tefxia Outdoors and add the safari/TFX content from the new design.
 * Runs on `php artisan migrate`, so a server deploy picks it up. It only replaces values that are still
 * the old defaults, so anything the admin already customised is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings') || ! Schema::hasTable('trips')) {
            return;
        }

        // ---------- brand settings ----------
        $swap = [
            'site_name' => [['Go Hiking', null, ''], 'Tefxia Outdoors'],
            'tagline' => [['First hike. Right gear. Fair price.', null, ''], 'Gear up. Get out. Explore.'],
            'momo_account_name' => [['Go Hiking Ltd'], 'Tefxia Outdoors Ltd'],
            'contact_email' => [['hello@gohiking.ug'], 'hello@tefxia.com'],
            'egosms_sender_id' => [['GoHiking'], 'Tefxia'],
        ];
        foreach ($swap as $key => [$olds, $new]) {
            $current = DB::table('settings')->where('key', $key)->value('value');
            if (in_array($current, $olds, true) || ($current === null && in_array(null, $olds, true))) {
                Setting::put($key, $new);
            }
        }

        // ---------- hero slides: Tefxia copy (only slides still showing the old default headline) ----------
        if (Schema::hasTable('hero_slides')) {
            $slides = [
                'Your first hike, [done right].' => ['Tefxia Outdoors · Uganda', 'Your next adventure [starts here].', 'Quality outdoor gear, camping experiences and safari journeys.', 'Explore the store', '/shop', 'Plan a safari', '/safaris'],
                'Three waterfalls. [One weekend.]' => ['Tefxia Adventure · Sipi Falls', 'Engineered for the wild. [Built for the journey.]', 'Field-tested outdoor gear, camping options and bespoke hikes across Uganda.', 'Plan a hike', '/hikes', 'Book a safari', '/safaris'],
                'Paddle, hike, [repeat].' => ['Tefxia Adventure · Lake Bunyonyi', "Discover Uganda's [highlands].", 'Ridge walks above 29 islands and a dugout-canoe crossing to your campsite.', 'See the weekend', '/trips/lake-bunyonyi-ridge-canoe-weekend', 'All hikes', '/hikes'],
                'An hour with the [gorillas].' => ['Tefxia Safaris · Bwindi', 'Uganda [safaris].', 'Bespoke safari planning and wildlife expeditions: Murchison Falls, Queen Elizabeth and the mountain gorillas.', 'Explore safaris', '/safaris', 'Ask us', '/inquire?type=gorilla'],
                'Pre-order today. [On the trail next week.]' => ['Tefxia Gear · Equipment & apparel', 'Gear up. Get out. [Explore.]', 'The TFX range: daypacks, flasks, tents and trek shirts made for Ugandan trails, delivered in 7–10 days.', 'Shop gear', '/shop', 'Hire instead', '/hire'],
            ];
            foreach ($slides as $old => [$eyebrow, $title, $text, $l1, $h1, $l2, $h2]) {
                DB::table('hero_slides')->where('title', $old)->update([
                    'eyebrow' => $eyebrow, 'title' => $title, 'text' => $text,
                    'cta1_label' => $l1, 'cta1_link' => $h1, 'cta2_label' => $l2, 'cta2_link' => $h2, 'updated_at' => now(),
                ]);
            }
        }

        // ---------- gear brands -> Tefxia ----------
        DB::table('products')->whereIn('brand', ['Trailhead', 'Ridgeline', 'Ascent', 'Nightfall', 'Basecamp', 'Lumen'])->update(['brand' => 'Tefxia Gear']);

        // ---------- TFX signature range (from the brand sheet) ----------
        $cats = DB::table('categories')->pluck('id', 'icon');
        $photo = fn ($k) => file_exists(public_path("images/photos/$k.jpg")) ? "/images/photos/$k.jpg" : null;
        $tfx = [
            ['The TFX Expedition Daypack', 'backpack', 165000, 210000, 'Our signature 28 L daypack in sand canvas: padded laptop sleeve, rain cover, hip belt and loops for poles.', 'gear_backpack'],
            ['The TFX Insulated Flask', 'bottle', 75000, null, 'Double-wall steel flask in forest green. Cold water for 24 hours on the trail, hot tea for 12 at camp.', 'gear_bottle'],
            ['The TFX Heritage Cap', 'jacket', 45000, null, 'Brushed-cotton cap with the Tefxia compass mark. Shades your eyes from Sipi to Murchison.', 'gear_jacket'],
            ['The TFX Dome Tent', 'tent', 420000, 520000, 'Two-person dome in forest green with orange guylines. Pitches in five minutes, sheds a Ugandan downpour.', 'gear_tent'],
            ['The TFX Overland Duffel Bag', 'backpack', 230000, null, '70 L waterproof duffel for safaris and porters: grab handles, backpack straps, and it fits on any 4x4 roof rack.', 'gear_tarp'],
            ['The TFX Trek Shirt', 'jacket', 95000, null, 'Quick-dry sand trek shirt with roll-up sleeves, UPF 40 and two chest pockets.', 'gear_jacket'],
        ];
        foreach ($tfx as $i => [$name, $icon, $price, $was, $summary, $img]) {
            $slug = Str::slug($name);
            if (DB::table('products')->where('slug', $slug)->exists()) {
                continue;
            }
            DB::table('products')->insert([
                'category_id' => $cats[$icon] ?? null, 'name' => $name, 'slug' => $slug, 'brand' => 'Tefxia Gear', 'summary' => $summary,
                'description' => '<p>'.$summary.'</p><p>Part of the TFX signature range by Tefxia Outdoors: field-tested in Uganda, built for the journey.</p>',
                'price' => $price, 'compare_price' => $was, 'availability' => 'preorder', 'stock' => 0, 'lead_time_days' => 10,
                'is_for_sale' => true, 'is_rentable' => false, 'rent_units' => 0, 'level' => 'beginner', 'condition' => 'new',
                'image' => $photo($img), 'is_featured' => true, 'is_active' => true, 'created_at' => now()->addSeconds($i), 'updated_at' => now(),
            ]);
        }

        // ---------- safari destinations & trips ----------
        $dest = function ($slug, $name, $region, $alt, $summary, $img) use ($photo) {
            $d = Destination::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'region' => $region, 'altitude' => $alt, 'summary' => $summary,
                'description' => '<p>'.$summary.'</p>', 'is_featured' => true,
            ]);
            if (! $d->image && $photo($img)) {
                $d->update(['image' => $photo($img)]);
            }

            return $d;
        };
        $murchison = $dest('murchison-falls', 'Murchison Falls', 'North-west · Masindi', '621 m', "Uganda's largest park, where the whole Nile forces itself through a 7 m gorge. Giraffes, elephants, lions and hippos.", 'dest_murchison');
        $qenp = $dest('queen-elizabeth', 'Queen Elizabeth', 'South-west · Kasese', '910 m', 'Savanna, crater lakes and the tree-climbing lions of Ishasha, with boat trips on the Kazinga Channel.', 'dest_qenp');

        $safaris = [
            ['Murchison Falls Big Five Safari', $murchison, 1450000, 1900000, 2600000, 3, 'Game drives on the Buligi plains, a launch trip to the foot of the falls and a hike to the top of the gorge.', 'trip_murchison'],
            ['Queen Elizabeth & Tree-Climbing Lions', $qenp, 1650000, 2100000, 2850000, 3, 'Kazinga Channel boat safari, Ishasha tree-climbing lions and the crater lakes drive.', 'trip_qenp'],
        ];
        foreach ($safaris as $i => [$title, $d, $p, $fr, $fnr, $days, $summary, $img]) {
            $slug = Str::slug($title);
            if (Trip::where('slug', $slug)->exists()) {
                continue;
            }
            $start = today()->addDays(18 + $i * 7)->next('Friday');
            $trip = Trip::create([
                'title' => $title, 'slug' => $slug, 'destination_id' => $d->id, 'type' => 'safari', 'difficulty' => 'easy',
                'summary' => $summary, 'description' => '<p>'.$summary.'</p><p>Pop-up-roof 4x4 with a Ugandan driver-guide, park fees, lodges and meals included. Binoculars and a Tefxia daypack are yours to use on the trip.</p>',
                'price' => $p, 'price_fr' => $fr, 'price_fnr' => $fnr, 'price_note' => 'UWA park fees included',
                'duration_days' => $days, 'start_date' => $start, 'end_date' => $start->copy()->addDays($days - 1), 'capacity' => 6,
                'meeting_point' => 'Kampala hotel pick-up', 'departure_time' => '6:30 am', 'close_days_before' => 3, 'min_age' => '6+',
                'includes' => "4x4 safari vehicle & driver-guide\nPark entry fees\nLodges, full board\nBoat safari", 'excludes' => "Flights\nDrinks & tips",
                'gear_list' => "Binoculars (we can lend)\nNeutral-coloured clothes\nRain jacket\nSun hat",
                'whatsapp_group_link' => 'https://chat.whatsapp.com/REPLACE-SAFARI', 'image' => $photo($img), 'is_featured' => true, 'is_active' => true,
                'itinerary' => [['day' => 1, 'title' => 'Kampala to the park', 'details' => 'Early pick-up, drive with a stop on the way, afternoon game drive.'], ['day' => 2, 'title' => 'Game drive & boat safari', 'details' => 'Dawn game drive, lunch at the lodge, afternoon boat trip.'], ['day' => 3, 'title' => 'Morning drive & return', 'details' => 'One last drive, then back to Kampala by evening.']],
            ]);
            if (Schema::hasTable('departures')) {
                foreach ([0, 21, 42] as $o) {
                    $s = $start->copy()->addDays($o);
                    $trip->departures()->create(['start_date' => $s, 'end_date' => $s->copy()->addDays($days - 1), 'status' => 'open']);
                }
            }
        }

        // ---------- About page story ----------
        $about = Page::where('slug', 'about')->first();
        if ($about && str_contains((string) $about->body, 'Go Hiking')) {
            $about->update(['body' => str_replace('Go Hiking', 'Tefxia Outdoors', $about->body)]);
        }
        DB::table('trips')->where('joining_info', 'like', '%Go Hiking%')->update(['joining_info' => DB::raw("REPLACE(joining_info, 'Go Hiking', 'Tefxia Outdoors')")]);
        DB::table('posts')->where('author', 'Go Hiking team')->update(['author' => 'Tefxia Outdoors team']);

        \Illuminate\Support\Facades\Cache::forget('settings.all');
    }

    public function down(): void
    {
        // content migration: nothing to roll back automatically
    }
};
