<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->string('name');                         // Budget camping, Standard, Lodge comfort
            $table->string('tagline')->nullable();          // "Tents & campfire meals"
            $table->text('inclusions')->nullable();         // one per line
            $table->string('accommodation')->nullable();
            $table->unsignedInteger('price');               // East African citizen
            $table->unsignedInteger('price_fr')->nullable();
            $table->unsignedInteger('price_fnr')->nullable();
            $table->unsignedSmallInteger('seats_per_departure')->nullable(); // null = shares the trip's seats
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort')->default(0);
            $table->timestamps();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('package_id')->nullable()->after('departure_id');
            $table->string('package_name')->nullable()->after('package_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_packages');
        Schema::table('order_items', fn (Blueprint $t) => $t->dropColumn(['package_id', 'package_name']));
    }
};
