<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id();
            $table->string('formation_id');
            $table->string('title');
            $table->string('duration');
            $table->string('url')->default('#');
            $table->unsignedInteger('views')->default(0);
            $table->string('date');
            $table->timestamps();

            $table->foreign('formation_id')->references('id')->on('formations')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
