<?php

use Database\Seeders\PhotoSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Data migration: point the database at the real photos and hero video that ship in git
 * (public/images/photos, public/videos). Fills empty image fields, swaps Wikimedia URLs
 * for the local copies, adds the hero slides/gallery if missing and refreshes the photo
 * credits page. Photos the admin uploaded are never replaced.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings') || ! Schema::hasTable('products') || ! Schema::hasTable('hero_slides')) {
            return;
        }
        // Fresh installs get photos from the seeder; this is for existing databases (e.g. the live site).
        if (\App\Models\Product::count() === 0) {
            return;
        }
        (new PhotoSeeder)->run();
        \Illuminate\Support\Facades\Cache::forget('settings.all');
    }

    public function down(): void
    {
    }
};
