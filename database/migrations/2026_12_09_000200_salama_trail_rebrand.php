<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Data migration: the brand becomes Salama Trail ("Beyond Paths. Into Possibilities.").
 * New logo, favicon, gear categories with photos and the branded product photos from the
 * director's artwork. Only replaces our own earlier defaults, never an image or text the
 * admin changed. Payment account names, email and SMS sender ID are left as they are.
 */
return new class extends Migration
{
    private const KEEP_SETTINGS = ['contact_email', 'momo_account_name', 'egosms_sender_id', 'airtel_account_name'];

    private function rename(?string $v): ?string
    {
        if ($v === null || (! str_contains($v, 'Tefxia') && ! str_contains($v, 'TFX'))) {
            return $v;
        }

        return strtr($v, [
            'Tefxia Outdoors' => 'Salama Trail',
            'Tefxia Safaris' => 'Salama Trail Safaris',
            'Tefxia Adventure' => 'Salama Trail Adventures',
            'Tefxia compass mark' => 'Salama Trail badge',
            'Tefxia' => 'Salama Trail',
            'The TFX ' => 'The Salama Trail ',
            'TFX' => 'Salama Trail',
        ]);
    }

    private function ours($v): bool
    {
        return $v === null || $v === '' || str_starts_with((string) $v, '/images/photos/') || str_starts_with((string) $v, '/images/brand/') || str_contains((string) $v, 'wikimedia.org');
    }

    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }
        $set = fn ($k, $v) => DB::table('settings')->updateOrInsert(['key' => $k], ['value' => $v, 'updated_at' => now()]);
        $get = fn ($k) => DB::table('settings')->where('key', $k)->value('value');

        // 1. Brand name in all text the site shows
        foreach (DB::table('settings')->where(fn ($q) => $q->where('value', 'like', '%Tefxia%')->orWhere('value', 'like', '%TFX%'))->get() as $s) {
            if (! in_array($s->key, self::KEEP_SETTINGS, true)) {
                DB::table('settings')->where('key', $s->key)->update(['value' => $this->rename($s->value)]);
            }
        }
        foreach (['posts', 'trips', 'campsites', 'destinations', 'products', 'hero_slides', 'pages', 'faqs', 'testimonials', 'gallery_items', 'categories'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            $cols = array_diff(Schema::getColumnListing($table), ['id', 'slug', 'image', 'gallery', 'created_at', 'updated_at']);
            foreach ($cols as $col) {
                $rows = DB::table($table)->where(fn ($q) => $q->where($col, 'like', '%Tefxia%')->orWhere($col, 'like', '%TFX%'))->get(['id', $col]);
                foreach ($rows as $r) {
                    DB::table($table)->where('id', $r->id)->update([$col => $this->rename($r->$col)]);
                }
            }
        }

        // 2. Name, tagline, logo, favicon, fonts
        if (in_array($get('site_name'), [null, '', 'Tefxia Outdoors', 'Salama Trail'], true)) {
            $set('site_name', 'Salama Trail');
        }
        if (in_array($get('tagline'), [null, '', 'Gear up. Get out. Explore.', 'First hike. Right gear. Fair price.'], true)) {
            $set('tagline', 'Beyond Paths. Into Possibilities.');
        }
        if ($this->ours($get('logo'))) {
            $set('logo', '/images/salama/logo-compact-dark-bg.png');
        }
        if ($this->ours($get('logo_light_bg'))) {
            $set('logo_light_bg', '/images/salama/logo-compact-light-bg.png');
        }
        if ($this->ours($get('favicon'))) {
            $set('favicon', '/images/salama/emblem-192.png');
        }
        if (in_array((string) $get('logo_height'), ['', '36', '46'], true)) {
            $set('logo_height', '54');
        }
        if (in_array((string) $get('font_preset'), ['', 'custom', 'tefxia'], true) && ! $get('font_heading')) {
            $set('font_preset', 'salama');
        }
        $set('c.home_gear.show_categories', '1');

        // 3. Gear categories, as on the artwork
        if (Schema::hasTable('categories')) {
            $cats = [
                // old slug => [name, slug, icon, image, slogan, sort]
                'backpacks' => ['Backpacks & bags', 'backpacks', 'backpack', 'p-backpack', 'Carry more. Explore further.', 1],
                'footwear' => ['Hiking boots & footwear', 'footwear', 'boot', 'p-boots', 'Step confidently.', 2],
                'clothing-rain' => ['Outdoor apparel', 'clothing-rain', 'jacket', 'p-jackets', 'Be ready. All weather.', 3],
                'tents-shelter' => ['Camping gear', 'tents-shelter', 'tent', 'p-tent', 'Camp comfortably.', 4],
                'sleeping' => ['Sleeping gear', 'sleeping', 'sleep', 'p-sleeping-bag', 'Rest well. Go further.', 5],
                'trekking-poles' => ['Trekking poles', 'trekking-poles', 'poles', 'p-trekking-poles', 'Go higher.', 6],
                'hydration' => ['Hydration gear', 'hydration', 'bottle', 'p-bottles', 'Stay hydrated. Keep going.', 7],
                'camp-kitchen' => ['Cookware & kitchen', 'camp-kitchen', 'stove', 'p-cookware', 'Cook anywhere.', 8],
                'lighting' => ['Outdoor accessories', 'lighting', 'lamp', 'p-headlamp', 'Small gear. Big difference.', 9],
                'navigation-safety' => ['First aid & safety', 'navigation-safety', 'aid', 'p-first-aid', 'Be prepared.', 10],
                'travel-gear' => ['Travel gear', 'travel-gear', 'plane', 'p-dry-bag', 'Travel light. Explore more.', 11],
                'gear-packs' => ['Gear packs', 'gear-packs', 'gift', 'p-gear-packs', 'Adventure in a bundle.', 12],
            ];
            foreach ($cats as $old => [$name, $slug, $icon, $img, $slogan, $sort]) {
                $row = DB::table('categories')->where('slug', $old)->first();
                $data = ['icon' => $icon, 'sort' => $sort, 'updated_at' => now()];
                if (! $row || ! $row->image) {
                    $data['image'] = "/images/salama/$img.jpg";
                }
                if (! $row || in_array($row->description, [null, ''], true) || ! str_contains((string) $row->description, '.')) {
                    $data['description'] = $slogan;
                }
                if ($row) {
                    $data['name'] = $name;
                    DB::table('categories')->where('id', $row->id)->update($data);
                } else {
                    DB::table('categories')->insert($data + ['name' => $name, 'slug' => $slug, 'created_at' => now()]);
                }
            }
            $catId = fn ($slug) => DB::table('categories')->where('slug', $slug)->value('id');

            // 4. Products: branded photos from the artwork
            if (Schema::hasTable('products')) {
                $img = fn ($n) => "/images/salama/$n.jpg";
                $map = [
                    '2-person-trekking-tent' => ['p-tent'], '4-person-family-camping-tent' => ['p-tent'], 'ultralight-tarp-33' => ['p-tent'],
                    'day-pack-25l' => ['p-backpack-2'], 'trekking-pack-50l' => ['p-backpack'],
                    'mid-hiking-boots-waterproof' => ['p-boots'], 'trail-running-shoes' => ['p-boots'],
                    'packable-rain-jacket' => ['p-jackets'], 'fleece-mid-layer' => ['p-jackets'], 'quick-dry-hiking-trousers' => ['p-jackets'],
                    'sleeping-bag-10c' => ['p-sleeping-bag'], 'self-inflating-sleeping-mat' => ['p-sleeping-bag'],
                    'compact-gas-stove-pot-set' => ['p-cookware'], 'rechargeable-headlamp-400lm' => ['p-headlamp'],
                    'insulated-bottle-750ml' => ['p-bottles'], 'trekking-poles-pair' => ['p-trekking-poles', 'trekking-poles'],
                    'the-tfx-expedition-daypack' => ['p-backpack-2'], 'the-tfx-insulated-flask' => ['p-bottles'],
                    'the-tfx-heritage-cap' => ['p-cap'], 'the-tfx-dome-tent' => ['p-tent'],
                    'the-tfx-overland-duffel-bag' => ['p-gear-packs', 'gear-packs'], 'the-tfx-trek-shirt' => ['p-polo'],
                ];
                $text = [
                    'the-tfx-expedition-daypack' => 'Our signature olive daypack with the Salama Trail badge: padded laptop sleeve, rain cover, hip belt and loops for poles.',
                    'the-tfx-heritage-cap' => 'Forest-green cap with the Salama Trail sunrise badge. Shades your eyes from Sipi to Murchison.',
                    'the-tfx-trek-shirt' => 'Forest-green polo with orange trims and the Salama Trail badge. Quick-dry, breathable, smart enough for town.',
                    'the-tfx-insulated-flask' => 'Double-wall steel bottle in forest green or trail orange. Cold water for 24 hours on the trail, hot tea for 12 at camp.',
                ];
                foreach ($map as $slug => $m) {
                    $p = DB::table('products')->where('slug', $slug)->first();
                    if (! $p) {
                        continue;
                    }
                    $u = ['updated_at' => now()];
                    if ($this->ours($p->image)) {
                        $u['image'] = $img($m[0]);
                        $gal = json_decode((string) $p->gallery, true) ?: [];
                        $gal = array_values(array_filter($gal, fn ($g) => ! $this->ours($g)));
                        $u['gallery'] = $gal ? json_encode($gal) : null;
                    }
                    if (isset($m[1]) && ($id = $catId($m[1]))) {
                        $u['category_id'] = $id;
                    }
                    if (isset($text[$slug])) {
                        $u['summary'] = $text[$slug];
                    }
                    if ($slug === 'the-tfx-trek-shirt' && str_contains((string) $p->name, 'Trek Shirt')) {
                        $u['name'] = 'The Salama Trail Polo';
                    }
                    if (str_starts_with($slug, 'the-tfx-')) {
                        $new = 'salama-trail-'.substr($slug, 8);
                        if ($slug === 'the-tfx-trek-shirt') {
                            $new = 'salama-trail-polo';
                        }
                        if (! DB::table('products')->where('slug', $new)->exists()) {
                            $u['slug'] = $new;
                        }
                    }
                    if (str_contains((string) $p->brand, 'Tefxia') || $p->brand === 'Salama Trail Gear') {
                        $u['brand'] = 'Salama Trail';
                    }
                    DB::table('products')->where('id', $p->id)->update($u);
                }
                // brand on all gear we listed ourselves
                DB::table('products')->where('brand', 'Salama Trail Gear')->update(['brand' => 'Salama Trail']);

                // new items from the artwork
                $new = [
                    ['Salama Trail First Aid Kit', 'navigation-safety', 'p-first-aid', 85000, 'Red trail first-aid kit: bandages, blister pads, antiseptic, foil blanket and tweezers in a zip case with the Salama Trail badge.'],
                    ['Salama Trail Dry Bag 20L', 'travel-gear', 'p-dry-bag', 55000, 'Olive roll-top dry bag. Keeps phones, clothes and passports dry on boats, in the rain and at the falls.'],
                    ['Salama Trail Carabiner & Headlamp Set', 'lighting', 'p-headlamp', 65000, 'Rechargeable Salama Trail headlamp with two aluminium carabiners: the small kit that makes the big difference.'],
                ];
                foreach ($new as [$name, $cat, $photo, $price, $summary]) {
                    $slug = Str::slug($name);
                    if (DB::table('products')->where('slug', $slug)->exists()) {
                        continue;
                    }
                    DB::table('products')->insert([
                        'category_id' => $catId($cat), 'name' => $name, 'slug' => $slug, 'brand' => 'Salama Trail',
                        'summary' => $summary, 'description' => $summary, 'price' => $price, 'availability' => 'preorder',
                        'stock' => 0, 'lead_time_days' => 10, 'is_for_sale' => 1, 'is_rentable' => 0, 'rent_units' => 0,
                        'image' => $img($photo), 'level' => 'beginner', 'condition' => 'new', 'is_featured' => 0, 'is_active' => 1,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Data migration: nothing to undo automatically.
    }
};
