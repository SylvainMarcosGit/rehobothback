<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('formations', function (Blueprint $table) {
            $table->string('id')->primary(); // slug: mardi, mercredi, ...
            $table->string('day');
            $table->string('day_short');
            $table->string('time');
            $table->string('theme'); // nom officiel : « Profession & Destinée », ...
            $table->string('title');
            $table->string('subtitle');
            $table->string('color');
            $table->string('color_dark');
            $table->string('gradient');
            $table->string('badge_accent');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};
