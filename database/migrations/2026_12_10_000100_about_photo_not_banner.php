<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** The About page photo had been set to the home banner (which has text baked in); use a plain landscape photo. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('settings')) {
            DB::table('settings')->where('key', 'c.page_about.image')->where('value', '/images/salama/banner-highlands.jpg')
                ->update(['value' => '/images/hero/sipi-falls.jpg', 'updated_at' => now()]);
        }
    }

    public function down(): void {}
};
