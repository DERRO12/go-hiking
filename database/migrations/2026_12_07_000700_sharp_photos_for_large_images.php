<?php

use App\Content\PageContent;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data migration: several mockup crops are tiny (150–400px wide) and looked blurry when stretched
 * over headers, slides and cards. Swap them for sharp full-size photos. Only rows still showing the
 * exact old crop are changed, so anything the admin uploaded stays as it is. Branded TFX product
 * shots, the logo, and the highlands banner stay.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }
        $b = fn ($n) => "/images/brand/$n.jpg";
        $p = fn ($n) => "/images/photos/$n.jpg";

        $swap = function (string $table, array $map) use ($b, $p) {
            if (! Schema::hasTable($table)) {
                return;
            }
            foreach ($map as $slug => [$old, $new]) {
                DB::table($table)->where('slug', $slug)->where('image', $b($old))->update(['image' => $p($new), 'updated_at' => now()]);
            }
        };

        // page & section images
        foreach ([
            'page_shop.image' => ['hero-tent-sunset', 'page_shop'],
            'page_hire.image' => ['merch-trio', 'page_hire'],
            'page_trips.image' => ['hero-hikers-sipi', 'page_trips'],
            'page_safaris.image' => ['tile-safari', 'dest_murchison'],
            'page_hikes.image' => ['hero-hikers-sipi', 'gear_compass'],
            'home_safaris.feature_image' => ['safari-lions', 'dest_qenp'],
            'home_hikes.image' => ['hikes-forest', 'post_wear'],
        ] as $path => [$old, $new]) {
            [$sec, $field] = explode('.', $path);
            $key = PageContent::key($sec, $field);
            if (DB::table('settings')->where('key', $key)->value('value') === $b($old)) {
                Setting::put($key, $p($new));
            }
        }

        // home tiles (stored as JSON)
        $tilesKey = PageContent::key('home_tiles', 'tiles');
        $tiles = DB::table('settings')->where('key', $tilesKey)->value('value');
        if ($tiles) {
            $new = strtr($tiles, [
                '\/images\/brand\/tile-gear.jpg' => '\/images\/photos\/gear_tarp.jpg',
                '\/images\/brand\/tile-adventure.jpg' => '\/images\/photos\/trip_bunyonyi.jpg',
                '\/images\/brand\/tile-safari.jpg' => '\/images\/photos\/dest_murchison.jpg',
                '/images/brand/tile-gear.jpg' => '/images/photos/gear_tarp.jpg',
                '/images/brand/tile-adventure.jpg' => '/images/photos/trip_bunyonyi.jpg',
                '/images/brand/tile-safari.jpg' => '/images/photos/dest_murchison.jpg',
            ]);
            if ($new !== $tiles) {
                Setting::put($tilesKey, $new);
            }
        }

        // hero slides
        if (Schema::hasTable('hero_slides')) {
            DB::table('hero_slides')->where('image', $b('hero-tent-sunset'))->update(['image' => $p('hero')]);
            DB::table('hero_slides')->where('image', $b('hero-hikers-sipi'))->update(['image' => $p('page_gallery')]);
        }

        $swap('trips', [
            'mabira-forest-first-timers-hike' => ['hikers-trail', 'dest_mabira'],
            'sipi-falls-three-waterfall-trek' => ['hero-hikers-sipi', 'trip_sipi'],
            'lake-bunyonyi-ridge-canoe-weekend' => ['tile-adventure', 'trip_bunyonyi'],
            'rwenzori-central-circuit' => ['hikes-forest', 'trip_rwenzori'],
            'murchison-falls-big-five-safari' => ['tile-safari', 'dest_murchison'],
            'queen-elizabeth-tree-climbing-lions' => ['safari-lions', 'dest_qenp'],
        ]);
        $swap('campsites', [
            'sipi-river-camp' => ['tent-field', 'camp_sipi'],
            'bunyonyi-island-pitches' => ['tile-adventure', 'camp_bunyonyi'],
            'mabira-forest-glade' => ['hero-tent-sunset', 'camp_mabira'],
        ]);
        $swap('posts', [
            'what-to-wear-on-your-first-hike-in-uganda' => ['lifestyle-pack', 'post_wear'],
            'rain-jacket-buying-guide-what-the-numbers-mean' => ['hikes-forest', 'post_rain'],
            'trip-report-three-waterfalls-in-one-day-at-sipi' => ['hero-hikers-sipi', 'post_sipi'],
        ]);
        $swap('destinations', [
            'sipi-falls' => ['hero-hikers-sipi', 'dest_sipi'],
            'mabira-forest' => ['hikes-forest', 'dest_mabira'],
            'murchison-falls' => ['tile-safari', 'dest_murchison'],
            'queen-elizabeth' => ['safari-queen-elizabeth', 'dest_qenp'],
        ]);
        $swap('products', [
            '4-person-family-camping-tent' => ['tent-field', 'gear_tent'],
            'trekking-pack-50l' => ['tile-gear', 'gear_backpack'],
        ]);

        // product galleries: drop the tiny crops
        if (Schema::hasTable('products')) {
            $tiny = array_map($b, ['tent-field', 'lifestyle-pack', 'hero-tent-sunset']);
            foreach (DB::table('products')->where('gallery', 'like', '%brand%')->get() as $row) {
                $g = json_decode((string) $row->gallery, true) ?: [];
                $keep = array_values(array_diff($g, $tiny));
                if ($keep !== $g) {
                    DB::table('products')->where('id', $row->id)->update(['gallery' => $keep ? json_encode($keep) : null]);
                }
            }
        }

        // gallery: remove the tiny crops (they looked blurry full screen)
        if (Schema::hasTable('gallery_items')) {
            DB::table('gallery_items')->whereIn('image', array_map($b, ['hero-tent-sunset', 'safari-lions', 'tile-safari', 'tile-adventure', 'hikes-forest']))->delete();
        }

        \Illuminate\Support\Facades\Cache::forget('settings.all');
    }

    public function down(): void
    {
    }
};
