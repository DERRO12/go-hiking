<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Data migration: header logos built from the round badge, one for dark backgrounds, one for light (requested by the owner). */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }
        foreach (['logo' => '/images/salama/logo-badge-dark-bg.png', 'logo_light_bg' => '/images/salama/logo-badge-light-bg.png', 'logo_height' => '54'] as $k => $v) {
            DB::table('settings')->updateOrInsert(['key' => $k], ['value' => $v, 'updated_at' => now()]);
        }
    }

    public function down(): void {}
};
