<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('formation_id');
            $table->string('title');
            $table->text('content');
            $table->string('author')->default('Rehoboth');
            $table->string('date');
            $table->string('type')->default('article'); // article | annonce | prière
            $table->unsignedInteger('likes')->default(0);
            $table->timestamps();

            $table->foreign('formation_id')->references('id')->on('formations')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
