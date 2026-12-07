<?php

use App\Content\PageContent;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data migration: the exact mockup artwork everywhere it appears in the brand sheets:
 * logo (dark + light), TFX emblem favicon, the "Discover Uganda's highlands" banner,
 * page headers and product lifestyle shots. Never overwrites something the admin uploaded.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings') || ! Schema::hasTable('products')) {
            return;
        }
        $b = fn ($n) => "/images/brand/$n.jpg";
        $empty = fn ($k) => in_array(DB::table('settings')->where('key', $k)->value('value'), [null, ''], true);
        $isDefault = fn ($v) => $v === null || $v === '' || str_starts_with((string) $v, '/images/photos/') || str_starts_with((string) $v, 'https://upload.wikimedia.org/');

        // logo & favicon from the brand sheet
        foreach (['logo' => 'logo-header', 'logo_light_bg' => 'logo-full', 'favicon' => 'emblem-tfx'] as $key => $img) {
            if ($empty($key)) {
                Setting::put($key, $key === 'logo' ? '/images/brand/logo-header.png' : $b($img));
            }
        }
        if ($empty('logo_height')) {
            Setting::put('logo_height', '46');
        }

        // page headers
        foreach (['page_trips.image' => 'hikers-trail', 'page_hire.image' => 'merch-trio', 'page_about.image' => 'banner-highlands'] as $path => $img) {
            [$sec, $field] = explode('.', $path);
            $key = PageContent::key($sec, $field);
            if ($isDefault(DB::table('settings')->where('key', $key)->value('value'))) {
                Setting::put($key, $b($img));
            }
        }

        // lifestyle shots in product galleries
        foreach (['the-tfx-expedition-daypack' => ['lifestyle-pack', 'merch-trio'], 'the-tfx-dome-tent' => ['tent-field', 'hero-tent-sunset'], 'the-tfx-heritage-cap' => ['merch-trio'], 'the-tfx-insulated-flask' => ['merch-trio']] as $slug => $imgs) {
            $p = DB::table('products')->where('slug', $slug)->first();
            if ($p && empty(json_decode((string) $p->gallery, true))) {
                DB::table('products')->where('id', $p->id)->update(['gallery' => json_encode(array_map($b, $imgs)), 'updated_at' => now()]);
            }
        }

        \Illuminate\Support\Facades\Cache::forget('settings.all');
    }

    public function down(): void
    {
    }
};
