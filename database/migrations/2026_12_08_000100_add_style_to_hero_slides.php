<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Per-slide text sizes and colours, set by the admin. Empty = the theme's default. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $t) {
            if (! Schema::hasColumn('hero_slides', 'title_size')) {
                $t->unsignedSmallInteger('title_size')->nullable();
                $t->unsignedSmallInteger('title_size_mobile')->nullable();
                $t->unsignedSmallInteger('text_size')->nullable();
                $t->string('title_color', 9)->nullable();
                $t->string('accent_color', 9)->nullable();
                $t->string('text_color', 9)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('hero_slides', function (Blueprint $t) {
            $t->dropColumn(['title_size', 'title_size_mobile', 'text_size', 'title_color', 'accent_color', 'text_color']);
        });
    }
};
