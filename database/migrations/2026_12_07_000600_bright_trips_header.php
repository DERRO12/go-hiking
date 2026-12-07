<?php

use App\Content\PageContent;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Data migration: the Trips page header used a small, dark portrait forest shot that looked faint
 * when stretched wide. Swap it for the bright Sipi Falls hikers scene (only if the admin hasn't changed it).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }
        $key = PageContent::key('page_trips', 'image');
        $cur = DB::table('settings')->where('key', $key)->value('value');
        if (in_array($cur, [null, '', '/images/brand/hikers-trail.jpg'], true) || str_starts_with((string) $cur, '/images/photos/')) {
            Setting::put($key, '/images/brand/hero-hikers-sipi.jpg');
        }
        \Illuminate\Support\Facades\Cache::forget('settings.all');
    }

    public function down(): void
    {
    }
};
