<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The seeded social links were bare placeholders ("https://tiktok.com/"). The host's ModSecurity
 * rejects any settings save that contains some off-site addresses, so the placeholder made every
 * Settings save fail with "Not Acceptable". Clear the placeholders; real profile links stay.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }
        $placeholders = ['https://tiktok.com/', 'https://instagram.com/', 'https://facebook.com/', 'https://x.com/', 'https://youtube.com/', 'https://www.tiktok.com/', 'https://www.instagram.com/', 'https://www.facebook.com/'];
        DB::table('settings')->whereIn('key', ['tiktok', 'instagram', 'facebook', 'x', 'youtube'])->whereIn('value', $placeholders)->update(['value' => null]);
    }

    public function down(): void {}
};
