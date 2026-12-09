<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Data migration: replace the old Tefxia-branded banner and photos with Salama Trail ones (only our own defaults). */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }
        $swap = [
            '/images/brand/banner-highlands.jpg' => '/images/salama/banner-highlands.jpg',
            '/images/brand/hero-hikers-sipi.jpg' => '/images/hero/sipi-falls.jpg',
            '/images/brand/merch-trio.jpg' => '/images/salama/p-cap.jpg',
        ];
        foreach (['c.home_banner.image', 'c.page_about.image'] as $key) {
            $v = DB::table('settings')->where('key', $key)->value('value');
            if ($v === null || isset($swap[$v])) {
                DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $swap[$v] ?? '/images/salama/banner-highlands.jpg', 'updated_at' => now()]);
            }
        }
        foreach ([['gallery_items', 'image'], ['trips', 'image'], ['posts', 'image'], ['hero_slides', 'image'], ['campsites', 'image'], ['destinations', 'image']] as [$t, $c]) {
            if (Schema::hasTable($t) && Schema::hasColumn($t, $c)) {
                foreach ($swap as $old => $new) {
                    DB::table($t)->where($c, $old)->update([$c => $new]);
                }
            }
        }
    }

    public function down(): void {}
};
