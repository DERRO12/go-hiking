<?php

use App\Content\PageContent;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data migration: use the Tefxia brand images (cut from the owner's mockups, in public/images/brand)
 * for the TFX products, hero slides, home tiles, safari and hike sections.
 * Only replaces images that are still our earlier defaults, never something the admin uploaded.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('products') || ! Schema::hasTable('settings')) {
            return;
        }
        $b = fn ($n) => "/images/brand/$n.jpg";
        $isDefault = fn ($v) => $v === null || $v === '' || str_starts_with((string) $v, '/images/photos/') || str_starts_with((string) $v, 'https://upload.wikimedia.org/');

        // TFX products
        foreach ([
            'the-tfx-expedition-daypack' => 'product-daypack',
            'the-tfx-insulated-flask' => 'product-flask',
            'the-tfx-heritage-cap' => 'product-cap',
            'the-tfx-dome-tent' => 'product-dome-tent',
            'the-tfx-overland-duffel-bag' => 'product-duffel',
            'the-tfx-trek-shirt' => 'product-trek-shirt',
        ] as $slug => $img) {
            $p = DB::table('products')->where('slug', $slug)->first();
            if ($p && $isDefault($p->image)) {
                DB::table('products')->where('id', $p->id)->update(['image' => $b($img), 'updated_at' => now()]);
            }
        }

        // hero slides: first two get the brand scenes
        if (Schema::hasTable('hero_slides')) {
            foreach (['Your next adventure [starts here].' => 'hero-tent-sunset', 'Engineered for the wild. [Built for the journey.]' => 'hero-hikers-sipi'] as $title => $img) {
                $s = DB::table('hero_slides')->where('title', $title)->first();
                if ($s && $isDefault($s->image)) {
                    // the mockup scene replaces the default river video on this slide
                    DB::table('hero_slides')->where('id', $s->id)->update(['image' => $b($img), 'video' => $s->video === '/videos/murchison-falls.webm' ? null : $s->video, 'updated_at' => now()]);
                }
            }
        }

        // home tiles, safari feature, hikes photo (only when the admin hasn't set their own)
        $tilesKey = PageContent::key('home_tiles', 'tiles');
        if (! DB::table('settings')->where('key', $tilesKey)->exists()) {
            Setting::put($tilesKey, json_encode([
                ['label' => 'Shop outdoor gear', 'sub' => 'Tefxia Gear', 'link' => '/shop', 'image' => $b('tile-gear')],
                ['label' => 'Book an adventure', 'sub' => 'Tefxia Adventure', 'link' => '/hikes', 'image' => $b('tile-adventure')],
                ['label' => 'Plan a safari', 'sub' => 'Tefxia Safaris', 'link' => '/safaris', 'image' => $b('tile-safari')],
            ]));
        }
        foreach (['home_safaris.feature_image' => 'safari-lions', 'home_hikes.image' => 'hikes-forest', 'page_safaris.image' => 'tile-safari', 'page_hikes.image' => 'hero-hikers-sipi', 'page_shop.image' => 'hero-tent-sunset'] as $path => $img) {
            [$sec, $field] = explode('.', $path);
            $key = PageContent::key($sec, $field);
            $cur = DB::table('settings')->where('key', $key)->value('value');
            if ($isDefault($cur)) {
                Setting::put($key, $b($img));
            }
        }

        // safari destinations
        foreach (['queen-elizabeth' => 'safari-queen-elizabeth', 'murchison-falls' => 'tile-safari'] as $slug => $img) {
            $d = DB::table('destinations')->where('slug', $slug)->first();
            if ($d && $isDefault($d->image)) {
                DB::table('destinations')->where('id', $d->id)->update(['image' => $b($img), 'updated_at' => now()]);
            }
        }

        \Illuminate\Support\Facades\Cache::forget('settings.all');
    }

    public function down(): void
    {
    }
};
