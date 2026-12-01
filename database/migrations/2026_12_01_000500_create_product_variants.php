<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // [{"name":"Colour","type":"color","values":[{"label":"Forest","hex":"#2f5a3a"}]}, {"name":"Size","type":"button","values":[{"label":"M"}]}]
            $table->json('options')->nullable()->after('specs');
            $table->string('size_guide')->nullable()->after('options'); // image path/URL
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->json('values');                           // {"Colour":"Forest","Size":"M"}
            $table->string('label');                          // "Forest / M"
            $table->string('sku')->nullable();
            $table->unsignedInteger('price')->nullable();     // null = product price
            $table->unsignedInteger('compare_price')->nullable();
            $table->unsignedInteger('rent_price_per_day')->nullable();
            $table->string('availability')->nullable();       // null = product availability
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedSmallInteger('rent_units')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort')->default(0);
            $table->timestamps();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('variant_id')->nullable()->after('item_id');
            $table->string('variant_label')->nullable()->after('variant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['options', 'size_guide']));
        Schema::table('order_items', fn (Blueprint $t) => $t->dropColumn(['variant_id', 'variant_label']));
    }
};
