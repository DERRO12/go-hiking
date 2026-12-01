<?php

namespace Database\Seeders;

use App\Content\PageContent;
use App\Models\Campsite;
use App\Models\Destination;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Trip;
use Illuminate\Database\Seeder;

/**
 * Real photographs (Wikimedia Commons, free licences) for every page until the owner uploads their own.
 * Only fills empty image fields, so photos the admin uploads are never replaced.
 */
class PhotoSeeder extends Seeder
{
    public function run(): void
    {
        $photos = require __DIR__.'/data/photos.php';
        // Prefer the downloaded copy in public/ (no dependency on Wikimedia); fall back to the remote URL.
        $local = fn (string $k) => isset($photos[$k]['local']) && file_exists(public_path(ltrim($photos[$k]['local'], '/'))) ? $photos[$k]['local'] : null;
        $u = fn (string $k) => $local($k) ?? ($photos[$k]['url'] ?? null);
        $big = fn (string $k) => $local($k) ?? str_replace('/1280px-', '/1920px-', $photos[$k]['url'] ?? '');

        $this->swapRemoteForLocal($photos);

        if ($local('video_hero')) {
            $this->content('home_hero', 'bg_video', $local('video_hero'));
        }

        // Hero: real photo by default; the 3D scene stays available as an option in Page content.
        $this->content('home_hero', 'bg_mode', 'slider');
        $this->content('home_hero', 'bg_image', $big('hero'));
        $this->content('home_hero', 'overlay', 'medium');
        Setting::where('key', 'default_photo')->exists() || Setting::put('default_photo', $u('default'));
        Setting::where('key', 'effects_3d')->exists() || Setting::put('effects_3d', '0');

        // Auto-scrolling hero slides (real photos; the first can play the real Murchison Falls video)
        if (\App\Models\HeroSlide::count() === 0) {
            $slides = [
                ['Outdoor gear & trips · Kampala', 'Your first hike, [done right].', "Quality camping and hiking gear at fair prices, weekend hire kits, and guided trips with Uganda's friendliest hiking clubs.", 'hero', 'Shop the gear', '/shop', 'Find a hike', '/trips', 'left'],
                ['Sipi Falls · Kapchorwa', 'Three waterfalls. [One weekend.]', 'Hike behind the falls, sleep by the river and wake up to coffee grown on the slopes of Mount Elgon.', 'trip_sipi', 'Book Sipi Falls', '/trips/sipi-falls-three-waterfall-trek', 'All trips', '/trips', 'left'],
                ['Lake Bunyonyi · Kabale', 'Paddle, hike, [repeat].', 'Ridge walks above 29 islands and a dugout-canoe crossing to your campsite.', 'dest_bunyonyi', 'See the weekend', '/trips/lake-bunyonyi-ridge-canoe-weekend', 'Campsites', '/campsites', 'center'],
                ['Bwindi Impenetrable Forest', 'An hour with the [gorillas].', 'Permits, transport and lodges sorted. Gorilla permits sell out fast, so book three months ahead.', 'trip_gorilla', 'Gorilla trek packages', '/trips/bwindi-gorilla-trek', 'Ask us', '/inquire?type=gorilla', 'left'],
                ['Gear room', 'Pre-order today. [On the trail next week.]', 'Rain shells, tents and boots ordered direct from the factory, so you pay a fair price. Most orders arrive in 7–10 days.', 'gear_tent', 'Shop gear', '/shop', 'Hire instead', '/hire', 'left'],
            ];
            foreach ($slides as $i => [$eyebrow, $title, $text, $photo, $l1, $h1, $l2, $h2, $align]) {
                \App\Models\HeroSlide::create([
                    'eyebrow' => $eyebrow, 'title' => $title, 'text' => $text,
                    'image' => $photo === 'hero' ? $big('hero') : $u($photo),
                    'video' => $i === 0 && $local('video_hero') ? $local('video_hero') : null,
                    'cta1_label' => $l1, 'cta1_link' => $h1, 'cta2_label' => $l2, 'cta2_link' => $h2,
                    'align' => $align, 'seconds' => $i === 0 ? 9 : 7, 'sort' => $i, 'is_active' => true,
                ]);
            }
        }
        // later runs: switch slide images to downloaded local copies when available
        foreach (\App\Models\HeroSlide::all() as $s) {
            foreach ($photos as $k => $p) {
                if ($s->image && in_array($s->image, [$p['url'], str_replace('/1280px-', '/1920px-', $p['url'])], true) && $local($k)) {
                    $s->update(['image' => $local($k)]);
                }
            }
            if ($s->sort === 0 && ! $s->video && $local('video_hero')) {
                $s->update(['video' => $local('video_hero')]);
            }
        }

        foreach (['shop', 'hire', 'trips', 'calendar', 'campsites', 'destinations', 'journal', 'clubs', 'about', 'contact', 'faq', 'gallery', 'inquire', 'vehicles'] as $p) {
            $this->content('page_'.$p, 'image', $u('page_'.$p));
        }

        $fill = function ($model, string $key) use ($u) {
            if ($model && ! $model->image && $u($key)) {
                $model->update(['image' => $u($key)]);
            }
        };

        foreach (['sipi-falls' => 'dest_sipi', 'mount-elgon' => 'dest_elgon', 'rwenzori-mountains' => 'dest_rwenzori', 'lake-bunyonyi' => 'dest_bunyonyi', 'mabira-forest' => 'dest_mabira', 'mgahinga-virunga' => 'dest_virunga'] as $slug => $k) {
            $fill(Destination::where('slug', $slug)->first(), $k);
        }
        foreach (['mabira-forest-first-timers-hike' => 'trip_mabira', 'sipi-falls-three-waterfall-trek' => 'trip_sipi', 'lake-bunyonyi-ridge-canoe-weekend' => 'trip_bunyonyi', 'mount-elgon-wagagai-summit' => 'trip_elgon', 'rwenzori-central-circuit' => 'trip_rwenzori', 'sunrise-hike-breakfast-wonder-hill' => 'trip_sunrise', 'bwindi-gorilla-trek' => 'trip_gorilla'] as $slug => $k) {
            $fill(Trip::where('slug', $slug)->first(), $k);
        }
        foreach (['sipi-river-camp' => 'camp_sipi', 'bunyonyi-island-pitches' => 'camp_bunyonyi', 'mabira-forest-glade' => 'camp_mabira'] as $slug => $k) {
            $fill(Campsite::where('slug', $slug)->first(), $k);
        }
        foreach (['what-to-wear-on-your-first-hike-in-uganda' => 'post_wear', 'rain-jacket-buying-guide-what-the-numbers-mean' => 'post_rain', 'trip-report-three-waterfalls-in-one-day-at-sipi' => 'post_sipi'] as $slug => $k) {
            $fill(Post::where('slug', $slug)->first(), $k);
        }
        // Gear: a real outdoor photo per category until product shots are uploaded
        foreach (Product::with('category')->whereNull('image')->get() as $p) {
            $key = $p->slug === 'ultralight-tarp-3x3' ? 'gear_tarp' : 'gear_'.($p->category->icon ?? 'tent');
            $fill($p, $key);
        }
        if (GalleryItem::count() === 0) {
            foreach (['gal_1', 'gal_2', 'gal_3', 'gal_4', 'gal_5', 'gal_6', 'gal_7', 'gal_8', 'trip_sipi', 'dest_bunyonyi'] as $i => $k) {
                if ($u($k)) {
                    GalleryItem::create(['image' => $u($k), 'title' => pathinfo($photos[$k]['title'], PATHINFO_FILENAME), 'sort' => $i]);
                }
            }
        }

        // Attribution page (required by the Creative Commons licences)
        $rows = collect($photos)->unique('url')->map(fn ($p) => '<li><a href="'.e($p['page']).'" target="_blank" rel="noopener">'.e(pathinfo($p['title'], PATHINFO_FILENAME)).'</a> by '.e($p['author']).', '.($p['license_url'] ? '<a href="'.e($p['license_url']).'" target="_blank" rel="noopener">'.e($p['license']).'</a>' : e($p['license'])).'</li>')->implode('');
        Page::updateOrCreate(['slug' => 'photo-credits'], [
            'title' => 'Photo credits',
            'in_footer' => true,
            'body' => '<p>Until we upload our own trip photos, this site uses real photographs shared on Wikimedia Commons under free licences. Thank you to the photographers:</p><ul>'.$rows.'</ul><p>Images were resized for the web. Licence terms: see each link.</p>',
        ]);
    }

    /** Replace any stored Wikimedia URL with its downloaded local copy, everywhere it was used. */
    private function swapRemoteForLocal(array $photos): void
    {
        $map = [];
        foreach ($photos as $p) {
            if (! empty($p['local']) && file_exists(public_path(ltrim($p['local'], '/')))) {
                $map[$p['url']] = $p['local'];
                $map[str_replace('/1280px-', '/1920px-', $p['url'])] = $p['local'];
            }
        }
        if (! $map) {
            return;
        }
        $tables = ['products' => 'image', 'trips' => 'image', 'campsites' => 'image', 'destinations' => 'image', 'posts' => 'image', 'gallery_items' => 'image', 'vehicles' => 'image'];
        foreach ($tables as $table => $col) {
            foreach ($map as $remote => $loc) {
                \DB::table($table)->where($col, $remote)->update([$col => $loc]);
            }
        }
        foreach (Setting::where('value', 'like', 'https://upload.wikimedia.org/%')->get() as $s) {
            if (isset($map[$s->value])) {
                Setting::put($s->key, $map[$s->value]);
            }
        }
    }

    private function content(string $section, string $field, ?string $value): void
    {
        $key = PageContent::key($section, $field);
        if ($value !== null && ! Setting::where('key', $key)->whereNotNull('value')->where('value', '!=', '')->exists()
            || ($section === 'home_hero' && $field === 'bg_mode')) {
            Setting::put($key, $value);
        }
    }
}
