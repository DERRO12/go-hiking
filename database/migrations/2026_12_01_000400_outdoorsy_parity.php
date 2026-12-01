<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Multiple departure dates per trip
        Schema::create('departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->unsignedSmallInteger('capacity')->nullable(); // null = trip capacity
            $table->unsignedInteger('price')->nullable();         // null = trip price
            $table->string('status')->default('open');           // open | closed | cancelled
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::table('trips', function (Blueprint $table) {
            $table->unsignedInteger('price_fr')->nullable()->after('price');   // foreign resident
            $table->unsignedInteger('price_fnr')->nullable()->after('price_fr'); // foreign non-resident
            $table->string('price_note')->nullable()->after('price_fnr');       // e.g. "UWA park fees apply"
            $table->unsignedSmallInteger('close_days_before')->default(0)->after('booking_deadline');
            $table->string('altitude')->nullable()->after('elevation');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('departure_id')->nullable()->after('item_id');
            $table->string('tier')->nullable()->after('departure_id');
        });

        // Vehicle hire
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type')->nullable();          // 4x4, safari van, minibus, coaster
            $table->unsignedSmallInteger('seats')->default(4);
            $table->unsignedInteger('price_per_day')->nullable();
            $table->boolean('with_driver')->default(true);
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->text('features')->nullable();        // comma separated
            $table->string('image')->nullable();
            $table->json('gallery')->nullable();
            $table->boolean('is_available')->default(true);
            $table->integer('sort')->default(0);
            $table->timestamps();
        });

        // Richer enquiries (private expeditions, group/corporate, vehicles)
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('reference')->nullable()->after('id');
            $table->string('activity_type')->nullable()->after('subject');
            $table->date('preferred_date')->nullable();
            $table->unsignedSmallInteger('group_size')->nullable();
            $table->string('related')->nullable();
            $table->string('status')->default('new');    // new | replied | closed
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('fulfilment')->default('pickup')->after('delivery_address'); // pickup | delivery
            $table->unsignedInteger('delivery_fee')->default(0)->after('deposit');
        });

        // Shop extras
        Schema::table('products', function (Blueprint $table) {
            $table->string('condition')->default('new')->after('level'); // new | used (Second Life)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departures');
        Schema::dropIfExists('vehicles');
        Schema::table('trips', fn (Blueprint $t) => $t->dropColumn(['price_fr', 'price_fnr', 'price_note', 'close_days_before', 'altitude']));
        Schema::table('order_items', fn (Blueprint $t) => $t->dropColumn(['departure_id', 'tier']));
        Schema::table('contact_messages', fn (Blueprint $t) => $t->dropColumn(['reference', 'activity_type', 'preferred_date', 'group_size', 'related', 'status']));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn('condition'));
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['fulfilment', 'delivery_fee']));
    }
};
