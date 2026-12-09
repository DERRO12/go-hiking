<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Data migration: the round Salama Trail badge as favicon, phone icon, footer logo and share picture (only where the admin has not uploaded their own). */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }
        $ours = fn ($v) => $v === null || $v === '' || str_starts_with((string) $v, '/images/');
        $plan = [
            'favicon' => '/images/salama/badge-192.png',
            'app_icon' => '/images/salama/badge-apple-180.png',
            'logo_badge' => '/images/salama/badge-512.png',
            'share_image' => '/images/salama/social-share.jpg',
        ];
        foreach ($plan as $key => $path) {
            if ($ours(DB::table('settings')->where('key', $key)->value('value'))) {
                DB::table('settings')->updateOrInsert(['key' => $key], ['value' => $path, 'updated_at' => now()]);
            }
        }
    }

    public function down(): void {}
};
