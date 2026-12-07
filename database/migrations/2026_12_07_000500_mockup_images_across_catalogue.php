<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data migration: use the Tefxia mockup artwork across the catalogue wherever a mockup shot
 * genuinely matches the item (we never show a product that isn't the one being sold).
 * Only replaces our earlier default photos, never an image the admin uploaded.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('products') || ! Schema::hasTable('trips')) {
            return;
        }
        $b = fn ($n) => "/images/brand/$n.jpg";
        $isDefault = fn ($v) => $v === null || $v === '' || str_starts_with((string) $v, '/images/photos/') || str_starts_with((string) $v, 'https://upload.wikimedia.org/');
        $set = function (string $table, string $slug, string $img) use ($b, $isDefault) {
            $row = DB::table($table)->where('slug', $slug)->first();
            if ($row && $isDefault($row->image)) {
                DB::table($table)->where('id', $row->id)->update(['image' => $b($img), 'updated_at' => now()]);
            }
        };

        // gear: only the items the mockups actually show
        foreach ([
            '2-person-trekking-tent' => 'product-dome-tent',
            '4-person-family-camping-tent' => 'tent-field',
            'day-pack-25l' => 'product-daypack',
            'trekking-pack-50l' => 'tile-gear',
            'insulated-bottle-750ml' => 'product-flask',
        ] as $slug => $img) {
            $set('products', $slug, $img);
        }

        // trips
        foreach ([
            'mabira-forest-first-timers-hike' => 'hikers-trail',
            'sipi-falls-three-waterfall-trek' => 'hero-hikers-sipi',
            'lake-bunyonyi-ridge-canoe-weekend' => 'tile-adventure',
            'rwenzori-central-circuit' => 'hikes-forest',
            'murchison-falls-big-five-safari' => 'tile-safari',
            'queen-elizabeth-tree-climbing-lions' => 'safari-lions',
        ] as $slug => $img) {
            $set('trips', $slug, $img);
        }

        // campsites
        foreach (['sipi-river-camp' => 'tent-field', 'bunyonyi-island-pitches' => 'tile-adventure', 'mabira-forest-glade' => 'hero-tent-sunset'] as $slug => $img) {
            $set('campsites', $slug, $img);
        }

        // journal
        foreach ([
            'what-to-wear-on-your-first-hike-in-uganda' => 'lifestyle-pack',
            'rain-jacket-buying-guide-what-the-numbers-mean' => 'hikes-forest',
            'trip-report-three-waterfalls-in-one-day-at-sipi' => 'hero-hikers-sipi',
        ] as $slug => $img) {
            $set('posts', $slug, $img);
        }

        // destinations
        foreach (['sipi-falls' => 'hero-hikers-sipi', 'mabira-forest' => 'hikes-forest'] as $slug => $img) {
            $set('destinations', $slug, $img);
        }

        // gallery: the mockup scenes first
        if (Schema::hasTable('gallery_items')) {
            $scenes = ['banner-highlands' => "Discover Uganda's highlands", 'hero-tent-sunset' => 'Camp at golden hour', 'hero-hikers-sipi' => 'Sipi Falls trail', 'safari-lions' => 'Tree-climbing lions', 'tile-safari' => 'Savanna giraffe', 'tile-adventure' => 'Camp at sunset', 'hikes-forest' => 'Forest trail', 'merch-trio' => 'The TFX range'];
            $i = -20;
            foreach ($scenes as $img => $title) {
                if (! DB::table('gallery_items')->where('image', $b($img))->exists()) {
                    DB::table('gallery_items')->insert(['image' => $b($img), 'title' => $title, 'caption' => $title, 'sort' => $i++, 'created_at' => now(), 'updated_at' => now()]);
                }
            }
        }
    }

    public function down(): void
    {
    }
};
