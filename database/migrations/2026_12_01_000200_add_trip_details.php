<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->json('videos')->nullable()->after('gallery');           // YouTube / TikTok / Instagram / mp4 URLs
            $table->string('departure_time')->nullable()->after('meeting_point');
            $table->string('return_time')->nullable()->after('departure_time');
            $table->string('meeting_map_link')->nullable()->after('return_time');
            $table->string('guide_name')->nullable();
            $table->string('guide_phone')->nullable();
            $table->string('min_age')->nullable();
            $table->text('requirements')->nullable();      // fitness, documents, health
            $table->text('cancellation_policy')->nullable();
            $table->text('joining_info')->nullable();      // private: shown & sent only after payment
            $table->json('faqs')->nullable();              // [{question, answer}]
            $table->dateTime('booking_deadline')->nullable();
        });

        Schema::table('campsites', function (Blueprint $table) {
            $table->json('videos')->nullable()->after('gallery');
            $table->string('map_link')->nullable();
            $table->text('joining_info')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('trips', fn (Blueprint $t) => $t->dropColumn(['videos', 'departure_time', 'return_time', 'meeting_map_link', 'guide_name', 'guide_phone', 'min_age', 'requirements', 'cancellation_policy', 'joining_info', 'faqs', 'booking_deadline']));
        Schema::table('campsites', fn (Blueprint $t) => $t->dropColumn(['videos', 'map_link', 'joining_info']));
    }
};
