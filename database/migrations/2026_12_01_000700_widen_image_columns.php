<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Image fields can hold long external URLs (e.g. Wikimedia Commons thumbnails), not just upload paths. */
return new class extends Migration
{
    private array $columns = [
        'products' => ['image', 'size_guide'], 'product_variants' => ['image'], 'trips' => ['image'], 'campsites' => ['image'],
        'destinations' => ['image'], 'posts' => ['image'], 'gallery_items' => ['image'], 'clubs' => ['logo'],
        'testimonials' => ['photo'], 'team_members' => ['photo'], 'vehicles' => ['image'],
    ];

    public function up(): void
    {
        foreach ($this->columns as $table => $cols) {
            Schema::table($table, function (Blueprint $t) use ($table, $cols) {
                foreach ($cols as $c) {
                    $table === 'gallery_items' && $c === 'image' ? $t->text($c)->change() : $t->text($c)->nullable()->change();
                }
            });
        }
    }

    public function down(): void
    {
        // keep as text
    }
};
