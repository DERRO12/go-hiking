<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow')->nullable();
            $table->string('title');
            $table->text('text')->nullable();
            $table->text('image')->nullable();
            $table->text('video')->nullable();
            $table->string('cta1_label')->nullable();
            $table->string('cta1_link')->nullable();
            $table->string('cta2_label')->nullable();
            $table->string('cta2_link')->nullable();
            $table->string('align')->default('left'); // left | center
            $table->unsignedSmallInteger('seconds')->default(7);
            $table->integer('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
